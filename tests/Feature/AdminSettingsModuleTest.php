<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminSettingsModuleTest extends TestCase
{
    use RefreshDatabase;

    protected function createAdminUser(): User
    {
        return User::factory()->create([
            'name' => 'Admin Tester',
            'email' => 'settings-admin-' . uniqid() . '@n7realestate.com.au',
            'password' => Hash::make('secret123'),
        ]);
    }

    public function test_admin_can_view_and_update_global_settings(): void
    {
        $admin = $this->createAdminUser();

        $this->actingAs($admin)
            ->get(route('admin.settings.index'))
            ->assertOk()
            ->assertSee('Global Settings');

        $this->actingAs($admin)
            ->post(route('admin.settings.update'), [
                'site_title' => 'N7 Real Estate Australia',
                'site_tagline' => 'Find Your Piece Of Paradise',
                'copyright_text' => '© 2026 N7 Real Estate Aus',
                'contact_phone' => '+66 1300 N7 1300',
                'contact_email' => 'info@n7realestate.com.au',
                'contact_address' => 'Suite 1, 1/2 Castro Way, Derrimut, VIC 3026',
                'google_maps_url' => 'https://maps.google.com/?q=Melbourne',
                'social_facebook' => 'https://facebook.com/n7realestate',
                'social_instagram' => 'https://instagram.com/n7realestate',
                'social_whatsapp' => 'https://wa.me/611300671300',
                'social_linkedin' => 'https://linkedin.com/company/n7realestate',
                'social_youtube' => 'https://youtube.com/@n7realestate',
            ])
            ->assertRedirect(route('admin.settings.index'));

        $this->assertEquals('N7 Real Estate Australia', Setting::get('site_title'));
        $this->assertEquals('info@n7realestate.com.au', Setting::get('contact_email'));
        $this->assertEquals('https://instagram.com/n7realestate', Setting::get('social_instagram'));
    }

    public function test_social_and_maps_urls_are_validated(): void
    {
        $admin = $this->createAdminUser();

        $this->actingAs($admin)
            ->post(route('admin.settings.update'), [
                'google_maps_url' => 'not-a-valid-url',
                'social_facebook' => 'invalid-url',
            ])
            ->assertSessionHasErrors(['google_maps_url', 'social_facebook']);
    }
}

