<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PageSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_id',
        'section_type',
        'title',
        'subtitle',
        'content',
        'image',
        'thumbnail',
        'video',
        'button_text',
        'button_url',
        'data',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'data' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public const SECTION_TYPES = [
        'Home Page Sections' => [
            'hero' => 'Hero Banner',
            'property_search' => 'Property Search & Filters',
            'who_we_are' => 'Who We Are?',
            'mission_vision' => 'Our Mission & Vision',
            'stats' => 'Key Statistics',
            'newsletter' => 'Newsletter Banner',
            'featured_properties' => 'Featured Properties',
            'explore_locations' => 'Explore Properties by Location',
            'testimonials' => 'Testimonials (What Our Clients Say)',
            'blogs' => 'Blogs & Articles',
        ],
    ];

    public static function allSectionTypes(): array
    {
        $flat = [];
        foreach (self::SECTION_TYPES as $group => $types) {
            foreach ($types as $key => $label) {
                $flat[$key] = $label;
            }
        }

        return $flat;
    }

    public static function defaultOrderFor(string $sectionType): int
    {
        $keys = array_keys(self::allSectionTypes());
        $index = array_search($sectionType, $keys, true);

        return $index !== false ? $index + 1 : 1;
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class, 'page_section_id')->orderBy('sort_order');
    }
}

