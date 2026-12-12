<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard overview synced with frontend sections.
     */
    public function index(): View
    {
        $stats = [
            [
                'label' => 'Listed Properties',
                'value' => '350+',
                'subtext' => 'Buy, Rent, Sell & Lease',
                'icon' => 'bi-buildings',
                'accent' => 'gold',
            ],
            [
                'label' => 'Featured Locations',
                'value' => '4',
                'subtext' => 'Melbourne, Victoria',
                'icon' => 'bi-geo-alt',
                'accent' => 'dark',
            ],
            [
                'label' => 'Blogs & Articles',
                'value' => '3',
                'subtext' => 'Published insights',
                'icon' => 'bi-journal-richtext',
                'accent' => 'gold',
            ],
            [
                'label' => 'Client Testimonials',
                'value' => '6',
                'subtext' => '2,859+ satisfied clients',
                'icon' => 'bi-chat-quote',
                'accent' => 'dark',
            ],
        ];

        $recentProperties = [
            [
                'title' => '13 Salford Avenue, Balwyn, Vic 3103',
                'category' => 'Rent',
                'type' => 'House',
                'price' => '$1,600 Per Week',
                'specs' => '5 Bed · 3 Bath · 2 Car',
                'status' => 'Published',
            ],
            [
                'title' => '28 Balwyn Road, Canterbury, Vic 3126',
                'category' => 'Buy',
                'type' => 'House',
                'price' => '$2,450,000',
                'specs' => '4 Bed · 3 Bath · 2 Car',
                'status' => 'Published',
            ],
            [
                'title' => '4/12 Castro Way, Derrimut, Vic 3026',
                'category' => 'Lease',
                'type' => 'Townhouse',
                'price' => '$780 Per Week',
                'specs' => '3 Bed · 2 Bath · 2 Car',
                'status' => 'Published',
            ],
            [
                'title' => '19 Doncaster Road, Balwyn North, Vic 3104',
                'category' => 'Sell',
                'type' => 'House',
                'price' => '$1,890,000',
                'specs' => '4 Bed · 2 Bath · 2 Car',
                'status' => 'Draft',
            ],
        ];

        $frontendSections = [
            ['name' => 'Top Bar & Main Header', 'status' => 'Active'],
            ['name' => 'Hero Banner', 'status' => 'Active'],
            ['name' => 'Property Search & Filters', 'status' => 'Active'],
            ['name' => 'Who We Are?', 'status' => 'Active'],
            ['name' => 'Our Mission & Vision', 'status' => 'Active'],
            ['name' => 'Key Statistics', 'status' => 'Active'],
            ['name' => 'Newsletter Banner', 'status' => 'Active'],
            ['name' => 'Featured Properties', 'status' => 'Active'],
            ['name' => 'Explore Locations', 'status' => 'Active'],
            ['name' => 'Testimonials', 'status' => 'Active'],
            ['name' => 'Blogs & Articles', 'status' => 'Active'],
        ];

        return view('admin.dashboard', compact('stats', 'recentProperties', 'frontendSections'));
    }
}

