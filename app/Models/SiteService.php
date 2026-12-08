<?php

namespace App\Models;

use App\Models\Concerns\TouchesSite;
use App\Support\SiteMedia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/** A service shown on the website (wedding planning, decor...). It has no price on purpose. */
class SiteService extends Model
{
    use TouchesSite;

    protected $fillable = ['title', 'summary', 'description', 'icon', 'image', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer'];

    public static function siteTags(): array
    {
        return ['services'];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /** @return array<string, mixed> */
    public function toApi(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'summary' => $this->summary,
            'description' => (string) $this->description,
            'icon' => $this->icon,
            'image' => SiteMedia::url($this->image),
        ];
    }
}
