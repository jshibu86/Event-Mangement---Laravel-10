<?php

namespace App\Models\Concerns;

use App\Support\SiteRevalidate;

/**
 * Add to a model that feeds the public website. Saving or deleting it tells the
 * Next.js site to refresh the matching cached data.
 *
 * The model must define:  public static function siteTags(): array
 */
trait TouchesSite
{
    protected static function bootTouchesSite(): void
    {
        static::saved(fn () => SiteRevalidate::tag(static::siteTags()));
        static::deleted(fn () => SiteRevalidate::tag(static::siteTags()));
    }
}
