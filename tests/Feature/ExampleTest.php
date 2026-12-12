<?php

namespace Tests\Feature;

use App\Models\PageSection;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     *
     * @return void
     */
    public function test_the_application_returns_a_successful_response()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_home_page_renders_dynamic_hero_section(): void
    {
        PageSection::where('section_type', 'hero')->delete();

        PageSection::create([
            'section_type' => 'hero',
            'title' => 'Discover Your [Dream] Home',
            'content' => 'Custom dynamic hero description.',
            'button_text' => 'Explore Now',
            'button_url' => '/properties',
            'data' => [
                'secondary_button_text' => 'Book Viewing',
                'secondary_button_url' => '/book',
            ],
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Discover Your <span class="text-gold">Dream</span> Home', false)
            ->assertSee('Custom dynamic hero description.')
            ->assertSee('Explore Now')
            ->assertSee('Book Viewing');
    }

    public function test_home_page_renders_dynamic_who_we_are_section(): void
    {
        PageSection::create([
            'section_type' => 'who_we_are',
            'title' => 'About N7 Australia',
            'content' => 'Trusted real estate specialists in Melbourne.',
            'image' => 'uploads/sections/images/custom-n7.png',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('About N7 Australia')
            ->assertSee('Trusted real estate specialists in Melbourne.')
            ->assertSee('uploads/sections/images/custom-n7.png');
    }

    public function test_home_page_renders_dynamic_mission_vision_section(): void
    {
        PageSection::create([
            'section_type' => 'mission_vision',
            'title' => 'Building [lasting] homes for families.',
            'button_text' => 'Learn More',
            'button_url' => '/about',
            'image' => 'uploads/sections/images/mv-1.png',
            'thumbnail' => 'uploads/sections/images/mv-2.png',
            'data' => [
                'mission_title' => 'Dynamic Mission',
                'mission_text' => 'Delivering quality homes.',
                'vision_title' => 'Dynamic Vision',
                'vision_text' => 'Leading Australian real estate.',
            ],
            'sort_order' => 4,
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Building <span class="text-gold">lasting</span> homes for families.', false)
            ->assertSee('Dynamic Mission')
            ->assertSee('Delivering quality homes.')
            ->assertSee('Dynamic Vision')
            ->assertSee('Leading Australian real estate.')
            ->assertSee('Learn More')
            ->assertSee('uploads/sections/images/mv-1.png')
            ->assertSee('uploads/sections/images/mv-2.png');
    }

    public function test_home_page_renders_dynamic_stats_section(): void
    {
        PageSection::create([
            'section_type' => 'stats',
            'title' => 'Key Statistics',
            'data' => [
                'stat1_value' => '500+',
                'stat1_label' => 'Active Listings',
                'stat2_value' => '4,200+',
                'stat2_label' => 'Happy Families',
                'stat3_value' => '25+',
                'stat3_label' => 'Years Experience',
                'stat4_value' => '120+',
                'stat4_label' => 'Suburbs Covered',
            ],
            'sort_order' => 5,
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('500')
            ->assertSee('Active Listings')
            ->assertSee('4,200')
            ->assertSee('Happy Families')
            ->assertSee('25')
            ->assertSee('Years Experience')
            ->assertSee('120')
            ->assertSee('Suburbs Covered');
    }

    public function test_home_page_renders_dynamic_newsletter_section(): void
    {
        PageSection::create([
            'section_type' => 'newsletter',
            'title' => 'Stay Updated With Melbourne Homes',
            'subtitle' => 'Weekly property alerts delivered to your inbox.',
            'button_text' => 'Join Now',
            'image' => 'uploads/sections/images/nl-custom.png',
            'data' => [
                'input_placeholder' => 'Your best email address',
            ],
            'sort_order' => 6,
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Stay Updated With Melbourne Homes')
            ->assertSee('Weekly property alerts delivered to your inbox.')
            ->assertSee('Join Now')
            ->assertSee('Your best email address')
            ->assertSee('uploads/sections/images/nl-custom.png');
    }

    public function test_home_page_renders_dynamic_featured_properties_section(): void
    {
        PageSection::create([
            'section_type' => 'featured_properties',
            'title' => 'Featured Melbourne Homes',
            'button_text' => 'Browse All',
            'button_url' => '/listings',
            'data' => [
                'prop1_badge' => 'Buy',
                'prop1_price' => '$2,150,000',
                'prop1_address' => '45 Collins Street, Melbourne, Vic 3000',
                'prop1_beds' => '4',
                'prop1_baths' => '3',
                'prop1_study' => '1',
                'prop1_parking' => '2',
                'prop1_type' => 'Townhouse',
                'prop1_tags' => 'CBD Access, Luxury Finish, City Views',
                'prop1_img' => 'uploads/sections/images/prop-1.png',
            ],
            'sort_order' => 7,
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Featured Melbourne Homes')
            ->assertSee('Browse All')
            ->assertSee('$2,150,000')
            ->assertSee('45 Collins Street, Melbourne, Vic 3000')
            ->assertSee('Townhouse')
            ->assertSee('CBD Access')
            ->assertSee('uploads/sections/images/prop-1.png');
    }

    public function test_home_page_renders_dynamic_explore_locations_section(): void
    {
        PageSection::create([
            'section_type' => 'explore_locations',
            'title' => 'Top Australian Suburbs',
            'data' => [
                'loc1_label' => '/ Suburb',
                'loc1_title' => 'Balwyn, Victoria',
                'loc1_url' => '/locations/balwyn',
                'loc1_img' => 'uploads/sections/images/loc-1.png',
            ],
            'sort_order' => 8,
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Top Australian Suburbs')
            ->assertSee('/ Suburb')
            ->assertSee('Balwyn, Victoria')
            ->assertSee('uploads/sections/images/loc-1.png');
    }

    public function test_home_page_renders_dynamic_testimonials_section(): void
    {
        PageSection::create([
            'section_type' => 'testimonials',
            'title' => 'Client Stories',
            'subtitle' => 'Hear directly from our Melbourne homeowners.',
            'data' => [
                'testi1_quote' => 'Amazing service from start to finish.',
                'testi1_name' => 'Liam Carter',
                'testi1_role' => 'Home Buyer, Doncaster',
                'testi1_img' => 'uploads/sections/images/avatar-1.png',
            ],
            'sort_order' => 9,
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Client Stories')
            ->assertSee('Hear directly from our Melbourne homeowners.')
            ->assertSee('Amazing service from start to finish.')
            ->assertSee('Liam Carter')
            ->assertSee('Home Buyer, Doncaster')
            ->assertSee('uploads/sections/images/avatar-1.png');
    }

    public function test_home_page_renders_dynamic_blogs_section(): void
    {
        PageSection::create([
            'section_type' => 'blogs',
            'title' => 'Real Estate Insights',
            'button_text' => 'All Articles',
            'button_url' => '/blogs',
            'data' => [
                'blog1_badge' => 'Market',
                'blog1_title' => 'Melbourne Property Trends 2026',
                'blog1_date' => 'June 15th, 2026',
                'blog1_url' => '/blogs/trends-2026',
                'blog1_img' => 'uploads/sections/images/blog-1.png',
            ],
            'sort_order' => 10,
            'is_active' => true,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Real Estate Insights')
            ->assertSee('All Articles')
            ->assertSee('Market')
            ->assertSee('Melbourne Property Trends 2026')
            ->assertSee('June 15th, 2026')
            ->assertSee('uploads/sections/images/blog-1.png');
    }

    public function test_home_page_renders_dynamic_settings_in_header_and_footer(): void
    {
        Setting::set('site_tagline', 'Your Trusted Melbourne Property Partner', 'general');
        Setting::set('copyright_text', '© 2026 N7 Australia Pty Ltd', 'general');
        Setting::set('contact_phone', '+61 3 9000 1234', 'contact');
        Setting::set('contact_email', 'hello@n7realestate.com.au', 'contact');
        Setting::set('contact_address', '100 Collins St, Melbourne VIC 3000', 'contact');
        Setting::set('social_instagram', 'https://instagram.com/n7aus', 'social', 'url');
        Setting::set('social_linkedin', 'https://linkedin.com/company/n7aus', 'social', 'url');

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('+61 3 9000 1234')
            ->assertSee('hello@n7realestate.com.au')
            ->assertSee('100 Collins St, Melbourne VIC 3000')
            ->assertSee('Your Trusted Melbourne Property Partner')
            ->assertSee('© 2026 N7 Australia Pty Ltd')
            ->assertSee('https://instagram.com/n7aus')
            ->assertSee('https://linkedin.com/company/n7aus');
    }
}
