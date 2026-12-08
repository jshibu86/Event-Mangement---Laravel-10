<?php

namespace App\Models;

use App\Models\Concerns\TouchesSite;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A client review shown on the website. Can be linked to one previous event. */
class SiteReview extends Model
{
    use TouchesSite;

    protected $fillable = ['name', 'role', 'rating', 'comment', 'site_event_id', 'is_featured', 'sort_order', 'is_active'];

    protected $casts = [
        'rating' => 'integer',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public static function siteTags(): array
    {
        // The event pages also show their reviews.
        return ['reviews', 'events'];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(SiteEvent::class, 'site_event_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** Featured first, then the order set in the admin, then newest. */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('is_featured')->orderBy('sort_order')->orderByDesc('id');
    }

    /** @return array<string, mixed> */
    public function toApi(bool $withEvent = true): array
    {
        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'role' => $this->role,
            'rating' => $this->rating,
            'comment' => $this->comment,
            'featured' => $this->is_featured,
        ];

        if ($withEvent) {
            $data['event'] = $this->event ? ['title' => $this->event->title, 'slug' => $this->event->slug] : null;
        }

        return $data;
    }
}
