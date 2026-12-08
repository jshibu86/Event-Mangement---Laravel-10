<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** One reply an admin wrote to a contact message (and emailed to the sender). */
class SiteContactReply extends Model
{
    protected $fillable = ['site_contact_message_id', 'user_id', 'body', 'sent_at', 'error'];

    protected $casts = ['sent_at' => 'datetime'];

    public function message(): BelongsTo
    {
        return $this->belongsTo(SiteContactMessage::class, 'site_contact_message_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
