<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SeoLinkTab extends Model
{
    protected $fillable = ['seo_link_section_id', 'label', 'sort_order'];

    public function section(): BelongsTo
    {
        return $this->belongsTo(SeoLinkSection::class, 'seo_link_section_id');
    }

    public function links(): HasMany
    {
        return $this->hasMany(SeoLink::class)->orderBy('sort_order');
    }
}