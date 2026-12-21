<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Models\Activity;
use App\Models\Attraction;
use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\Request;

trait SavesCategoryLanding
{
    private function landingRules(): array
    {
        return [
            'banner_image_one' => 'nullable|image|max:2048',
            'banner_image_two' => 'nullable|image|max:2048',
            'hero_old_price' => 'nullable|string|max:50',
            'hero_price' => 'nullable|string|max:50',
            'why_choose_heading' => 'nullable|string|max:255',
            'why_choose_description' => 'nullable|string',
            'why_choose_items_title.*' => 'nullable|string|max:150',
            'why_choose_items_description.*' => 'nullable|string|max:500',
            'why_choose_items_icon.*' => 'nullable|image|max:1024',
            'activity_ids' => 'nullable|array',
            'activity_ids.*' => 'integer|exists:activities,id',
            'attraction_ids' => 'nullable|array',
            'attraction_ids.*' => 'integer|exists:attractions,id',
            'blog_ids' => 'nullable|array',
            'blog_ids.*' => 'integer|exists:blogs,id',
        ];
    }

    private function saveLandingSections(Category $category, Request $request): void
    {
        // Without the marker, a missing field must not wipe saved data
        if (!$request->has('landing_sections')) {
            return;
        }

        $oldIcons = array_filter(array_column($category->why_choose_items ?? [], 'icon'));
        $items = [];

        foreach ($request->input('why_choose_items_title', []) as $i => $title) {
            $description = $request->input("why_choose_items_description.$i");
            $existing = $request->input("why_choose_items_existing_icon.$i");
            $icon = in_array($existing, $oldIcons, true) ? $existing : null;

            if ($request->hasFile("why_choose_items_icon.$i")) {
                $icon = $this->storeFile($request->file("why_choose_items_icon.$i"), 'categories/why-choose');
            }

            if ($title || $description || $icon) {
                $items[] = compact('title', 'description', 'icon');
            }
        }

        foreach (array_diff($oldIcons, array_column($items, 'icon')) as $path) {
            $this->queueDelete($path);
        }

        $category->update(['why_choose_items' => $items]);

        foreach (['activities' => 'activity_ids', 'attractions' => 'attraction_ids', 'blogs' => 'blog_ids'] as $relation => $field) {
            $sync = [];
            foreach (array_values($request->input($field, [])) as $order => $id) {
                $sync[$id] = ['sort_order' => $order];
            }
            $category->{$relation}()->sync($sync);
        }
    }

    // Published entries, plus anything already selected so a save never drops it silently
    private function landingOptions(?Category $category = null): array
    {
        $build = function (string $model, string $label, string $relation) use ($category) {
            $selected = $category ? $category->{$relation}->pluck('id')->all() : [];
            $selected = array_map('intval', old(rtrim($relation === 'activities' ? 'activity' : $relation, 's') . '_ids', $selected));

            $options = $model::where('status', 'published')
                ->orWhereIn('id', $selected)
                ->orderBy($label)
                ->get(['id', $label])
                ->sortBy(fn($row) => ($pos = array_search($row->id, $selected)) === false ? PHP_INT_MAX : $pos)
                ->values();

            return ['options' => $options, 'selected' => $selected, 'label' => $label];
        };

        return [
            'activity_ids' => ['title' => 'Activities'] + $build(Activity::class, 'name', 'activities'),
            'attraction_ids' => ['title' => 'Attractions'] + $build(Attraction::class, 'name', 'attractions'),
            'blog_ids' => ['title' => 'Related Blogs'] + $build(Blog::class, 'title', 'blogs'),
        ];
    }
}
