<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A message sent from the website's Contact us form. */
class SiteContactMessage extends Model
{
    public const STATUSES = [
        'new' => 'New',
        'open' => 'Read',
        'replied' => 'Replied',
        'closed' => 'Closed',
    ];

    protected $fillable = ['name', 'email', 'phone', 'subject', 'message', 'status', 'ip', 'replied_at'];

    protected $casts = ['replied_at' => 'datetime'];

    public function replies(): HasMany
    {
        return $this->hasMany(SiteContactReply::class)->oldest();
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }
}
