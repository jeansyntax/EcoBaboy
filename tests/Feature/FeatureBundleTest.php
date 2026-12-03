<?php

namespace Tests\Feature;

use App\Models\BiosecurityCheck;
use App\Models\FarmAlert;
use App\Models\HealthReport;
use App\Models\HealthTask;
use App\Models\PigBatch;
use App\Models\PigMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeatureBundleTest extends TestCase
{
    use RefreshDatabase;

    private function mk(array $o = []): User
    {
        static $n = 0;
        $n++;

        return User::create($o + ['name' => "User $n", 'email' => "b$n@example.com", 'password' => 'password123', 'role' => 'farmer', 'barangay' => 'Rizal', 'farm_name' => "Farm $n"]);
    }

    private function admin(): User
    {
        return $this->mk(['role' => 'admin', 'barangay' => 'Poblacion']);
    }

    private function asfReport(User $u, array $o = []): HealthReport
    {
        return HealthReport::create($o + [
            'user_id' => $u->id, 'reported_on' => now()->toDateString(), 'barangay' => $u->barangay, 'latitude' => 14.0, 'longitude' => 121.0,
            'symptoms' => ['fever'], 'pigs_affected' => 3, 'pigs_dead' => 1, 'severity' => 'urgent', 'status' => 'open', 'asf_status' => 'suspected', 'asf_stage' => 'reported',
        ]);
    }

    public function test_every_user_gets_a_sequential_anonymous_code(): void
    {
        $a = $this->mk();
        $b = $this->mk();
        $this->assertSame('EBF-001', $a->farm_code);
        $this->assertSame('EBF-002', $b->farm_code);
    }

    public function test_filing_an_asf_report_opens_a_case_and_alerts_admins_and_saves_location(): void
    {
        $admin = $this->admin();
        $u = $this->mk();
        $this->actingAs($u)->post('/health', ['reported_on' => now()->toDateString(), 'barangay' => 'Rizal', 'pigs_affected' => 2, 'pigs_dead' => 0, 'asf_suspected' => 1, 'latitude' => 14.2, 'longitude' => 121.3])->assertRedirect();

        $r = HealthReport::first();
        $this->assertSame('reported', $r->asf_stage);
        $this->assertDatabaseHas('asf_case_events', ['health_report_id' => $r->id, 'stage' => 'reported']);
        $this->assertTrue($u->fresh()->hasLocation());
        $alert = FarmAlert::where('user_id', $admin->id)->first();
        $this->assertStringContainsString($u->farm_code, $alert->title);
        $this->assertStringNotContainsString($u->farm_name, $alert->title . $alert->body);
    }

    public function test_confirming_a_case_alerts_nearby_farms_by_zone_and_never_names_the_farm(): void
    {
        $admin = $this->admin();
        $source = $this->mk(['farm_name' => 'Hidden Farm', 'barangay' => 'Rizal']);
        $this->asfReport($source);
        $r = HealthReport::first();

        $near = $this->mk(['latitude' => 14.003, 'longitude' => 121.0, 'barangay' => 'Elsewhere']);   // ~0.3 km: quarantine
        $mid = $this->mk(['latitude' => 14.02, 'longitude' => 121.0, 'barangay' => 'Elsewhere']);     // ~2.2 km: watch
        $far = $this->mk(['latitude' => 15.0, 'longitude' => 121.0, 'barangay' => 'Elsewhere']);      // far: none
        $brgy = $this->mk(['barangay' => ' rizal ']);                                                 // same barangay, no pin

        $this->actingAs($admin)->post(route('admin.asf.set', $r), ['stage' => 'confirmed', 'note' => 'lab positive'])->assertRedirect();

        $this->assertStringContainsString('quarantine', FarmAlert::where('user_id', $near->id)->value('title'));
        $this->assertStringContainsString('near your farm', FarmAlert::where('user_id', $mid->id)->value('title'));
        $this->assertStringContainsString('barangay', FarmAlert::where('user_id', $brgy->id)->value('title'));
        $this->assertSame(0, FarmAlert::where('user_id', $far->id)->count());
        $this->assertSame(0, FarmAlert::where('user_id', $source->id)->where('type', 'asf_confirmed')->count());
        $this->assertStringNotContainsString('Hidden Farm', FarmAlert::where('type', 'asf_confirmed')->get()->map->body->implode(' '));

        // confirming again must not alert twice
        $this->actingAs($admin)->post(route('admin.asf.set', $r), ['stage' => 'quarantined'])->assertRedirect();
        $this->assertSame(1, FarmAlert::where('user_id', $near->id)->where('type', 'asf_confirmed')->count());
        $this->assertCount(2, $r->fresh()->events);
    }

    public function test_cleared_and_ruled_out_close_the_case(): void
    {
        $admin = $this->admin();
        $r = $this->asfReport($this->mk(), ['asf_status' => 'confirmed', 'asf_stage' => 'quarantined']);
        $this->actingAs($admin)->post(route('admin.asf.set', $r), ['stage' => 'cleared']);
        $this->assertSame('resolved', $r->fresh()->status);
        $this->assertSame('confirmed', $r->fresh()->asf_status);
        $this->actingAs($admin)->post(route('admin.asf.set', $r), ['stage' => 'ruled_out']);
        $this->assertSame('ruled_out', $r->fresh()->asf_status);
    }

    public function test_alerts_page_and_mark_read(): void
    {
        $u = $this->mk();
        FarmAlert::create(['user_id' => $u->id, 'type' => 'x', 'title' => 'Hello alert', 'body' => 'Body text']);
        $this->actingAs($u)->get('/alerts')->assertOk()->assertSee('Hello alert');
        $this->actingAs($u)->post('/alerts/read')->assertRedirect();
        $this->assertSame(0, $u->farmAlerts()->whereNull('read_at')->count());
    }

    public function test_farm_location_saves_and_validates(): void
    {
        $u = $this->mk();
        $this->actingAs($u)->get('/farm-location')->assertOk();
        $this->actingAs($u)->post('/farm-location', ['latitude' => 40, 'longitude' => 10])->assertSessionHasErrors(['latitude', 'longitude']);
        $this->actingAs($u)->post('/farm-location', ['latitude' => 14.5, 'longitude' => 121.5])->assertRedirect();
        $this->assertTrue($u->fresh()->hasLocation());
    }

    public function test_admin_case_page_shows_movements_but_farmer_cannot_open_it(): void
    {
        $u = $this->mk(['farm_name' => 'Secret']);
        $r = $this->asfReport($u);
        PigMovement::create(['user_id' => $u->id, 'moved_on' => now()->subDays(3), 'direction' => 'out', 'kind' => 'pigs', 'quantity' => 4, 'party' => 'Buyer Juan', 'vehicle' => 'ABC 123']);
        $this->actingAs($this->admin())->get(route('admin.asf.case', $r))->assertOk()->assertSee('Buyer Juan')->assertSee('Secret');
        $this->actingAs($u)->get(route('admin.asf.case', $r))->assertForbidden();
    }

    public function test_export_and_report_are_admin_only_and_safe(): void
    {
        $u = $this->mk(['farm_name' => '=HYPERLINK("x")']);
        $this->asfReport($u);
        $this->actingAs($u)->get('/admin/asf/export')->assertForbidden();
        $this->actingAs($u)->get('/admin/asf/report')->assertForbidden();

        $a = $this->admin();
        $csv = $this->actingAs($a)->get('/admin/asf/export')->assertOk()->streamedContent();
        $this->assertStringContainsString($u->farm_code, $csv);
        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->actingAs($a)->get('/admin/asf/report')->assertOk()->assertSee($u->farm_code)->assertDontSee('Secret');
    }

    public function test_biosecurity_score_and_admin_view(): void
    {
        $u = $this->mk();
        $answers = array_fill_keys(array_slice(array_keys(BiosecurityCheck::QUESTIONS), 0, 8), 1);
        $this->actingAs($u)->post('/biosecurity', ['a' => $answers])->assertRedirect();
        $this->assertSame(80, BiosecurityCheck::first()->score);
        $this->actingAs($u)->post('/biosecurity', ['a' => ['footbath' => 1]]);   // same week: updates, not duplicates
        $this->assertSame(1, BiosecurityCheck::count());
        $this->assertSame(10, BiosecurityCheck::first()->score);
        $this->actingAs($u)->get('/biosecurity')->assertOk()->assertSee('Needs work');
        $this->actingAs($this->admin())->get('/admin/biosecurity')->assertOk()->assertSee($u->farm_code);
    }

    public function test_pig_records_track_deaths_sales_and_profit(): void
    {
        $u = $this->mk();
        $b = PigBatch::create(['user_id' => $u->id, 'batch_name' => 'B1', 'stage' => 'grower', 'head_count' => 10, 'initial_head_count' => 10, 'date_in' => now()->subDays(20), 'status' => 'active']);
        $today = now()->toDateString();
        $post = fn ($d) => $this->actingAs($u)->post(route('pigs.records.store', $b), $d + ['recorded_on' => $today]);

        $post(['type' => 'feed', 'quantity' => 50, 'amount' => 1500])->assertSessionHasNoErrors();
        $post(['type' => 'expense', 'amount' => 500])->assertSessionHasNoErrors();
        $post(['type' => 'death', 'quantity' => 1])->assertSessionHasNoErrors();
        $post(['type' => 'sale', 'quantity' => 4, 'amount' => 20000])->assertSessionHasNoErrors();
        $this->assertSame(5, $b->fresh()->head_count);

        $post(['type' => 'death', 'quantity' => 9])->assertSessionHasErrors('quantity');   // more than are left
        $post(['type' => 'sale', 'quantity' => 1])->assertSessionHasErrors('amount');      // sale needs money
        $post(['type' => 'feed'])->assertSessionHasErrors('quantity');
        $post(['type' => 'weight', 'quantity' => 55])->assertSessionHasNoErrors();
        $this->assertEquals(55, $b->fresh()->avg_weight_kg);

        $page = $this->actingAs($u)->get(route('pigs.show', $b))->assertOk();
        $page->assertSee('10.0%')->assertSee('18,000.00');   // mortality 1/10; profit 20000 - 1500 - 500

        $rec = $b->records()->where('type', 'sale')->first();
        $this->actingAs($u)->delete(route('pigs.records.destroy', [$b, $rec]))->assertRedirect();
        $this->assertSame(9, $b->fresh()->head_count);

        // other farmers cannot see or change it
        $o = $this->mk();
        $this->actingAs($o)->get(route('pigs.show', $b))->assertForbidden();
        $this->actingAs($o)->post(route('pigs.records.store', $b), ['type' => 'feed', 'quantity' => 1, 'recorded_on' => $today])->assertForbidden();
    }

    public function test_selling_the_last_pigs_closes_the_batch_and_deleting_reopens_it(): void
    {
        $u = $this->mk();
        $b = PigBatch::create(['user_id' => $u->id, 'batch_name' => 'B2', 'stage' => 'grower', 'head_count' => 2, 'initial_head_count' => 2, 'date_in' => now(), 'status' => 'active']);
        $this->actingAs($u)->post(route('pigs.records.store', $b), ['type' => 'sale', 'quantity' => 2, 'amount' => 9000, 'recorded_on' => now()->toDateString()]);
        $this->assertSame('sold', $b->fresh()->status);
        $this->actingAs($u)->delete(route('pigs.records.destroy', [$b, $b->records()->first()]));
        $this->assertSame('active', $b->fresh()->status);
    }

    public function test_movements_log_is_private(): void
    {
        $u = $this->mk();
        $o = $this->mk();
        $this->actingAs($u)->post('/movements', ['moved_on' => now()->toDateString(), 'direction' => 'out', 'kind' => 'pigs', 'quantity' => 3, 'party' => 'Market X'])->assertRedirect();
        $this->actingAs($u)->get('/movements')->assertOk()->assertSee('Market X');
        $this->actingAs($o)->get('/movements')->assertOk()->assertDontSee('Market X');
        $m = PigMovement::first();
        $this->actingAs($o)->delete(route('movements.destroy', $m))->assertForbidden();
        $this->actingAs($u)->post('/movements', ['moved_on' => now()->addDay()->toDateString(), 'direction' => 'in', 'kind' => 'pigs', 'party' => 'Z'])->assertSessionHasErrors('moved_on');
    }

    public function test_schedule_template_done_and_overdue(): void
    {
        $u = $this->mk();
        $b = PigBatch::create(['user_id' => $u->id, 'batch_name' => 'B3', 'stage' => 'weaner', 'head_count' => 5, 'initial_head_count' => 5, 'date_in' => now()->subDays(40), 'status' => 'active']);
        $this->actingAs($u)->post('/schedule/template', ['pig_batch_id' => $b->id])->assertRedirect();
        $this->assertSame(4, HealthTask::count());
        $this->actingAs($u)->post('/schedule/template', ['pig_batch_id' => $b->id]);
        $this->assertSame(4, HealthTask::count());   // no duplicates

        $this->actingAs($u)->get('/schedule')->assertOk()->assertSee('overdue');
        $this->actingAs($u)->get('/dashboard')->assertOk()->assertSee('overdue task');
        $t = HealthTask::first();
        $this->actingAs($u)->post(route('schedule.done', $t))->assertRedirect();
        $this->assertNotNull($t->fresh()->done_on);

        $o = $this->mk();
        $this->actingAs($o)->post(route('schedule.done', HealthTask::skip(1)->first()))->assertForbidden();
    }

    public function test_all_new_pages_render_for_farmer_and_admin(): void
    {
        $u = $this->mk();
        $a = $this->admin();
        foreach (['/dashboard', '/alerts', '/farm-location', '/biosecurity', '/movements', '/movements/create', '/schedule', '/schedule/create', '/pigs', '/health', '/asf-map'] as $url) {
            $this->actingAs($u)->get($url)->assertOk();
        }
        foreach (['/admin', '/admin/reports?asf=1', '/admin/asf/report', '/admin/biosecurity', '/alerts'] as $url) {
            $this->actingAs($a)->get($url)->assertOk();
        }
    }
}
