<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $homePage = Page::where('is_active', true)
            ->where(function ($q) {
                $q->where('slug', 'home')
                    ->orWhere('title', 'Home');
            })
            ->orderByRaw("CASE WHEN slug = 'home' THEN 0 ELSE 1 END")
            ->first();

        $heroSection = $this->resolveSection('hero', $homePage);
        $whoWeAreSection = $this->resolveSection('who_we_are', $homePage);
        $missionVisionSection = $this->resolveSection('mission_vision', $homePage);
        $statsSection = $this->resolveSection('stats', $homePage);
        $newsletterSection = $this->resolveSection('newsletter', $homePage);
        $featuredPropertiesSection = $this->resolveSection('featured_properties', $homePage);
        $exploreLocationsSection = $this->resolveSection('explore_locations', $homePage);
        $testimonialsSection = $this->resolveSection('testimonials', $homePage);
        $blogsSection = $this->resolveSection('blogs', $homePage);

        return view('home', compact(
            'heroSection',
            'whoWeAreSection',
            'missionVisionSection',
            'statsSection',
            'newsletterSection',
            'featuredPropertiesSection',
            'exploreLocationsSection',
            'testimonialsSection',
            'blogsSection'
        ));
    }

    public function subscribe(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:191'],
        ]);

        Contact::create([
            'type' => 'newsletter',
            'email' => $validated['email'],
            'subject' => 'Newsletter Subscription',
            'message' => 'Subscribed via home page newsletter form.',
            'is_read' => false,
        ]);

        return back()->with('newsletter_success', 'Thank you for subscribing to our newsletter!');
    }

    protected function resolveSection(string $sectionType, ?Page $homePage): ?PageSection
    {
        return PageSection::query()
            ->where('section_type', $sectionType)
            ->where('is_active', true)
            ->when($homePage, fn ($q) => $q->orderByRaw('CASE WHEN page_id = ? THEN 0 ELSE 1 END', [$homePage->id]))
            ->orderBy('sort_order')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->first();
    }
}

