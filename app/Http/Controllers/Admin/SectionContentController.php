<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ServiceRequest;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SectionContentController extends Controller
{
    public function index(...$args): View
    {
        [$page, $section] = $this->resolveContext($args);
        $items = $section->services()->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.pages.sections.content.index', compact('page', 'section', 'items'));
    }

    public function create(...$args): View
    {
        [$page, $section] = $this->resolveContext($args);

        return view('admin.pages.sections.content.create', compact('page', 'section'));
    }

    public function store(ServiceRequest $request, ...$args): RedirectResponse
    {
        [$page, $section] = $this->resolveContext($args);
        $validated = $request->validated();

        $slugSource = ! empty($validated['slug']) ? $validated['slug'] : $validated['title'];
        $nextSort = (Service::where('page_section_id', $section->id)->max('sort_order') ?? 0) + 1;

        Service::create([
            'page_section_id' => $section->id,
            'title' => $validated['title'],
            'slug' => Service::generateUniqueSlug($slugSource),
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'icon' => $this->uploadFile($request, 'icon_file'),
            'image' => $this->uploadFile($request, 'image_file'),
            'button_text' => $validated['button_text'] ?? null,
            'button_url' => $validated['button_url'] ?? null,
            'sort_order' => $validated['sort_order'] ?? $nextSort,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return $this->redirectToIndex($page, $section, 'Section content item created successfully.');
    }

    public function edit(...$args): View
    {
        [$page, $section, $content] = $this->resolveContextWithItem($args);

        return view('admin.pages.sections.content.edit', compact('page', 'section', 'content'));
    }

    public function update(ServiceRequest $request, ...$args): RedirectResponse
    {
        [$page, $section, $content] = $this->resolveContextWithItem($args);
        $validated = $request->validated();

        $slugSource = ! empty($validated['slug']) ? $validated['slug'] : $validated['title'];

        $content->update([
            'title' => $validated['title'],
            'slug' => Service::generateUniqueSlug($slugSource, $content->id),
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'icon' => $this->uploadFile($request, 'icon_file', $content->icon),
            'image' => $this->uploadFile($request, 'image_file', $content->image),
            'button_text' => $validated['button_text'] ?? null,
            'button_url' => $validated['button_url'] ?? null,
            'sort_order' => $validated['sort_order'] ?? $content->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        return $this->redirectToIndex($page, $section, 'Section content item updated successfully.');
    }

    public function destroy(...$args): RedirectResponse
    {
        [$page, $section, $content] = $this->resolveContextWithItem($args);
        $content->delete();

        return $this->redirectToIndex($page, $section, 'Section content item deleted successfully.');
    }

    /**
     * @return array{0: Page|null, 1: PageSection}
     */
    protected function resolveContext(array $args): array
    {
        if (count($args) === 2) {
            $page = $args[0] instanceof Page ? $args[0] : Page::findOrFail($args[0]);
            $section = $args[1] instanceof PageSection ? $args[1] : PageSection::findOrFail($args[1]);

            return [$page, $section];
        }

        $section = $args[0] instanceof PageSection ? $args[0] : PageSection::findOrFail($args[0]);

        return [null, $section];
    }

    /**
     * @return array{0: Page|null, 1: PageSection, 2: Service}
     */
    protected function resolveContextWithItem(array $args): array
    {
        if (count($args) === 3) {
            $page = $args[0] instanceof Page ? $args[0] : Page::findOrFail($args[0]);
            $section = $args[1] instanceof PageSection ? $args[1] : PageSection::findOrFail($args[1]);
            $item = $args[2] instanceof Service ? $args[2] : Service::findOrFail($args[2]);

            return [$page, $section, $item];
        }

        $section = $args[0] instanceof PageSection ? $args[0] : PageSection::findOrFail($args[0]);
        $item = $args[1] instanceof Service ? $args[1] : Service::findOrFail($args[1]);

        return [null, $section, $item];
    }

    protected function redirectToIndex(?Page $page, PageSection $section, string $message): RedirectResponse
    {
        if ($page) {
            return redirect()->route('admin.pages.sections.content.index', [$page, $section])->with('success', $message);
        }

        return redirect()->route('admin.sections.content.index', $section)->with('success', $message);
    }

    protected function uploadFile(Request $request, string $field, ?string $existing = null): ?string
    {
        if (! $request->hasFile($field)) {
            return $existing;
        }

        $directory = 'uploads/services';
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

