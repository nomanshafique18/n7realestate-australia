@php
    $item = $service ?? ($content ?? null);
    $isEdit = isset($item);
@endphp

<div class="row g-3">
    @if (! isset($section) && isset($sections))
        <div class="col-md-6">
            <label for="page_section_id" class="form-label fw-semibold small">Linked Page Section (optional)</label>
            <select id="page_section_id" name="page_section_id" class="form-select @error('page_section_id') is-invalid @enderror">
                <option value="">Standalone Service (No Section)</option>
                @foreach ($sections as $sec)
                    <option value="{{ $sec->id }}" {{ (string) old('page_section_id', $item->page_section_id ?? '') === (string) $sec->id ? 'selected' : '' }}>
                        #{{ $sec->id }} — {{ $sec->title ?: $sec->section_type }}
                    </option>
                @endforeach
            </select>
            @error('page_section_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    @elseif (isset($section))
        <input type="hidden" name="page_section_id" value="{{ $section->id }}">
    @endif

    <div class="col-md-6">
        <label for="title" class="form-label fw-semibold small">Title <span class="text-danger">*</span></label>
        <input type="text" id="title" name="title" value="{{ old('title', $item->title ?? '') }}" class="form-control @error('title') is-invalid @enderror" required>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="slug" class="form-label fw-semibold small">Slug (auto-generated if empty)</label>
        <input type="text" id="slug" name="slug" value="{{ old('slug', $item->slug ?? '') }}" class="form-control @error('slug') is-invalid @enderror">
        @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="subtitle" class="form-label fw-semibold small">Subtitle</label>
        <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle', $item->subtitle ?? '') }}" class="form-control @error('subtitle') is-invalid @enderror">
        @error('subtitle')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label fw-semibold small">Description</label>
        <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $item->description ?? '') }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="button_text" class="form-label fw-semibold small">Button Text</label>
        <input type="text" id="button_text" name="button_text" value="{{ old('button_text', $item->button_text ?? '') }}" class="form-control @error('button_text') is-invalid @enderror">
        @error('button_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4">
        <label for="button_url" class="form-label fw-semibold small">Button URL</label>
        <input type="text" id="button_url" name="button_url" value="{{ old('button_url', $item->button_url ?? '') }}" class="form-control @error('button_url') is-invalid @enderror">
        @error('button_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-2">
        <label for="sort_order" class="form-label fw-semibold small">Sort Order</label>
        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? '') }}" min="0" class="form-control @error('sort_order') is-invalid @enderror" placeholder="Auto">
        @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-2 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label small fw-semibold" for="is_active">Active</label>
        </div>
    </div>

    <div class="col-md-6">
        <label for="icon_file" class="form-label fw-semibold small">Icon Upload (uploads/services)</label>
        <input type="file" id="icon_file" name="icon_file" accept="image/*" class="form-control @error('icon_file') is-invalid @enderror">
        @error('icon_file')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if ($isEdit && $item->icon)
            <div class="mt-2 small text-muted">Current: <a href="{{ asset($item->icon) }}" target="_blank">{{ basename($item->icon) }}</a></div>
        @endif
    </div>

    <div class="col-md-6">
        <label for="image_file" class="form-label fw-semibold small">Image Upload (uploads/services)</label>
        <input type="file" id="image_file" name="image_file" accept="image/*" class="form-control @error('image_file') is-invalid @enderror">
        @error('image_file')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if ($isEdit && $item->image)
            <div class="mt-2 small text-muted">Current: <a href="{{ asset($item->image) }}" target="_blank">{{ basename($item->image) }}</a></div>
        @endif
    </div>
</div>

