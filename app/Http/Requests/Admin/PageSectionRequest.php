<?php

namespace App\Http\Requests\Admin;

use App\Models\PageSection;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PageSectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'page_id' => ['nullable', 'exists:pages,id'],
            'section_type' => ['required', 'string', Rule::in(array_keys(PageSection::allSectionTypes()))],
            'title' => ['nullable', 'string', 'max:191'],
            'subtitle' => ['nullable', 'string', 'max:191'],
            'content' => ['nullable', 'string'],
            'button_text' => ['nullable', 'string', 'max:191'],
            'button_url' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'data' => ['nullable', 'array'],
            'image_file' => ['nullable', 'image', 'max:20480'],
            'thumbnail_file' => ['nullable', 'image', 'max:20480'],
            'video_file' => ['nullable', 'mimetypes:video/mp4,video/webm,video/ogg,video/quicktime', 'max:102400'],
        ];

        for ($i = 1; $i <= 20; $i++) {
            $rules["prop{$i}_img_file"] = ['nullable', 'image', 'max:20480'];
            $rules["loc{$i}_img_file"] = ['nullable', 'image', 'max:20480'];
            $rules["testi{$i}_img_file"] = ['nullable', 'image', 'max:20480'];
            $rules["blog{$i}_img_file"] = ['nullable', 'image', 'max:20480'];
        }

        return $rules;
    }
}
