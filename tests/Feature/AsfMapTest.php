<?php

namespace Tests\Feature;

use App\Models\HealthReport;
use App\Models\User;
use App\Support\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AsfMapTest extends TestCase
{
    use RefreshDatabase;

    private function mk(array $o): User
    {
        static $n = 0;
        $n++;

        return User::create($o + ['name' => "User $n", 'email' => "u$n@example.com", 'password' => 'password123']);
    }

    private function farmer(string $brgy = 'San Isidro', string $farm = 'Farm A'): User
    {
        return $this->mk(['role' => 'farmer', 'barangay' => $brgy, 'farm_name' => $farm]);
    }

    private function admin(): User
    {
        return $this->mk(['role' => 'admin', 'barangay' => 'Poblacion']);
    }

    private function report(User $u, array $o = []): HealthReport
    {
        return HealthReport::create(array_merge([
            'user_id' => $u->id, 'reported_on' => now()->toDateString(), 'barangay' => $u->barangay,
            'latitude' => 14.123456, 'longitude' => 121.654321, 'symptoms' => [], 'pigs_affected' => 3,
            'pigs_dead' => 1, 'severity' => 'urgent', 'status' => 'open', 'asf_status' => 'confirmed',
        ], $o));
    }

    private function payload(array $o = []): array
    {
        return array_merge(['reported_on' => now()->toDateString(), 'barangay' => 'San Isidro', 'pigs_affected' => 2, 'pigs_dead' => 0], $o);
    }

    public function test_asf_report_stores_pin_and_status(): void
    {
        $u = $this->farmer();
        $this->actingAs($u)->post('/health', $this->payload(['asf_suspected' => 1, 'latitude' => 14.5, 'longitude' => 121.2]))
            ->assertRedirect(route('health.index'));
        $this->assertDatabaseHas('health_reports', ['user_id' => $u->id, 'asf_status' => 'suspected', 'latitude' => 14.5, 'longitude' => 121.2]);
    }

    public function test_asf_report_requires_a_pin(): void
    {
        $this->actingAs($this->farmer())->post('/health', $this->payload(['asf_suspected' => 1]))
            ->assertSessionHasErrors('latitude');
        $this->assertDatabaseCount('health_reports', 0);
    }

    public function test_pin_outside_the_philippines_is_rejected(): void
    {
        $this->actingAs($this->farmer())->post('/health', $this->payload(['asf_suspected' => 1, 'latitude' => 40, 'longitude' => 10]))
            ->assertSessionHasErrors(['latitude', 'longitude']);
    }

    public function test_non_asf_report_ignores_pin(): void
    {
        $u = $this->farmer();
        $this->actingAs($u)->post('/health', $this->payload(['latitude' => 14.5, 'longitude' => 121.2]))->assertRedirect();
        $r = HealthReport::first();
        $this->assertNull($r->asf_status);
        $this->assertNull($r->latitude);
    }

    public function test_guest_cannot_read_feed(): void
    {
        $this->getJson('/asf-map/data')->assertStatus(401);
    }

    public function test_feed_hides_exact_location_from_other_farmers(): void
    {
        $owner = $this->farmer('San Isidro', 'Secret Farm');
        $this->report($owner);
        $other = $this->farmer('Bagong Silang', 'Other');

        $f = $this->actingAs($other)->getJson('/asf-map/data')->assertOk()->json('features.0');
        $this->assertTrue($f['properties']['approx']);
        $this->assertSame($owner->farm_code, $f['properties']['code']);
        $this->assertArrayNotHasKey('farm', $f['properties']);
        $this->assertEquals([121.65, 14.12], $f['geometry']['coordinates']);
    }

    public function test_owner_and_admin_see_exact_location_and_farm(): void
    {
        $owner = $this->farmer('San Isidro', 'Secret Farm');
        $this->report($owner);

        foreach ([$owner, $this->admin()] as $viewer) {
            $f = $this->actingAs($viewer)->getJson('/asf-map/data')->json('features.0');
            $this->assertFalse($f['properties']['approx']);
            $this->assertSame($owner->farm_code, $f['properties']['code']);
            $this->assertStringNotContainsString('Secret Farm', json_encode($f));
            $this->assertEquals([121.654321, 14.123456], $f['geometry']['coordinates']);
        }
    }

    public function test_ruled_out_non_asf_and_closed_are_hidden_by_default(): void
    {
        $u = $this->farmer();
        $this->report($u, ['asf_status' => 'ruled_out']);
        $this->report($u, ['asf_status' => null]);
        $this->report($u, ['status' => 'resolved']);
        $this->report($u, ['asf_status' => 'suspected']);

        $viewer = $this->farmer('Elsewhere');
        $this->assertCount(1, $this->actingAs($viewer)->getJson('/asf-map/data')->json('features'));
        $this->assertCount(2, $this->actingAs($viewer)->getJson('/asf-map/data?closed=1')->json('features'));
        $this->assertCount(1, $this->actingAs($viewer)->getJson('/asf-map/data?status=ruled_out')->json('features'));
    }

    public function test_barangay_risk_levels_use_settings(): void
    {
        $u = $this->farmer('Rizal');
        foreach (range(1, 3) as $i) {
            $this->report($u, ['barangay' => $i === 2 ? ' rizal ' : 'Rizal']);
        }
        $j = $this->actingAs($u)->getJson('/asf-map/data')->json();
        $this->assertCount(1, $j['barangays']);
        $this->assertSame(3, $j['barangays'][0]['cases']);
        $this->assertSame('moderate', $j['barangays'][0]['risk']);
        $this->assertSame(1, $j['stats']['barangays']);

        Setting::set('asf.high_min', 3);
        $this->assertSame('high', $this->actingAs($u)->getJson('/asf-map/data')->json('barangays.0.risk'));
    }

    public function test_admin_can_change_asf_status(): void
    {
        $r = $this->report($this->farmer(), ['asf_status' => 'suspected']);
        $this->actingAs($this->admin())->post(route('admin.asf.set', $r), ['stage' => 'confirmed'])->assertRedirect();
        $this->assertSame('confirmed', $r->fresh()->asf_status);
        $this->assertSame('confirmed', $r->fresh()->asf_stage);
    }

    public function test_farmer_cannot_change_asf_status(): void
    {
        $u = $this->farmer();
        $r = $this->report($u, ['asf_status' => 'suspected']);
        $this->actingAs($u)->post(route('admin.asf.set', $r), ['stage' => 'ruled_out'])->assertForbidden();
        $this->assertSame('suspected', $r->fresh()->asf_status);
    }

    public function test_unflagged_report_cannot_be_given_asf_status(): void
    {
        $r = $this->report($this->farmer(), ['asf_status' => null]);
        $this->actingAs($this->admin())->post(route('admin.asf.set', $r), ['stage' => 'confirmed'])->assertStatus(422);
    }

    public function test_admin_saves_valid_settings_and_rejects_bad_ones(): void
    {
        $a = $this->admin();
        $this->actingAs($a)->post(route('admin.asf.save'), ['red_km' => 1, 'watch_km' => 5, 'moderate_min' => 2, 'high_min' => 4])->assertRedirect();
        $this->assertEquals(5, Setting::asf()['watch_km']);

        $this->actingAs($a)->post(route('admin.asf.save'), ['red_km' => 5, 'watch_km' => 1, 'moderate_min' => 4, 'high_min' => 2])
            ->assertSessionHasErrors(['watch_km', 'high_min']);
        $this->assertEquals(5, Setting::asf()['watch_km']);
    }

    public function test_farmer_cannot_save_settings(): void
    {
        $this->actingAs($this->farmer())->post(route('admin.asf.save'), ['red_km' => 1, 'watch_km' => 3, 'moderate_min' => 3, 'high_min' => 6])->assertForbidden();
    }

    public function test_pages_render(): void
    {
        $u = $this->farmer();
        $this->report($u, ['asf_status' => 'suspected']);
        $other = $this->farmer('San Isidro', 'B');
        $this->actingAs($other)->get('/asf-map')->assertOk()->assertSee('ASF map');
        $this->actingAs($other)->get('/health/create')->assertOk()->assertSee('suspect African swine fever');
        $this->actingAs($other)->get('/dashboard')->assertOk()->assertSee('ASF in your barangay');
        $this->actingAs($u)->get('/health')->assertOk()->assertSee('ASF suspected');
        $a = $this->admin();
        $this->actingAs($a)->get('/admin')->assertOk()->assertSee('Open ASF cases');
        $this->actingAs($a)->get('/admin/reports?asf=1')->assertOk();
        $this->actingAs($a)->get('/admin/standards')->assertOk()->assertSee('Save ASF settings');
    }
}
