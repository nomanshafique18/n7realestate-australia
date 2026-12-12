<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = Setting::allKeyed();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_title' => ['nullable', 'string', 'max:191'],
            'site_tagline' => ['nullable', 'string', 'max:191'],
            'copyright_text' => ['nullable', 'string', 'max:255'],
            'site_logo_file' => ['nullable', 'image', 'max:5120'],
            'site_favicon_file' => ['nullable', 'mimes:ico,png,jpg,jpeg,svg,webp', 'max:2048'],

            'contact_phone' => ['nullable', 'string', 'max:191'],
            'contact_email' => ['nullable', 'email', 'max:191'],
            'contact_address' => ['nullable', 'string', 'max:500'],
            'google_maps_url' => ['nullable', 'url', 'max:500'],

            'social_instagram' => ['nullable', 'url', 'max:500'],
            'social_facebook' => ['nullable', 'url', 'max:500'],
            'social_whatsapp' => ['nullable', 'url', 'max:500'],
            'social_youtube' => ['nullable', 'url', 'max:500'],
            'social_linkedin' => ['nullable', 'url', 'max:500'],
        ]);

        $groups = [
            'general' => [
                'site_title' => 'text',
                'site_tagline' => 'text',
                'copyright_text' => 'text',
            ],
            'contact' => [
                'contact_phone' => 'text',
                'contact_email' => 'email',
                'contact_address' => 'textarea',
                'google_maps_url' => 'url',
            ],
            'social' => [
                'social_instagram' => 'url',
                'social_facebook' => 'url',
                'social_whatsapp' => 'url',
                'social_youtube' => 'url',
                'social_linkedin' => 'url',
            ],
        ];

        foreach ($groups as $group => $fields) {
            foreach ($fields as $key => $type) {
                if (array_key_exists($key, $validated)) {
                    Setting::set($key, $validated[$key], $group, $type);
                }
            }
        }

        if ($request->hasFile('site_logo_file')) {
            $logoPath = $this->uploadSettingFile($request, 'site_logo_file');
            Setting::set('site_logo', $logoPath, 'general', 'image');
        }

        if ($request->hasFile('site_favicon_file')) {
            $faviconPath = $this->uploadSettingFile($request, 'site_favicon_file');
            Setting::set('site_favicon', $faviconPath, 'general', 'image');
        }

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Settings updated successfully.');
    }

    protected function uploadSettingFile(Request $request, string $field): string
    {
        $directory = 'uploads/settings';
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

