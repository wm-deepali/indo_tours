@php
    $category = $category ?? null;
    $whyItems = $category?->why_choose_items ?? [];
@endphp
<input type="hidden" name="landing_sections" value="1">

{{-- HERO --}}
<div class="cat-tab-panel" data-panel="hero">
    <div class="form-row">
        @foreach(['banner_image_one' => 'Banner Image 1', 'banner_image_two' => 'Banner Image 2'] as $field => $label)
            <div class="form-field">
                <label>{{ $label }}</label>
                @if($category?->{$field})
                    <img src="{{ asset('storage/' . $category->{$field}) }}" class="current-img-preview" alt="">
                @endif
                <input type="file" name="{{ $field }}" class="form-control-styled" accept="image/*">
            </div>
        @endforeach
    </div>
    <div class="form-row">
        <div class="form-field">
            <label>Old Price</label>
            <input type="text" name="hero_old_price" class="form-control-styled"
                value="{{ old('hero_old_price', $category?->hero_old_price) }}" placeholder="INR 1,87,638">
        </div>
        <div class="form-field">
            <label>Starting Price</label>
            <input type="text" name="hero_price" class="form-control-styled"
                value="{{ old('hero_price', $category?->hero_price) }}" placeholder="INR 93,819">
        </div>
    </div>
</div>

{{-- WHY CHOOSE US --}}
<div class="cat-tab-panel" data-panel="whychoose">
    <div class="form-field">
        <label>Heading</label>
        <input type="text" name="why_choose_heading" class="form-control-styled"
            value="{{ old('why_choose_heading', $category?->why_choose_heading) }}">
    </div>
    <div class="form-field">
        <label>Description</label>
        <textarea name="why_choose_description" rows="3" class="form-control-styled">{{ old('why_choose_description', $category?->why_choose_description) }}</textarea>
    </div>
    <div id="why-rows">
        @foreach($whyItems as $i => $item)
            <div class="gallery-row why-row">
                @if(!empty($item['icon']))
                    <img src="{{ asset('storage/' . $item['icon']) }}" class="current-img-preview" alt="">
                @endif
                <input type="hidden" name="why_choose_items_existing_icon[{{ $i }}]" value="{{ $item['icon'] ?? '' }}">
                <div class="form-field"><label>Icon</label>
                    <input type="file" name="why_choose_items_icon[{{ $i }}]" class="form-control-styled" accept="image/*"></div>
                <div class="form-field"><label>Title</label>
                    <input type="text" name="why_choose_items_title[{{ $i }}]" class="form-control-styled" value="{{ $item['title'] ?? '' }}"></div>
                <div class="form-field"><label>Description</label>
                    <textarea name="why_choose_items_description[{{ $i }}]" rows="2" class="form-control-styled">{{ $item['description'] ?? '' }}</textarea></div>
                <button type="button" class="btn-secondary-dash remove-why">Remove</button>
            </div>
        @endforeach
    </div>
    <button type="button" class="btn-secondary-dash" id="add-why">Add Item</button>
</div>

<template id="why-template">
    <div class="gallery-row why-row">
        <div class="form-field"><label>Icon</label>
            <input type="file" name="why_choose_items_icon[__i__]" class="form-control-styled" accept="image/*"></div>
        <div class="form-field"><label>Title</label>
            <input type="text" name="why_choose_items_title[__i__]" class="form-control-styled"></div>
        <div class="form-field"><label>Description</label>
            <textarea name="why_choose_items_description[__i__]" rows="2" class="form-control-styled"></textarea></div>
        <button type="button" class="btn-secondary-dash remove-why">Remove</button>
    </div>
</template>

{{-- ACTIVITIES / ATTRACTIONS / BLOGS --}}
<div class="cat-tab-panel" data-panel="related">
    @foreach($landingOptions as $field => $group)
        <div class="form-field pick-group">
            <label>{{ $group['title'] }}</label>
            <input type="search" class="form-control-styled pick-search" placeholder="Search {{ strtolower($group['title']) }}">
            <div class="gallery-row pick-list" style="max-height:220px;overflow:auto;margin-top:8px;">
                @forelse($group['options'] as $option)
                    <label class="checkbox-row">
                        <input type="checkbox" name="{{ $field }}[]" value="{{ $option->id }}"
                            @checked(in_array($option->id, $group['selected']))>
                        {{ $option->{$group['label']} }}
                    </label>
                @empty
                    <div class="hint">No published entries yet.</div>
                @endforelse
            </div>
            <div class="hint">Shown on the page in the order you tick them.</div>
        </div>
    @endforeach
</div>

<script>
    (function () {
        let whyIndex = {{ count($whyItems) ? max(array_keys($whyItems)) + 1 : 0 }};
        const rows = document.getElementById('why-rows');

        document.getElementById('add-why').addEventListener('click', () => {
            const html = document.getElementById('why-template').innerHTML.replaceAll('__i__', whyIndex++);
            rows.insertAdjacentHTML('beforeend', html);
        });
        rows.addEventListener('click', e => {
            if (e.target.classList.contains('remove-why')) e.target.closest('.why-row').remove();
        });

        document.querySelectorAll('.pick-group').forEach(group => {
            const list = group.querySelector('.pick-list');

            group.querySelector('.pick-search').addEventListener('input', e => {
                const term = e.target.value.toLowerCase();
                list.querySelectorAll('.checkbox-row').forEach(row => {
                    row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
                });
            });

            // Move a newly ticked item after the other ticked ones, so it is submitted in that order
            list.addEventListener('change', e => {
                const row = e.target.closest('.checkbox-row');
                const next = [...list.querySelectorAll('.checkbox-row')]
                    .find(r => r !== row && !r.querySelector('input').checked);
                list.insertBefore(row, next || null);
            });
        });
    })();
</script>
