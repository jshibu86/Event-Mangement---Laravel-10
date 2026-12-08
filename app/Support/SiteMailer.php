<?php

namespace App\Support;

use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

/**
 * The ONE place the website sends email from (contact replies, "new message" alerts).
 */
class SiteMailer
{
    /** @return string|null  null when sent, otherwise a short reason it failed */
    public static function send(string $to, Mailable $mailable): ?string
    {
        try {
            // IMPORTANT: if Festiva applies the Gmail / Mailtrap values from Settings at
            // runtime with a helper (rather than for every request), call that helper here
            // before sending. HEADLESS.md, section 5.3, shows how to find it.

            Mail::to($to)->send($mailable);

            return null;
        } catch (Throwable $e) {
            Log::error('Website email to '.$to.' failed: '.$e->getMessage());

            return $e->getMessage();
        }
    }
}
