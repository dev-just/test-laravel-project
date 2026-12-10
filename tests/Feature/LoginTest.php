<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_log_in_by_name_and_reach_the_dashboard(): void
    {
        $user = User::create([
            'name' => 'test-user',
            'email' => 'test@example.com',
            'password' => 'secret-password',
        ]);

        $response = $this->post(route('auth.store'), [
            'name' => 'test-user',
            'password' => 'secret-password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_invalid_credentials_do_not_log_in(): void
    {
        $response = $this->post(route('auth.store'), [
            'name' => 'missing-user',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('name');
        $this->assertGuest();
    }
}
