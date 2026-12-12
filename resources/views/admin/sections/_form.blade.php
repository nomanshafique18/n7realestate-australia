@php
    $isEdit = isset($section);
    $selectedType = old('section_type', $section->section_type ?? request('type', 'hero'));
    $defaultSortOrder = \App\Models\PageSection::defaultOrderFor($selectedType);
    $sectionData = old('data', $isEdit && is_array($section->data) ? $section->data : []);
    $orderMap = [];
    $orderCounter = 1;
    foreach ($sectionTypes as $groupLabel => $types) {
        foreach ($types as $key => $label) {
            $orderMap[$key] = $orderCounter++;
        }
    }
@endphp

<div class="row g-3">
    @if (! isset($page))
        <div class="col-md-6">
            <label for="page_id" class="form-label fw-semibold small">Assigned Page (leave blank for Global)</label>
            <select id="page_id" name="page_id" class="form-select @error('page_id') is-invalid @enderror">
                <option value="">Global (No Page)</option>
                @foreach ($pages as $p)
                    <option value="{{ $p->id }}" {{ (string) old('page_id', $section->page_id ?? request('page_id')) === (string) $p->id ? 'selected' : '' }}>
                        {{ $p->title }} (/{{ $p->slug }})
                    </option>
                @endforeach
            </select>
            @error('page_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    @else
        <input type="hidden" name="page_id" value="{{ $page->id }}">
    @endif

    <div class="col-md-6">
        <label for="section_type" class="form-label fw-semibold small">Section Type <span class="text-danger">*</span></label>
        <select id="section_type" name="section_type" class="form-select @error('section_type') is-invalid @enderror" required>
            @foreach ($sectionTypes as $groupLabel => $types)
                <optgroup label="{{ $groupLabel }}">
                    @foreach ($types as $key => $label)
                        <option value="{{ $key }}" {{ $selectedType === $key ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
        @error('section_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6">
        <label for="title" class="form-label fw-semibold small">Title / Heading</label>
        <input type="text" id="title" name="title" value="{{ old('title', $section->title ?? '') }}" class="form-control @error('title') is-invalid @enderror">
        <div id="heroTitleHint" class="form-text d-none">Wrap any word(s) in <code>[brackets]</code> to highlight in gold.</div>
        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-6 section-group d-none" data-types="hero,property_search,newsletter,testimonials">
        <label for="subtitle" id="subtitleLabel" class="form-label fw-semibold small">Subtitle</label>
        <input type="text" id="subtitle" name="subtitle" value="{{ old('subtitle', $section->subtitle ?? '') }}" class="form-control @error('subtitle') is-invalid @enderror">
        @error('subtitle')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 section-group d-none" data-types="hero,who_we_are">
        <label for="content" class="form-label fw-semibold small">Content / Description</label>
        <textarea id="content" name="content" rows="4" class="form-control @error('content') is-invalid @enderror">{{ old('content', $section->content ?? '') }}</textarea>
        @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4 section-group d-none" data-types="hero,property_search,mission_vision,newsletter,featured_properties,blogs">
        <label for="button_text" class="form-label fw-semibold small">Primary Button Text</label>
        <input type="text" id="button_text" name="button_text" value="{{ old('button_text', $section->button_text ?? '') }}" class="form-control @error('button_text') is-invalid @enderror">
        @error('button_text')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-4 section-group d-none" data-types="hero,mission_vision,featured_properties,blogs">
        <label for="button_url" class="form-label fw-semibold small">Primary Button URL</label>
        <input type="text" id="button_url" name="button_url" value="{{ old('button_url', $section->button_url ?? '') }}" class="form-control @error('button_url') is-invalid @enderror">
        @error('button_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-2">
        <label for="sort_order" class="form-label fw-semibold small">Sort Order</label>
        <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $section->sort_order ?? $defaultSortOrder) }}" min="0" class="form-control @error('sort_order') is-invalid @enderror">
        @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-md-2 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $section->is_active ?? true) ? 'checked' : '' }}>
            <label class="form-check-label small fw-semibold" for="is_active">Active</label>
        </div>
    </div>

    <!-- Media Uploads (per home.blade.php section needs) -->
    <div class="col-md-4 section-group d-none" data-types="hero,who_we_are,mission_vision,newsletter">
        <label for="image_file" class="form-label fw-semibold small">Primary Image (max 20MB)</label>
        <input type="file" id="image_file" name="image_file" accept="image/*" class="form-control @error('image_file') is-invalid @enderror">
        @error('image_file')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if ($isEdit && $section->image)
            <div class="mt-2 small text-muted">Current: <a href="{{ asset($section->image) }}" target="_blank">{{ basename($section->image) }}</a></div>
        @endif
    </div>

    <div class="col-md-4 section-group d-none" data-types="mission_vision">
        <label for="thumbnail_file" class="form-label fw-semibold small">Secondary / Cutout Image (max 20MB)</label>
        <input type="file" id="thumbnail_file" name="thumbnail_file" accept="image/*" class="form-control @error('thumbnail_file') is-invalid @enderror">
        @error('thumbnail_file')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if ($isEdit && $section->thumbnail)
            <div class="mt-2 small text-muted">Current: <a href="{{ asset($section->thumbnail) }}" target="_blank">{{ basename($section->thumbnail) }}</a></div>
        @endif
    </div>

    <div class="col-md-4 section-group d-none" data-types="mission_vision">
        <label for="video_file" class="form-label fw-semibold small">Showcase Video (max 100MB)</label>
        <input type="file" id="video_file" name="video_file" accept="video/*" class="form-control @error('video_file') is-invalid @enderror">
        @error('video_file')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if ($isEdit && $section->video)
            <div class="mt-2 small text-muted">Current: <a href="{{ asset($section->video) }}" target="_blank">{{ basename($section->video) }}</a></div>
        @endif
    </div>
