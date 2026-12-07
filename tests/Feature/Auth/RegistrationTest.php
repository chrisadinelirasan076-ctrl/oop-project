<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get(route('register'));

        $response->assertOk();
        $response->assertSee('System Administrator Registration');
    }

    public function test_system_administrator_can_register(): void
    {
        $response = $this->post(route('register.post'), [
            'name' => 'Engr. Admin Reyes',
            'email' => 'engr.admin@school.edu',
            'department' => 'MIS Infrastructure',
            'phone' => '+63 912 345 6789',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Engr. Admin Reyes',
            'email' => 'engr.admin@school.edu',
            'role' => User::ROLE_SYSTEM_ADMIN,
            'is_active' => true,
        ]);
        $response->assertRedirect(route('dashboard'));
    }

    public function test_registration_validates_required_fields(): void
    {
        $response = $this->post(route('register.post'), [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'short',
            'password_confirmation' => 'mismatch',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors(['name', 'email', 'password']);
    }
}
