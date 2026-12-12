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

class ServiceController extends Controller
{
    public function index(Request $request, ...$args): View
    {
        [$page, $section] = $this->resolveContext($args);

        $services = Service::with('pageSection')
            ->when($section, fn ($q) => $q->where('page_section_id', $section->id))
            ->when(! $section && $request->filled('page_section_id'), fn ($q) => $q->where('page_section_id', (int) $request->input('page_section_id')))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($section) {
            return view('admin.pages.sections.services.index', compact('page', 'section', 'services'));
        }

        return view('admin.services.index', compact('services'));
    }

    public function create(...$args): View
    {
        [$page, $section] = $this->resolveContext($args);
        $sections = PageSection::orderBy('sort_order')->get();

        if ($section) {
            return view('admin.pages.sections.services.create', compact('page', 'section', 'sections'));
        }

        return view('admin.services.create', compact('sections'));
    }

    public function store(ServiceRequest $request, ...$args): RedirectResponse
    {
        [$page, $section] = $this->resolveContext($args);
        $validated = $request->validated();

        $sectionId = $section ? $section->id : ($validated['page_section_id'] ?? null);
        $slugSource = ! empty($validated['slug']) ? $validated['slug'] : $validated['title'];
        $nextSort = (Service::when($sectionId, fn ($q) => $q->where('page_section_id', $sectionId))->max('sort_order') ?? 0) + 1;

        Service::create([
            'page_section_id' => $sectionId,
            'title' => $validated['title'],
            'slug' => Service::generateUniqueSlug($slugSource),
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'icon' => $this->uploadServiceFile($request, 'icon_file'),
            'image' => $this->uploadServiceFile($request, 'image_file'),
            'button_text' => $validated['button_text'] ?? null,
            'button_url' => $validated['button_url'] ?? null,
            'sort_order' => $validated['sort_order'] ?? $nextSort,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return $this->redirectAfterMutation($page, $section, 'Service created successfully.');
    }

    public function edit(...$args): View
    {
        [$page, $section, $service] = $this->resolveContextWithService($args);
        $sections = PageSection::orderBy('sort_order')->get();

        if ($section) {
            return view('admin.pages.sections.services.edit', compact('page', 'section', 'service', 'sections'));
        }

        return view('admin.services.edit', compact('service', 'sections'));
    }

    public function update(ServiceRequest $request, ...$args): RedirectResponse
    {
        [$page, $section, $service] = $this->resolveContextWithService($args);
        $validated = $request->validated();

        $sectionId = $section ? $section->id : ($validated['page_section_id'] ?? $service->page_section_id);
        $slugSource = ! empty($validated['slug']) ? $validated['slug'] : $validated['title'];

        $service->update([
            'page_section_id' => $sectionId,
            'title' => $validated['title'],
            'slug' => Service::generateUniqueSlug($slugSource, $service->id),
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'icon' => $this->uploadServiceFile($request, 'icon_file', $service->icon),
            'image' => $this->uploadServiceFile($request, 'image_file', $service->image),
            'button_text' => $validated['button_text'] ?? null,
            'button_url' => $validated['button_url'] ?? null,
            'sort_order' => $validated['sort_order'] ?? $service->sort_order,
            'is_active' => $request->boolean('is_active'),
        ]);

        return $this->redirectAfterMutation($page, $section, 'Service updated successfully.');
    }

    public function destroy(...$args): RedirectResponse
    {
        [$page, $section, $service] = $this->resolveContextWithService($args);
        $service->delete();

        return $this->redirectAfterMutation($page, $section, 'Service deleted successfully.');
    }

    /**
     * @return array{0: Page|null, 1: PageSection|null}
     */
    protected function resolveContext(array $args): array
    {
        if (count($args) === 2) {
            $page = $args[0] instanceof Page ? $args[0] : Page::findOrFail($args[0]);
            $section = $args[1] instanceof PageSection ? $args[1] : PageSection::findOrFail($args[1]);

            return [$page, $section];
        }
        if (count($args) === 1) {
            $section = $args[0] instanceof PageSection ? $args[0] : PageSection::findOrFail($args[0]);

            return [null, $section];
        }

        return [null, null];
    }

    /**
     * @return array{0: Page|null, 1: PageSection|null, 2: Service}
     */
    protected function resolveContextWithService(array $args): array
    {
        if (count($args) === 3) {
            $page = $args[0] instanceof Page ? $args[0] : Page::findOrFail($args[0]);
            $section = $args[1] instanceof PageSection ? $args[1] : PageSection::findOrFail($args[1]);
            $service = $args[2] instanceof Service ? $args[2] : Service::findOrFail($args[2]);

            return [$page, $section, $service];
        }
        if (count($args) === 2) {
            $section = $args[0] instanceof PageSection ? $args[0] : PageSection::findOrFail($args[0]);
            $service = $args[1] instanceof Service ? $args[1] : Service::findOrFail($args[1]);

            return [null, $section, $service];
        }

        $service = $args[0] instanceof Service ? $args[0] : Service::findOrFail($args[0]);

        return [null, null, $service];
    }

    protected function redirectAfterMutation(?Page $page, ?PageSection $section, string $message): RedirectResponse
    {
        if ($page && $section) {
            return redirect()->route('admin.pages.sections.services.index', [$page, $section])->with('success', $message);
        }

        if ($section) {
            return redirect()->route('admin.sections.services.index', $section)->with('success', $message);
        }

        return redirect()->route('admin.services.index')->with('success', $message);
    }

    protected function uploadServiceFile(Request $request, string $field, ?string $existing = null): ?string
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

