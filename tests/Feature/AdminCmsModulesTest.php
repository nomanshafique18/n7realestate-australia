<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\PageSection;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminCmsModulesTest extends TestCase
{
    use RefreshDatabase;

    protected function createAdminUser(): User
    {
        return User::factory()->create([
            'name' => 'Admin Tester',
            'email' => 'cms-admin-' . uniqid() . '@n7realestate.com.au',
            'password' => Hash::make('secret123'),
        ]);
    }

    public function test_pages_crud_and_slug_normalization(): void
    {
        $admin = $this->createAdminUser();

        $this->actingAs($admin)
            ->get(route('admin.pages.index'))
            ->assertOk()
            ->assertSee('Pages');

        $this->actingAs($admin)
            ->post(route('admin.pages.store'), [
                'title' => 'About N7 Real Estate',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.pages.index'));

        $page = Page::where('slug', 'about-n7-real-estate')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.pages.update', $page), [
                'title' => 'About N7 Updated',
                'slug' => 'Custom Slug Here',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.pages.index'));

        $this->assertDatabaseHas('pages', [
            'id' => $page->id,
            'slug' => 'custom-slug-here',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.pages.destroy', $page))
            ->assertRedirect(route('admin.pages.index'));

        $this->assertDatabaseMissing('pages', ['id' => $page->id]);
    }

    public function test_page_sections_standalone_page_scoped_and_reorder(): void
    {
        $admin = $this->createAdminUser();
        $page = Page::create([
            'title' => 'Landing Page',
            'slug' => 'landing-page-' . uniqid(),
            'is_active' => true,
        ]);

        // Create page-scoped section
        $this->actingAs($admin)
            ->post(route('admin.pages.sections.store', $page), [
                'section_type' => 'hero',
                'title' => 'Find Your Piece Of [Paradise] In Every Property',
                'data' => ['secondary_button_text' => 'Upcoming Events'],
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.pages.sections.index', $page));

        $section1 = PageSection::where('page_id', $page->id)->firstOrFail();

        $section2 = PageSection::create([
            'page_id' => $page->id,
            'section_type' => 'stats',
            'title' => 'Key Statistics',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        // Reorder sections
        $this->actingAs($admin)
            ->postJson(route('admin.pages.sections.reorder', $page), [
                'order' => [$section2->id, $section1->id],
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertEquals(1, $section2->fresh()->sort_order);
        $this->assertEquals(2, $section1->fresh()->sort_order);

        // Standalone filter check
        $this->actingAs($admin)
            ->get(route('admin.sections.index', ['type' => 'hero', 'page_id' => $page->id]))
            ->assertOk()
            ->assertSee('Find Your Piece Of');
    }

    public function test_services_and_section_content_auto_slug_and_sort_order(): void
    {
        $admin = $this->createAdminUser();
        $page = Page::create([
            'title' => 'Home',
            'slug' => 'home-' . uniqid(),
            'is_active' => true,
        ]);
        $section = PageSection::create([
            'page_id' => $page->id,
            'section_type' => 'featured_properties',
            'title' => 'Find your ideal living space',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        // Standalone service
        $this->actingAs($admin)
            ->post(route('admin.services.store'), [
                'title' => 'Property Appraisal',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.services.index'));

        $this->assertDatabaseHas('services', [
            'slug' => 'property-appraisal',
        ]);

        // Page-scoped section content
        $this->actingAs($admin)
            ->post(route('admin.pages.sections.content.store', [$page, $section]), [
                'title' => 'Buyer Advisory',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.pages.sections.content.index', [$page, $section]));

        // Section-scoped services alias
        $this->actingAs($admin)
            ->post(route('admin.sections.services.store', $section), [
                'title' => 'Property Management',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.sections.services.index', $section));

        $items = Service::where('page_section_id', $section->id)->orderBy('sort_order')->get();
        $this->assertCount(2, $items);
        $this->assertEquals(1, $items[0]->sort_order);
        $this->assertEquals(2, $items[1]->sort_order);
    }
}

