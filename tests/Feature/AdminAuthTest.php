<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_route_redirects_to_admin_login(): void
    {
        $response = $this->get('/login');

        $response->assertRedirect('/admin/login');
    }

    public function test_admin_root_redirects_to_admin_dashboard(): void
    {
        $response = $this->get('/admin');

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_guest_is_redirected_from_dashboard_to_admin_login(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_login_page_renders(): void
    {
        $response = $this->get('/admin/login');

        $response->assertOk();
        $response->assertSee('Admin Sign In');
    }

    public function test_authenticated_user_can_view_dashboard_and_is_redirected_from_login(): void
    {
        $user = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin-test-' . uniqid() . '@n7realestate.com.au',
            'password' => Hash::make('secret123'),
        ]);

        $this->actingAs($user)
            ->get('/admin/login')
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Listed Properties')
            ->assertSee('Home Page Sections');
    }

    public function test_admin_can_login_and_logout(): void
    {
        $email = 'admin-login-' . uniqid() . '@n7realestate.com.au';
        $user = User::factory()->create([
            'name' => 'Admin User',
            'email' => $email,
            'password' => Hash::make('secret123'),
        ]);

        $this->post('/admin/login', [
            'email' => '',
            'password' => '',
        ])->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();

        $this->post('/admin/login', [
            'email' => $email,
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->post('/admin/login', [
            'email' => $email,
            'password' => 'secret123',
            'remember' => 'on',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post('/admin/logout')
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
    }
}
