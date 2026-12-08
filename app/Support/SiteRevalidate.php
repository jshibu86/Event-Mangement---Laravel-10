<?php

namespace App\Support;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

/**
 * Tells the Next.js website that some content changed, so it drops its cached copy
 * and shows the new content on the next visit.
 *
 * Several edits in one request are combined into ONE call, and the call is made after
 * the admin's page has already been sent, so saving never feels slow. If the website
 * is down the problem is only logged: saving in the admin never fails because of it.
 */
class SiteRevalidate
{
    /** @var array<string, true> */
    private static array $pending = [];

    private static bool $registered = false;

    /** @param  string|array<int, string>  $tags  settings, services, reviews, events */
    public static function tag(string|array $tags): void
    {
        foreach ((array) $tags as $tag) {
            self::$pending[$tag] = true;
        }

        if (! self::$registered) {
            self::$registered = true;
            app()->terminating(fn () => self::flush());
        }
    }

    public static function flush(): void
    {
        $tags = array_keys(self::$pending);
        self::$pending = [];
        self::$registered = false;

        $url = config('site.frontend_url');
        $secret = config('site.revalidate_secret');

        if (! $tags || ! $url || ! $secret) {
            return;
        }

        try {
            Http::timeout(5)
                ->acceptJson()
                ->withHeaders(['X-Revalidate-Secret' => $secret])
                ->post(rtrim((string) $url, '/').'/api/revalidate', ['tags' => $tags])
                ->throw();
        } catch (Throwable $e) {
            Log::warning('Website refresh failed (is the Next.js site running?): '.$e->getMessage());
        }
    }
}
