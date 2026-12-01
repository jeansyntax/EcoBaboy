<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MakeAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_an_admin_with_a_chosen_password(): void
    {
        $this->artisan('ecobaboy:make-admin', ['email' => 'boss@example.com', 'name' => 'Boss'])
            ->expectsQuestion('Password (min 10 characters)', 'a-long-secret-1')
            ->expectsQuestion('Confirm password', 'a-long-secret-1')
            ->assertSuccessful();

        $u = User::where('email', 'boss@example.com')->firstOrFail();
        $this->assertSame('admin', $u->role);
        $this->assertTrue(Hash::check('a-long-secret-1', $u->password));
    }

    public function test_it_rejects_a_short_password(): void
    {
        $this->artisan('ecobaboy:make-admin', ['email' => 'boss@example.com'])
            ->expectsQuestion('Password (min 10 characters)', 'short')
            ->assertFailed();

        $this->assertDatabaseMissing('users', ['email' => 'boss@example.com']);
    }
}
