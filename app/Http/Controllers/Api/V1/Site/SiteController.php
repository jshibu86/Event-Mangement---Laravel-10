<?php

namespace App\Http\Controllers\Api\V1\Site;

use App\Http\Controllers\Controller;
use App\Models\SiteEvent;
use App\Models\SiteReview;
use App\Models\SiteService;
use App\Models\SiteSetting;
use Illuminate\Http\JsonResponse;

/**
 * Public, read-only data for the Next.js website. No login needed.
 * There are no prices anywhere in this API.
 */
class SiteController extends Controller
{
    /**
     * Website texts and images
     *
     * Everything editable under Website > Page content, grouped
     * (brand, hero, stats, about, home, pages, contact, social, footer, seo).
     * Private fields such as the notification email are never included.
     */
    public function settings(): JsonResponse
    {
        return response()->json(['data' => SiteSetting::publicPayload()]);
    }

    /**
     * Services
     *
     * Active services in the order set in the admin.
     */
    public function services(): JsonResponse
    {
        $services = SiteService::active()->ordered()->get();

        return response()->json(['data' => $services->map->toApi()->values()->all()]);
    }

    /**
     * Reviews
     *
     * Active client reviews, featured ones first. Each may name the previous event it belongs to.
     */
    public function reviews(): JsonResponse
    {
        $reviews = SiteReview::active()->ordered()->with('event:id,title,slug')->get();

        return response()->json(['data' => $reviews->map->toApi()->values()->all()]);
    }

    /**
     * Previous events
     *
     * Active events with their cover photo (without the full photo list).
     */
    public function events(): JsonResponse
    {
        $events = SiteEvent::active()->ordered()->withCount('photos')->get();

        return response()->json(['data' => $events->map->toApi()->values()->all()]);
    }

    /**
     * One previous event
     *
     * Full details with all photos and the reviews linked to it.
     */
    public function event(string $slug): JsonResponse
    {
        $event = SiteEvent::active()->where('slug', $slug)->with('photos')->firstOrFail();

        return response()->json(['data' => $event->toApi(true)]);
    }
}
