<?php

namespace App\Models;

use App\Models\Concerns\TouchesSite;
use App\Support\SiteMedia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiteEventPhoto extends Model
{
    use TouchesSite;

    protected $fillable = ['site_event_id', 'image', 'caption', 'sort_order'];

    public static function siteTags(): array
    {
        return ['events'];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(SiteEvent::class, 'site_event_id');
    }

    /** @return array<string, mixed> */
    public function toApi(): array
    {
        return ['id' => $this->id, 'url' => SiteMedia::url($this->image), 'caption' => $this->caption];
    }
}
