<?php

namespace Tests\Feature;

use App\Models\Pen;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PensWithoutBeddingTest extends TestCase
{
    use RefreshDatabase;

    public function test_pen_and_dashboard_pages_work_and_bedding_is_gone(): void
    {
        $u = User::create(['name' => 'F', 'email' => 'f@example.com', 'password' => 'password123', 'role' => 'farmer', 'barangay' => 'X']);
        $pen = Pen::create(['user_id' => $u->id, 'name' => 'Pen A', 'length_m' => 4, 'width_m' => 3, 'stage' => 'grower', 'space_per_pig' => 0.8]);

        foreach (['/dashboard', '/pens', "/pens/{$pen->id}", '/'] as $url) {
            $this->actingAs($u)->get($url)->assertOk()->assertDontSee('edding');
        }
        $this->actingAs($u)->get('/bedding')->assertNotFound();
    }
}
