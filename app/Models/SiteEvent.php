<?php

namespace App\Models;

use App\Models\Concerns\TouchesSite;
use App\Support\SiteMedia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

/** A previous event shown on the website, with its photos and reviews. */
class SiteEvent extends Model
{
    use TouchesSite;

    protected $fillable = ['title', 'slug', 'type', 'event_date', 'location', 'summary', 'description', 'cover', 'sort_order', 'is_active'];

    protected $casts = ['event_date' => 'date', 'is_active' => 'boolean', 'sort_order' => 'integer'];

    public static function siteTags(): array
    {
        return ['events'];
    }

    protected static function booted(): void
    {
        // The address of the event page (/events/<slug>) is made from the title once, then stays stable.
        static::creating(function (SiteEvent $event) {
            if (! $event->slug) {
                $event->slug = static::uniqueSlug($event->title);
            }
        });
    }

    public static function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'event';
        $slug = $base;
        $i = 2;

        while (static::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    public function photos(): HasMany
    {
        return $this->hasMany(SiteEventPhoto::class)->orderBy('sort_order')->orderBy('id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(SiteReview::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('event_date')->orderByDesc('id');
    }

    /** @return array<string, mixed> */
    public function toApi(bool $detail = false): array
    {
        $data = [
            'id' => $this->id,
            'slug' => $this->slug,
            'title' => $this->title,
            'type' => $this->type,
            'date' => $this->event_date?->toDateString(),
            'location' => $this->location,
            'summary' => $this->summary,
            'cover' => SiteMedia::url($this->cover),
            'photos_count' => (int) ($this->attributes['photos_count'] ?? $this->photos->count()),
        ];

        if ($detail) {
            $data['description'] = (string) $this->description;
            $data['photos'] = $this->photos->map->toApi()->values()->all();
            $data['reviews'] = $this->reviews()->active()->ordered()->get()
                ->map(fn (SiteReview $review) => $review->toApi(false))->values()->all();
        }

        return $data;
    }
}
