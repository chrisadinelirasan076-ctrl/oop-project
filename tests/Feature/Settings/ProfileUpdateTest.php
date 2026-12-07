<?php

namespace Tests\Feature\Settings;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('profile'));

        $response->assertOk();
        $response->assertSee('My Account Profile');
        $response->assertSee($user->email);
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create([
            'name' => 'Old Name',
            'department' => 'Old Dept',
            'phone' => '+63 911 111 1111',
        ]);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'New Name',
            'department' => 'New Dept',
            'phone' => '+63 922 222 2222',
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals('New Name', $user->fresh()->name);
        $this->assertEquals('New Dept', $user->fresh()->department);
        $this->assertEquals('+63 922 222 2222', $user->fresh()->phone);
    }

    public function test_user_can_update_their_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('old-password123'),
        ]);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name,
            'current_password' => 'old-password123',
            'new_password' => 'new-password456',
            'new_password_confirmation' => 'new-password456',
        ]);

        $response->assertSessionHas('success');
        $this->assertTrue(Hash::check('new-password456', $user->fresh()->password));
    }

    public function test_password_update_fails_with_invalid_current_password(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('old-password123'),
        ]);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name,
            'current_password' => 'wrong-current-password',
            'new_password' => 'new-password456',
            'new_password_confirmation' => 'new-password456',
        ]);

        $response->assertSessionHasErrors('current_password');
        $this->assertTrue(Hash::check('old-password123', $user->fresh()->password));
    }
}
