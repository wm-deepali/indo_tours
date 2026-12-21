<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SeoLinkSection extends Model
{
    protected $fillable = ['title', 'page_type', 'page_id', 'status'];

    /**
     * page_type => [model class, label, name column].
     * ADJUST class names / name columns to match your project (e.g. Blog may use "title").
     */
    public const TYPES = [
        'package'     => [\App\Models\TourPackage::class, 'Tour Package', 'name'],
        'category'    => [\App\Models\Category::class,    'Tour Category', 'name'],
        'subcategory' => [\App\Models\SubCategory::class, 'Tour Subcategory', 'name'],
        'destination' => [\App\Models\Destination::class, 'Destination', 'name'],
        'attraction'  => [\App\Models\Attraction::class,  'Attraction', 'name'],
        'activity'    => [\App\Models\Activity::class,    'Activity', 'name'],
        'blog'        => [\App\Models\Blog::class,        'Blog', 'title'],
        'hotel'       => [\App\Models\Hotel::class,       'Hotel', 'name'],
    ];

    public function tabs(): HasMany
    {
        return $this->hasMany(SeoLinkTab::class)->orderBy('sort_order');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->page_type][1] ?? $this->page_type;
    }

    public function pageName(): string
    {
        $cfg = self::TYPES[$this->page_type] ?? null;
        if (!$cfg || !class_exists($cfg[0])) return '#' . $this->page_id;
        $row = $cfg[0]::find($this->page_id);
        return $row ? $row->{$cfg[2]} : '(deleted page)';
    }

    /** Active section for a page, with empty tabs removed. Null when nothing to show. */
    public static function forPage(string $type, $id): ?self
    {
        $section = static::with(['tabs.links'])
            ->where('page_type', $type)->where('page_id', $id)->where('status', 1)
            ->first();

        if (!$section) return null;

        $section->setRelation('tabs', $section->tabs->filter(fn($t) => $t->links->isNotEmpty())->values());

        return $section->tabs->isEmpty() ? null : $section;
    }
}