</div>

<!-- Hero Specific Fields -->
<div class="section-group d-none" data-types="hero">
    <hr class="my-4">
    <h5 class="fw-bold mb-3">Hero Banner Options</h5>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-semibold small">Secondary Button Text</label>
            <input type="text" name="data[secondary_button_text]" value="{{ $sectionData['secondary_button_text'] ?? '' }}" class="form-control" placeholder="e.g. Upcoming Events">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small">Secondary Button URL</label>
            <input type="text" name="data[secondary_button_url]" value="{{ $sectionData['secondary_button_url'] ?? '' }}" class="form-control" placeholder="e.g. #events">
        </div>
    </div>
</div>

<!-- Property Search Specific Fields -->
<div class="section-group d-none" data-types="property_search">
    <hr class="my-4">
    <h5 class="fw-bold mb-3">Property Search Tabs</h5>
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label fw-semibold small">Search Tabs (comma-separated)</label>
            <input type="text" name="data[tabs]" value="{{ $sectionData['tabs'] ?? 'Buy, Rent, Sell, Lease' }}" class="form-control">
        </div>
    </div>
</div>

<!-- Mission & Vision Specific Fields -->
<div class="section-group d-none" data-types="mission_vision">
    <hr class="my-4">
    <h5 class="fw-bold mb-3">Mission &amp; Vision Blocks</h5>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-semibold small">Mission Heading</label>
            <input type="text" name="data[mission_title]" value="{{ $sectionData['mission_title'] ?? 'Our Mission' }}" class="form-control mb-2">
            <label class="form-label fw-semibold small">Mission Description</label>
            <textarea name="data[mission_text]" rows="3" class="form-control">{{ $sectionData['mission_text'] ?? '' }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold small">Vision Heading</label>
            <input type="text" name="data[vision_title]" value="{{ $sectionData['vision_title'] ?? 'Our Vision' }}" class="form-control mb-2">
            <label class="form-label fw-semibold small">Vision Description</label>
            <textarea name="data[vision_text]" rows="3" class="form-control">{{ $sectionData['vision_text'] ?? '' }}</textarea>
        </div>
    </div>
</div>

<!-- Stats Specific Fields -->
<div class="section-group d-none" data-types="stats">
    <hr class="my-4">
    <h5 class="fw-bold mb-3">Statistics Counters (4 Columns)</h5>
    <div class="row g-3">
        @for ($i = 1; $i <= 4; $i++)
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Stat {{ $i }} Value</label>
                <input type="text" name="data[stat{{ $i }}_value]" value="{{ $sectionData["stat{$i}_value"] ?? '' }}" class="form-control" placeholder="e.g. 350+">
                <label class="form-label fw-semibold small mt-2">Stat {{ $i }} Label</label>
                <input type="text" name="data[stat{{ $i }}_label]" value="{{ $sectionData["stat{$i}_label"] ?? '' }}" class="form-control" placeholder="e.g. Luxury Properties">
            </div>
        @endfor
    </div>
</div>

<!-- Newsletter Specific Fields -->
<div class="section-group d-none" data-types="newsletter">
    <hr class="my-4">
    <h5 class="fw-bold mb-3">Newsletter Form Options</h5>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-semibold small">Email Input Placeholder</label>
            <input type="text" name="data[input_placeholder]" value="{{ $sectionData['input_placeholder'] ?? 'Enter Your Email' }}" class="form-control">
        </div>
    </div>
</div>

<!-- Featured Properties Specific Fields -->
@php
    $propIndices = [];
    foreach ($sectionData as $key => $val) {
        if (preg_match('/^prop(\d+)_/', (string) $key, $m)) {
            $propIndices[(int) $m[1]] = (int) $m[1];
        }
    }
    ksort($propIndices);
    $propIndices = array_values($propIndices);
    if (empty($propIndices)) {
        $propIndices = [1, 2, 3, 4];
    }
    $nextPropIndex = max($propIndices) + 1;
@endphp

<div class="section-group d-none" data-types="featured_properties">
    <hr class="my-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h5 class="fw-bold mb-0">Featured Property Cards</h5>
        <button type="button" id="addPropertyCardBtn" class="btn btn-sm btn-dark rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i>Add More
        </button>
    </div>

    <div class="row g-3" id="propertyCardsContainer">
        @foreach ($propIndices as $i)
            <div class="col-md-6 property-card-item" data-index="{{ $i }}">
                <div class="border rounded-3 p-3 bg-light h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-semibold small property-card-label">Property Card #{{ $loop->iteration }}</span>
                        <button type="button" class="btn btn-sm btn-danger py-0 px-2 remove-property-card-btn {{ $loop->first ? 'd-none' : '' }}" title="Remove">
                            <i class="bi bi-trash"></i> Remove
                        </button>
                    </div>
                    <div class="row g-2">
                        <div class="col-4">
                            <label class="form-label small text-muted mb-1">Badge</label>
                            <input type="text" name="data[prop{{ $i }}_badge]" value="{{ $sectionData["prop{$i}_badge"] ?? '' }}" class="form-control form-control-sm" placeholder="Rent">
                        </div>
                        <div class="col-4">
                            <label class="form-label small text-muted mb-1">Price</label>
                            <input type="text" name="data[prop{{ $i }}_price]" value="{{ $sectionData["prop{$i}_price"] ?? '' }}" class="form-control form-control-sm" placeholder="$1,600">
                        </div>
                        <div class="col-4">
                            <label class="form-label small text-muted mb-1">Price Period</label>
                            @php $selectedPeriod = $sectionData["prop{$i}_price_period"] ?? ''; @endphp
                            <select name="data[prop{{ $i }}_price_period]" class="form-select form-select-sm">
                                <option value="" {{ $selectedPeriod === '' ? 'selected' : '' }}>None / Total</option>
                                <option value="Per Night" {{ $selectedPeriod === 'Per Night' ? 'selected' : '' }}>Per Night</option>
                                <option value="Per Week" {{ $selectedPeriod === 'Per Week' ? 'selected' : '' }}>Per Week</option>
                                <option value="Per Month" {{ $selectedPeriod === 'Per Month' ? 'selected' : '' }}>Per Month</option>
                                <option value="Per Year" {{ $selectedPeriod === 'Per Year' ? 'selected' : '' }}>Per Year</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small text-muted mb-1">Address / Title</label>
                            <input type="text" name="data[prop{{ $i }}_address]" value="{{ $sectionData["prop{$i}_address"] ?? '' }}" class="form-control form-control-sm" placeholder="13 Salford Avenue, Balwyn, Vic 3103">
                        </div>
                        <div class="col-3">
                            <label class="form-label small text-muted mb-1">Beds</label>
                            <input type="text" name="data[prop{{ $i }}_beds]" value="{{ $sectionData["prop{$i}_beds"] ?? '' }}" class="form-control form-control-sm" placeholder="5">
                        </div>
                        <div class="col-3">
                            <label class="form-label small text-muted mb-1">Baths</label>
                            <input type="text" name="data[prop{{ $i }}_baths]" value="{{ $sectionData["prop{$i}_baths"] ?? '' }}" class="form-control form-control-sm" placeholder="3">
                        </div>
                        <div class="col-3">
                            <label class="form-label small text-muted mb-1">Study</label>
                            <input type="text" name="data[prop{{ $i }}_study]" value="{{ $sectionData["prop{$i}_study"] ?? '' }}" class="form-control form-control-sm" placeholder="1">
                        </div>
                        <div class="col-3">
                            <label class="form-label small text-muted mb-1">Parking</label>
                            <input type="text" name="data[prop{{ $i }}_parking]" value="{{ $sectionData["prop{$i}_parking"] ?? '' }}" class="form-control form-control-sm" placeholder="2">
                        </div>
                        <div class="col-4">
                            <label class="form-label small text-muted mb-1">Type</label>
                            <input type="text" name="data[prop{{ $i }}_type]" value="{{ $sectionData["prop{$i}_type"] ?? '' }}" class="form-control form-control-sm" placeholder="House">
                        </div>
                        <div class="col-8">
                            <label class="form-label small text-muted mb-1">Tags (comma-separated)</label>
                            <input type="text" name="data[prop{{ $i }}_tags]" value="{{ $sectionData["prop{$i}_tags"] ?? '' }}" class="form-control form-control-sm" placeholder="Village Access, Family Living, Quiet Setting">
                        </div>
                        <div class="col-6">
                            <label class="form-label small text-muted mb-1">More Details URL</label>
                            <input type="text" name="data[prop{{ $i }}_url]" value="{{ $sectionData["prop{$i}_url"] ?? '' }}" class="form-control form-control-sm" placeholder="#">
                        </div>
                        <div class="col-6">
                            <label class="form-label small text-muted mb-1">Image (max 20MB)</label>
                            <input type="file" name="prop{{ $i }}_img_file" accept="image/*" class="form-control form-control-sm">
                            @if (! empty($sectionData["prop{$i}_img"]))
                                <input type="hidden" name="data[prop{{ $i }}_img]" value="{{ $sectionData["prop{$i}_img"] }}">
                                <div class="mt-1 small text-muted">Current: <a href="{{ asset($sectionData["prop{$i}_img"]) }}" target="_blank">{{ basename($sectionData["prop{$i}_img"]) }}</a></div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <template id="propertyCardTemplate">
        <div class="col-md-6 property-card-item" data-index="__INDEX__">
            <div class="border rounded-3 p-3 bg-light h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fw-semibold small property-card-label">Property Card</span>
                    <button type="button" class="btn btn-sm btn-danger py-0 px-2 remove-property-card-btn" title="Remove">
                        <i class="bi bi-trash"></i> Remove
                    </button>
                </div>
                <div class="row g-2">
                    <div class="col-4">
                        <label class="form-label small text-muted mb-1">Badge</label>
                        <input type="text" name="data[prop__INDEX___badge]" class="form-control form-control-sm" placeholder="Rent">
                    </div>
                    <div class="col-4">
                        <label class="form-label small text-muted mb-1">Price</label>
                        <input type="text" name="data[prop__INDEX___price]" class="form-control form-control-sm" placeholder="$1,600">
                    </div>
                    <div class="col-4">
                        <label class="form-label small text-muted mb-1">Price Period</label>
                        <select name="data[prop__INDEX___price_period]" class="form-select form-select-sm">
                            <option value="">None / Total</option>
                            <option value="Per Night">Per Night</option>
                            <option value="Per Week">Per Week</option>
                            <option value="Per Month">Per Month</option>
                            <option value="Per Year">Per Year</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label small text-muted mb-1">Address / Title</label>
                        <input type="text" name="data[prop__INDEX___address]" class="form-control form-control-sm" placeholder="13 Salford Avenue, Balwyn, Vic 3103">
                    </div>
                    <div class="col-3">
                        <label class="form-label small text-muted mb-1">Beds</label>
                        <input type="text" name="data[prop__INDEX___beds]" class="form-control form-control-sm" placeholder="5">
                    </div>
                    <div class="col-3">
                        <label class="form-label small text-muted mb-1">Baths</label>
                        <input type="text" name="data[prop__INDEX___baths]" class="form-control form-control-sm" placeholder="3">
                    </div>
                    <div class="col-3">
                        <label class="form-label small text-muted mb-1">Study</label>
                        <input type="text" name="data[prop__INDEX___study]" class="form-control form-control-sm" placeholder="1">
                    </div>
                    <div class="col-3">
                        <label class="form-label small text-muted mb-1">Parking</label>
                        <input type="text" name="data[prop__INDEX___parking]" class="form-control form-control-sm" placeholder="2">
                    </div>
                    <div class="col-4">
                        <label class="form-label small text-muted mb-1">Type</label>
                        <input type="text" name="data[prop__INDEX___type]" class="form-control form-control-sm" placeholder="House">
                    </div>
                    <div class="col-8">
                        <label class="form-label small text-muted mb-1">Tags (comma-separated)</label>
                        <input type="text" name="data[prop__INDEX___tags]" class="form-control form-control-sm" placeholder="Village Access, Family Living, Quiet Setting">
                    </div>
                    <div class="col-6">
                        <label class="form-label small text-muted mb-1">More Details URL</label>
                        <input type="text" name="data[prop__INDEX___url]" class="form-control form-control-sm" placeholder="#">
                    </div>
                    <div class="col-6">
                        <label class="form-label small text-muted mb-1">Image (max 20MB)</label>
                        <input type="file" name="prop__INDEX___img_file" accept="image/*" class="form-control form-control-sm">
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>

<!-- Explore Locations Specific Fields -->
@php
    $locIndices = [];
    foreach ($sectionData as $key => $val) {
        if (preg_match('/^loc(\d+)_/', (string) $key, $m)) {
            $locIndices[(int) $m[1]] = (int) $m[1];
        }
    }
    ksort($locIndices);
    $locIndices = array_values($locIndices);
    if (empty($locIndices)) {
        $locIndices = [1, 2, 3, 4];
    }
    $nextLocIndex = max($locIndices) + 1;
@endphp

<div class="section-group d-none" data-types="explore_locations">
    <hr class="my-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h5 class="fw-bold mb-0">Location Cards</h5>
        <button type="button" id="addLocationCardBtn" class="btn btn-sm btn-dark rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i>Add More
        </button>
    </div>

    <div class="row g-3" id="locationCardsContainer">
        @foreach ($locIndices as $i)
            <div class="col-md-6 location-card-item" data-index="{{ $i }}">
                <div class="border rounded-3 p-3 bg-light h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-semibold small location-card-label">Location Card #{{ $loop->iteration }}</span>
                        <button type="button" class="btn btn-sm btn-danger py-0 px-2 remove-location-card-btn {{ $loop->first ? 'd-none' : '' }}" title="Remove">
                            <i class="bi bi-trash"></i> Remove
                        </button>
                    </div>
                    <div class="row g-2">
                        <div class="col-5">
                            <label class="form-label small text-muted mb-1">Label</label>
                            <input type="text" name="data[loc{{ $i }}_label]" value="{{ $sectionData["loc{$i}_label"] ?? '' }}" class="form-control form-control-sm" placeholder="/ Location">
                        </div>
                        <div class="col-7">
                            <label class="form-label small text-muted mb-1">Location Title</label>
                            <input type="text" name="data[loc{{ $i }}_title]" value="{{ $sectionData["loc{$i}_title"] ?? '' }}" class="form-control form-control-sm" placeholder="Melbourne, Australia">
                        </div>
                        <div class="col-6">
                            <label class="form-label small text-muted mb-1">Link URL</label>
                            <input type="text" name="data[loc{{ $i }}_url]" value="{{ $sectionData["loc{$i}_url"] ?? '' }}" class="form-control form-control-sm" placeholder="#">
                        </div>
                        <div class="col-6">
                            <label class="form-label small text-muted mb-1">Image (max 20MB)</label>
                            <input type="file" name="loc{{ $i }}_img_file" accept="image/*" class="form-control form-control-sm">
                            @if (! empty($sectionData["loc{$i}_img"]))
                                <input type="hidden" name="data[loc{{ $i }}_img]" value="{{ $sectionData["loc{$i}_img"] }}">
                                <div class="mt-1 small text-muted">Current: <a href="{{ asset($sectionData["loc{$i}_img"]) }}" target="_blank">{{ basename($sectionData["loc{$i}_img"]) }}</a></div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <template id="locationCardTemplate">
        <div class="col-md-6 location-card-item" data-index="__INDEX__">
            <div class="border rounded-3 p-3 bg-light h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fw-semibold small location-card-label">Location Card</span>
                    <button type="button" class="btn btn-sm btn-danger py-0 px-2 remove-location-card-btn" title="Remove">
                        <i class="bi bi-trash"></i> Remove
                    </button>
                </div>
                <div class="row g-2">
                    <div class="col-5">
                        <label class="form-label small text-muted mb-1">Label</label>
                        <input type="text" name="data[loc__INDEX___label]" class="form-control form-control-sm" placeholder="/ Location">
                    </div>
                    <div class="col-7">
                        <label class="form-label small text-muted mb-1">Location Title</label>
                        <input type="text" name="data[loc__INDEX___title]" class="form-control form-control-sm" placeholder="Melbourne, Australia">
                    </div>
                    <div class="col-6">
                        <label class="form-label small text-muted mb-1">Link URL</label>
                        <input type="text" name="data[loc__INDEX___url]" class="form-control form-control-sm" placeholder="#">
                    </div>
                    <div class="col-6">
                        <label class="form-label small text-muted mb-1">Image (max 20MB)</label>
                        <input type="file" name="loc__INDEX___img_file" accept="image/*" class="form-control form-control-sm">
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>

<!-- Testimonials Specific Fields -->
@php
    $testiIndices = [];
    foreach ($sectionData as $key => $val) {
        if (preg_match('/^testi(\d+)_/', (string) $key, $m)) {
            $testiIndices[(int) $m[1]] = (int) $m[1];
        }
    }
    ksort($testiIndices);
    $testiIndices = array_values($testiIndices);
    if (empty($testiIndices)) {
        $testiIndices = [1, 2, 3, 4];
    }
    $nextTestiIndex = max($testiIndices) + 1;
@endphp

<div class="section-group d-none" data-types="testimonials">
    <hr class="my-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h5 class="fw-bold mb-0">Client Testimonials</h5>
        <button type="button" id="addTestimonialCardBtn" class="btn btn-sm btn-dark rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i>Add More
        </button>
    </div>

    <div class="row g-3" id="testimonialCardsContainer">
        @foreach ($testiIndices as $i)
            <div class="col-md-6 testimonial-card-item" data-index="{{ $i }}">
                <div class="border rounded-3 p-3 bg-light h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-semibold small testimonial-card-label">Testimonial #{{ $loop->iteration }}</span>
                        <button type="button" class="btn btn-sm btn-danger py-0 px-2 remove-testimonial-card-btn {{ $loop->first ? 'd-none' : '' }}" title="Remove">
                            <i class="bi bi-trash"></i> Remove
                        </button>
                    </div>
                    <div class="row g-2">
                        <div class="col-12">
                            <label class="form-label small text-muted mb-1">Quote</label>
                            <textarea name="data[testi{{ $i }}_quote]" rows="3" class="form-control form-control-sm" placeholder="Client testimonial quote...">{{ $sectionData["testi{$i}_quote"] ?? '' }}</textarea>
                        </div>
                        <div class="col-6">
                            <label class="form-label small text-muted mb-1">Client Name</label>
                            <input type="text" name="data[testi{{ $i }}_name]" value="{{ $sectionData["testi{$i}_name"] ?? '' }}" class="form-control form-control-sm" placeholder="Emma Rodriguez">
                        </div>
                        <div class="col-6">
                            <label class="form-label small text-muted mb-1">Role / Company</label>
                            <input type="text" name="data[testi{{ $i }}_role]" value="{{ $sectionData["testi{$i}_role"] ?? '' }}" class="form-control form-control-sm" placeholder="CEO Mango Studio">
                        </div>
                        <div class="col-12">
                            <label class="form-label small text-muted mb-1">Avatar Image (optional, max 20MB)</label>
                            <input type="file" name="testi{{ $i }}_img_file" accept="image/*" class="form-control form-control-sm">
                            @if (! empty($sectionData["testi{$i}_img"]))
                                <input type="hidden" name="data[testi{{ $i }}_img]" value="{{ $sectionData["testi{$i}_img"] }}">
                                <div class="mt-1 small text-muted">Current: <a href="{{ asset($sectionData["testi{$i}_img"]) }}" target="_blank">{{ basename($sectionData["testi{$i}_img"]) }}</a></div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <template id="testimonialCardTemplate">
        <div class="col-md-6 testimonial-card-item" data-index="__INDEX__">
            <div class="border rounded-3 p-3 bg-light h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fw-semibold small testimonial-card-label">Testimonial</span>
                    <button type="button" class="btn btn-sm btn-danger py-0 px-2 remove-testimonial-card-btn" title="Remove">
                        <i class="bi bi-trash"></i> Remove
                    </button>
                </div>
                <div class="row g-2">
                    <div class="col-12">
                        <label class="form-label small text-muted mb-1">Quote</label>
                        <textarea name="data[testi__INDEX___quote]" rows="3" class="form-control form-control-sm" placeholder="Client testimonial quote..."></textarea>
                    </div>
                    <div class="col-6">
                        <label class="form-label small text-muted mb-1">Client Name</label>
                        <input type="text" name="data[testi__INDEX___name]" class="form-control form-control-sm" placeholder="Emma Rodriguez">
                    </div>
                    <div class="col-6">
                        <label class="form-label small text-muted mb-1">Role / Company</label>
                        <input type="text" name="data[testi__INDEX___role]" class="form-control form-control-sm" placeholder="CEO Mango Studio">
                    </div>
                    <div class="col-12">
                        <label class="form-label small text-muted mb-1">Avatar Image (optional, max 20MB)</label>
                        <input type="file" name="testi__INDEX___img_file" accept="image/*" class="form-control form-control-sm">
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>

<!-- Blogs Specific Fields -->
@php
    $blogIndices = [];
    foreach ($sectionData as $key => $val) {
        if (preg_match('/^blog(\d+)_/', (string) $key, $m)) {
            $blogIndices[(int) $m[1]] = (int) $m[1];
        }
    }
    ksort($blogIndices);
    $blogIndices = array_values($blogIndices);
    if (empty($blogIndices)) {
        $blogIndices = [1, 2, 3];
    }
    $nextBlogIndex = max($blogIndices) + 1;
@endphp

<div class="section-group d-none" data-types="blogs">
    <hr class="my-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h5 class="fw-bold mb-0">Blog &amp; Article Cards</h5>
        <button type="button" id="addBlogCardBtn" class="btn btn-sm btn-dark rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i>Add More
        </button>
    </div>

    <div class="row g-3" id="blogCardsContainer">
        @foreach ($blogIndices as $i)
            <div class="col-md-6 blog-card-item" data-index="{{ $i }}">
                <div class="border rounded-3 p-3 bg-light h-100">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="fw-semibold small blog-card-label">Blog Card #{{ $loop->iteration }}</span>
                        <button type="button" class="btn btn-sm btn-danger py-0 px-2 remove-blog-card-btn {{ $loop->first ? 'd-none' : '' }}" title="Remove">
                            <i class="bi bi-trash"></i> Remove
                        </button>
                    </div>
                    <div class="row g-2">
                        <div class="col-5">
                            <label class="form-label small text-muted mb-1">Badge / Category</label>
                            <input type="text" name="data[blog{{ $i }}_badge]" value="{{ $sectionData["blog{$i}_badge"] ?? '' }}" class="form-control form-control-sm" placeholder="Property">
                        </div>
                        <div class="col-7">
                            <label class="form-label small text-muted mb-1">Published Date</label>
                            @php
                                $rawBlogDate = $sectionData["blog{$i}_date"] ?? '';
                                $formattedBlogDate = '';
                                if ($rawBlogDate !== '') {
                                    try {
                                        $formattedBlogDate = \Carbon\Carbon::parse($rawBlogDate)->format('Y-m-d');
                                    } catch (\Throwable $e) {
                                        $formattedBlogDate = '';
                                    }
                                }
                            @endphp
                            <input type="date" name="data[blog{{ $i }}_date]" value="{{ $formattedBlogDate }}" class="form-control form-control-sm">
                        </div>
                        <div class="col-12">
                            <label class="form-label small text-muted mb-1">Article Title</label>
                            <input type="text" name="data[blog{{ $i }}_title]" value="{{ $sectionData["blog{$i}_title"] ?? '' }}" class="form-control form-control-sm" placeholder="Green Living Spaces, Eco-Friendly Innovations in Real Estate">
                        </div>
                        <div class="col-6">
                            <label class="form-label small text-muted mb-1">Article URL</label>
                            <input type="text" name="data[blog{{ $i }}_url]" value="{{ $sectionData["blog{$i}_url"] ?? '' }}" class="form-control form-control-sm" placeholder="#">
                        </div>
                        <div class="col-6">
                            <label class="form-label small text-muted mb-1">Image (max 20MB)</label>
                            <input type="file" name="blog{{ $i }}_img_file" accept="image/*" class="form-control form-control-sm">
                            @if (! empty($sectionData["blog{$i}_img"]))
                                <input type="hidden" name="data[blog{{ $i }}_img]" value="{{ $sectionData["blog{$i}_img"] }}">
                                <div class="mt-1 small text-muted">Current: <a href="{{ asset($sectionData["blog{$i}_img"]) }}" target="_blank">{{ basename($sectionData["blog{$i}_img"]) }}</a></div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <template id="blogCardTemplate">
        <div class="col-md-6 blog-card-item" data-index="__INDEX__">
            <div class="border rounded-3 p-3 bg-light h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="fw-semibold small blog-card-label">Blog Card</span>
                    <button type="button" class="btn btn-sm btn-danger py-0 px-2 remove-blog-card-btn" title="Remove">
                        <i class="bi bi-trash"></i> Remove
                    </button>
                </div>
                <div class="row g-2">
                    <div class="col-5">
                        <label class="form-label small text-muted mb-1">Badge / Category</label>
                        <input type="text" name="data[blog__INDEX___badge]" class="form-control form-control-sm" placeholder="Property">
                    </div>
                    <div class="col-7">
                        <label class="form-label small text-muted mb-1">Published Date</label>
                        <input type="date" name="data[blog__INDEX___date]" class="form-control form-control-sm">
                    </div>
                    <div class="col-12">
                        <label class="form-label small text-muted mb-1">Article Title</label>
                        <input type="text" name="data[blog__INDEX___title]" class="form-control form-control-sm" placeholder="Green Living Spaces, Eco-Friendly Innovations in Real Estate">
                    </div>
                    <div class="col-6">
                        <label class="form-label small text-muted mb-1">Article URL</label>
                        <input type="text" name="data[blog__INDEX___url]" class="form-control form-control-sm" placeholder="#">
                    </div>
                    <div class="col-6">
                        <label class="form-label small text-muted mb-1">Image (max 20MB)</label>
                        <input type="file" name="blog__INDEX___img_file" accept="image/*" class="form-control form-control-sm">
                    </div>
                </div>
            </div>
        </div>
    </template>
</div>

@push('scripts')
    <script>
        $(function () {
            const $typeSelect = $('#section_type');
            const $sortOrder = $('#sort_order');
            const $groups = $('.section-group');
            const sectionOrderMap = @json($orderMap);
            let sortOrderManuallyEdited = {{ $isEdit || old('sort_order') !== null ? 'true' : 'false' }};

            $sortOrder.on('input change', function () {
                sortOrderManuallyEdited = true;
            });

            function toggleSectionGroups() {
                const currentType = $typeSelect.val();
                const isHero = currentType === 'hero';
                const supportsGoldBrackets = currentType === 'hero' || currentType === 'mission_vision';

                $('#heroTitleHint').toggleClass('d-none', !supportsGoldBrackets);
                $('#title').attr('placeholder', isHero ? 'e.g. Find Your Piece Of [Paradise] In Every Property' : '');
                $('#subtitleLabel').text(currentType === 'property_search' ? 'Search Placeholder Text' : 'Subtitle');

                if (!sortOrderManuallyEdited && sectionOrderMap[currentType] !== undefined) {
                    $sortOrder.val(sectionOrderMap[currentType]);
                }

                $groups.each(function () {
                    const $group = $(this);
                    const allowed = ($group.attr('data-types') || '').split(',').map(s => s.trim());
                    const isMatch = allowed.includes(currentType);

                    $group.toggleClass('d-none', !isMatch);
                    $group.find('input, select, textarea').prop('disabled', !isMatch);
                });
            }

            $typeSelect.on('change', toggleSectionGroups);
            toggleSectionGroups();

            $typeSelect.closest('form').on('submit', function () {
                toggleSectionGroups();
            });

            let nextPropIndex = {{ $nextPropIndex }};

            function renumberPropertyCards() {
                $('#propertyCardsContainer .property-card-item').each(function (idx) {
                    $(this).find('.property-card-label').text('Property Card #' + (idx + 1));
                    $(this).find('.remove-property-card-btn').toggleClass('d-none', idx === 0);
                });
            }

            $('#addPropertyCardBtn').off('click').on('click', function () {
                const template = document.getElementById('propertyCardTemplate');
                if (!template) return;
                const html = template.innerHTML.replace(/__INDEX__/g, nextPropIndex++);
                $('#propertyCardsContainer').append(html);
                renumberPropertyCards();
            });

            $(document).on('click', '.remove-property-card-btn', function () {
                const $cards = $('#propertyCardsContainer .property-card-item');
                const $card = $(this).closest('.property-card-item');
                if ($cards.length <= 1 || $card.index() === 0) return;
                $card.remove();
                renumberPropertyCards();
            });

            let nextLocIndex = {{ $nextLocIndex }};

            function renumberLocationCards() {
                $('#locationCardsContainer .location-card-item').each(function (idx) {
                    $(this).find('.location-card-label').text('Location Card #' + (idx + 1));
                    $(this).find('.remove-location-card-btn').toggleClass('d-none', idx === 0);
                });
            }

            $('#addLocationCardBtn').off('click').on('click', function () {
                const template = document.getElementById('locationCardTemplate');
                if (!template) return;
                const html = template.innerHTML.replace(/__INDEX__/g, nextLocIndex++);
                $('#locationCardsContainer').append(html);
                renumberLocationCards();
            });

            $(document).on('click', '.remove-location-card-btn', function () {
                const $cards = $('#locationCardsContainer .location-card-item');
                const $card = $(this).closest('.location-card-item');
                if ($cards.length <= 1 || $card.index() === 0) return;
                $card.remove();
                renumberLocationCards();
            });

            let nextTestiIndex = {{ $nextTestiIndex }};

            function renumberTestimonialCards() {
                $('#testimonialCardsContainer .testimonial-card-item').each(function (idx) {
                    $(this).find('.testimonial-card-label').text('Testimonial #' + (idx + 1));
                    $(this).find('.remove-testimonial-card-btn').toggleClass('d-none', idx === 0);
                });
            }

            $('#addTestimonialCardBtn').off('click').on('click', function () {
                const template = document.getElementById('testimonialCardTemplate');
                if (!template) return;
                const html = template.innerHTML.replace(/__INDEX__/g, nextTestiIndex++);
                $('#testimonialCardsContainer').append(html);
                renumberTestimonialCards();
            });

            $(document).on('click', '.remove-testimonial-card-btn', function () {
                const $cards = $('#testimonialCardsContainer .testimonial-card-item');
                const $card = $(this).closest('.testimonial-card-item');
                if ($cards.length <= 1 || $card.index() === 0) return;
                $card.remove();
                renumberTestimonialCards();
            });

            let nextBlogIndex = {{ $nextBlogIndex }};

            function renumberBlogCards() {
                $('#blogCardsContainer .blog-card-item').each(function (idx) {
                    $(this).find('.blog-card-label').text('Blog Card #' + (idx + 1));
                    $(this).find('.remove-blog-card-btn').toggleClass('d-none', idx === 0);
                });
            }

            $('#addBlogCardBtn').off('click').on('click', function () {
                const template = document.getElementById('blogCardTemplate');
                if (!template) return;
                const html = template.innerHTML.replace(/__INDEX__/g, nextBlogIndex++);
                $('#blogCardsContainer').append(html);
                renumberBlogCards();
            });

            $(document).on('click', '.remove-blog-card-btn', function () {
                const $cards = $('#blogCardsContainer .blog-card-item');
                const $card = $(this).closest('.blog-card-item');
                if ($cards.length <= 1 || $card.index() === 0) return;
                $card.remove();
                renumberBlogCards();
            });
        });
    </script>
@endpush
