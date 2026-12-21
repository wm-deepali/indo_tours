<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeoLink extends Model
{
    protected $fillable = ['seo_link_tab_id', 'label', 'url', 'sort_order'];

    public function tab(): BelongsTo
    {
        return $this->belongsTo(SeoLinkTab::class, 'seo_link_tab_id');
    }

    /** Absolute URLs pointing to another host open in a new tab with safe rel values. */
    public function isExternal(): bool
    {
        if (!preg_match('#^https?://#i', $this->url)) return false;
        return parse_url($this->url, PHP_URL_HOST) !== parse_url(config('app.url'), PHP_URL_HOST);
    }
}