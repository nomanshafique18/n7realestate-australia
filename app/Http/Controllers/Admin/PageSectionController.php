<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PageSectionRequest;
use App\Models\Page;
use App\Models\PageSection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PageSectionController extends Controller
{
    public function index(Request $request, ?Page $page = null): View
    {
        $query = PageSection::with('page')->withCount('services')->orderBy('sort_order')->orderBy('id');

        if ($page) {
            $query->where('page_id', $page->id);
            $sections = $query->get();

            return view('admin.pages.sections.index', compact('page', 'sections'));
        }

        if ($request->filled('type')) {
            $query->where('section_type', $request->string('type'));
        }

        if ($request->filled('page_id')) {
            if ($request->input('page_id') === 'global') {
                $query->whereNull('page_id');
            } else {
                $query->where('page_id', (int) $request->input('page_id'));
            }
        }

        $sections = $query->get();
        $pages = Page::orderBy('sort_order')->orderBy('title')->get();
        $sectionTypes = PageSection::SECTION_TYPES;

        return view('admin.sections.index', compact('sections', 'pages', 'sectionTypes'));
    }

    public function create(Request $request, ?Page $page = null): View
    {
        $pages = Page::orderBy('sort_order')->orderBy('title')->get();
        $sectionTypes = PageSection::SECTION_TYPES;

        if ($page) {
            return view('admin.pages.sections.create', compact('page', 'pages', 'sectionTypes'));
        }

        return view('admin.sections.create', compact('pages', 'sectionTypes'));
    }

    public function store(PageSectionRequest $request, ?Page $page = null): RedirectResponse
    {
        $validated = $request->validated();
        $pageId = $page ? $page->id : ($validated['page_id'] ?? null);

        $data = $validated['data'] ?? [];
        $data = $this->handleDynamicMediaUploads($request, $data);

        $defaultOrder = PageSection::defaultOrderFor($validated['section_type']);

        PageSection::create([
            'page_id' => $pageId,
            'section_type' => $validated['section_type'],
            'title' => $validated['title'] ?? null,
            'subtitle' => $validated['subtitle'] ?? null,
            'content' => $validated['content'] ?? null,
            'image' => $this->uploadMedia($request, 'image_file', 'uploads/sections/images'),
            'thumbnail' => $this->uploadMedia($request, 'thumbnail_file', 'uploads/sections/images'),
            'video' => $this->uploadMedia($request, 'video_file', 'uploads/sections/videos'),
            'button_text' => $validated['button_text'] ?? null,
            'button_url' => $validated['button_url'] ?? null,
            'data' => $data,
            'sort_order' => $validated['sort_order'] ?? $defaultOrder,
            'is_active' => $request->boolean('is_active', true),
        ]);

        if ($page) {
            return redirect()
                ->route('admin.pages.sections.index', $page)
                ->with('success', 'Page section created successfully.');
        }

        return redirect()
            ->route('admin.sections.index')
            ->with('success', 'Section created successfully.');
    }

    public function edit(...$args): View
    {
        [$page, $section] = $this->resolvePageAndSection($args);
        $pages = Page::orderBy('sort_order')->orderBy('title')->get();
        $sectionTypes = PageSection::SECTION_TYPES;

        if ($page) {
            return view('admin.pages.sections.edit', compact('page', 'section', 'pages', 'sectionTypes'));
        }

        return view('admin.sections.edit', compact('section', 'pages', 'sectionTypes'));
    }

    public function update(PageSectionRequest $request, ...$args): RedirectResponse
    {
        [$page, $section] = $this->resolvePageAndSection($args);
        $validated = $request->validated();

        $existingData = is_array($section->data) ? $section->data : [];
        if ($validated['section_type'] === 'featured_properties') {
            $existingData = array_filter(
                $existingData,
                fn ($key) => ! preg_match('/^prop\d+_/', (string) $key),
                ARRAY_FILTER_USE_KEY
            );
        } elseif ($validated['section_type'] === 'explore_locations') {
            $existingData = array_filter(
                $existingData,
                fn ($key) => ! preg_match('/^loc\d+_/', (string) $key),
                ARRAY_FILTER_USE_KEY
            );
        } elseif ($validated['section_type'] === 'testimonials') {
            $existingData = array_filter(
                $existingData,
                fn ($key) => ! preg_match('/^testi\d+_/', (string) $key),
                ARRAY_FILTER_USE_KEY
            );
        } elseif ($validated['section_type'] === 'blogs') {
            $existingData = array_filter(
                $existingData,
                fn ($key) => ! preg_match('/^blog\d+_/', (string) $key),
                ARRAY_FILTER_USE_KEY
            );
        }

        $incomingData = $validated['data'] ?? [];
        $mergedData = array_merge($existingData, $incomingData);
        $mergedData = $this->handleDynamicMediaUploads($request, $mergedData);

        $image = $this->uploadMedia($request, 'image_file', 'uploads/sections/images', $section->image);
        $thumbnail = $this->uploadMedia($request, 'thumbnail_file', 'uploads/sections/images', $section->thumbnail);
        $video = $this->uploadMedia($request, 'video_file', 'uploads/sections/videos', $section->video);

        $section->update([
            'page_id' => $page ? $page->id : ($validated['page_id'] ?? null),
            'section_type' => $validated['section_type'],
            'title' => $validated['title'] ?? null,
            'subtitle' => $validated['subtitle'] ?? null,
            'content' => $validated['content'] ?? null,
            'image' => $image,
            'thumbnail' => $thumbnail,
            'video' => $video,
            'button_text' => $validated['button_text'] ?? null,
            'button_url' => $validated['button_url'] ?? null,
            'data' => $mergedData,
            'sort_order' => $validated['sort_order'] ?? $section->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        if ($page) {
            return redirect()
                ->route('admin.pages.sections.index', $page)
                ->with('success', 'Page section updated successfully.');
        }

        return redirect()
            ->route('admin.sections.index')
            ->with('success', 'Section updated successfully.');
    }

    public function destroy(...$args): RedirectResponse
    {
        [$page, $section] = $this->resolvePageAndSection($args);
        $section->delete();

        if ($page) {
            return redirect()
                ->route('admin.pages.sections.index', $page)
                ->with('success', 'Page section deleted successfully.');
        }

        return redirect()
            ->route('admin.sections.index')
            ->with('success', 'Section deleted successfully.');
    }

    public function reorder(Request $request, Page $page): JsonResponse
    {
        $validated = $request->validate([
            'order' => ['required', 'array'],
            'order.*' => ['integer'],
        ]);

        foreach ($validated['order'] as $position => $sectionId) {
            PageSection::where('id', $sectionId)
                ->where('page_id', $page->id)
                ->update(['sort_order' => $position + 1]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Resolve optional Page and PageSection route parameters for both standalone and scoped routes.
     *
     * @return array{0: Page|null, 1: PageSection}
     */
    protected function resolvePageAndSection(array $args): array
    {
        if (count($args) === 2) {
            $page = $args[0] instanceof Page ? $args[0] : Page::findOrFail($args[0]);
            $section = $args[1] instanceof PageSection ? $args[1] : PageSection::findOrFail($args[1]);

            return [$page, $section];
        }

        $section = $args[0] instanceof PageSection ? $args[0] : PageSection::findOrFail($args[0]);

        return [null, $section];
    }

    protected function handleDynamicMediaUploads(Request $request, array $data): array
    {
        foreach ($request->allFiles() as $field => $file) {
            if (preg_match('/^(prop|loc|testi|blog)(\d+)_img_file$/', (string) $field, $matches)) {
                $prefix = $matches[1];
                $idx = $matches[2];
                $data["{$prefix}{$idx}_img"] = $this->uploadMedia(
                    $request,
                    $field,
                    'uploads/sections/images',
                    $data["{$prefix}{$idx}_img"] ?? null
                );
            }
        }

        return $data;
    }

    protected function uploadMedia(Request $request, string $field, string $directory, ?string $existing = null): ?string
    {
        if (! $request->hasFile($field)) {
            return $existing;
        }

        $targetDir = public_path($directory);
        if (! File::exists($targetDir)) {
            File::makeDirectory($targetDir, 0755, true);
        }

        $file = $request->file($field);
        $filename = Str::random(12) . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move($targetDir, $filename);

        return $directory . '/' . $filename;
    }
}

