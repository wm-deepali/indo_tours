<?php

namespace App\Models\Concerns;

use App\Models\Activity;
use App\Models\Attraction;
use App\Models\Blog;

trait HasCategoryLanding
{
    public function initializeHasCategoryLanding(): void
    {
        $this->mergeFillable(['banner_image_one', 'banner_image_two', 'hero_old_price', 'hero_price',
            'why_choose_heading', 'why_choose_description', 'why_choose_items']);
        $this->mergeCasts(['why_choose_items' => 'array']);
    }

    public function activities()
    {
        return $this->belongsToMany(Activity::class, 'category_activity')
            ->withPivot('sort_order')->orderByPivot('sort_order');
    }

    public function attractions()
    {
        return $this->belongsToMany(Attraction::class, 'category_attraction')
            ->withPivot('sort_order')->orderByPivot('sort_order');
    }

    public function blogs()
    {
        return $this->belongsToMany(Blog::class, 'category_blog')
            ->withPivot('sort_order')->orderByPivot('sort_order');
    }
}
