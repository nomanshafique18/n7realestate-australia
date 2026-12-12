<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminProfileModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_and_update_profile_and_password(): void
    {
        $admin = User::factory()->create([
            'name' => 'Original Admin',
            'email' => 'orig-' . uniqid() . '@n7realestate.com.au',
            'password' => Hash::make('oldpassword123'),
        ]);

        $this->actingAs($admin)
            ->get(route('admin.profile.edit'))
            ->assertOk()
            ->assertSee('Admin Profile');

        // Wrong current password should fail
        $this->actingAs($admin)
            ->put(route('admin.profile.update'), [
                'name' => 'Updated Admin',
                'email' => $admin->email,
                'current_password' => 'wrong-pass',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertSessionHasErrors('current_password');

        // Valid update with password
        $newEmail = 'updated-' . uniqid() . '@n7realestate.com.au';
        $this->actingAs($admin)
            ->put(route('admin.profile.update'), [
                'name' => 'Updated Admin',
                'email' => $newEmail,
                'current_password' => 'oldpassword123',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect(route('admin.profile.edit'));

        $admin->refresh();
        $this->assertEquals('Updated Admin', $admin->name);
        $this->assertEquals($newEmail, $admin->email);
        $this->assertTrue(Hash::check('newpassword123', $admin->password));
    }
}

