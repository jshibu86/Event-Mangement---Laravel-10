<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\SiteEvent;
use App\Models\SiteEventPhoto;
use App\Support\SiteMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Admin: Website > Previous events (the portfolio, with photos). */
class PortfolioEventController extends Controller
{
    public function index()
    {
        return view('website.events.index', [
            'events' => SiteEvent::ordered()->withCount(['photos', 'reviews'])->get(),
        ]);
    }

    public function create()
    {
        return view('website.events.form', [
            'event' => new SiteEvent(['is_active' => true, 'sort_order' => 0]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->data($request);

        if ($request->hasFile('cover')) {
            $data['cover'] = SiteMedia::store($request->file('cover'), 'events');
        }

        $event = SiteEvent::query()->create($data);
        $this->addPhotos($request, $event);

        return redirect()->route('website.events.edit', $event)->with('success', 'Event added. You can add more photos below.');
    }

    public function edit(SiteEvent $siteEvent)
    {
        return view('website.events.form', ['event' => $siteEvent->load('photos')]);
    }

    public function update(Request $request, SiteEvent $siteEvent): RedirectResponse
    {
        $data = $this->data($request);

        if ($request->hasFile('cover')) {
            SiteMedia::delete($siteEvent->cover);
            $data['cover'] = SiteMedia::store($request->file('cover'), 'events');
        } elseif ($request->boolean('remove_cover')) {
            SiteMedia::delete($siteEvent->cover);
            $data['cover'] = null;
        }

        $siteEvent->update($data);

        // Captions of the photos already uploaded.
        foreach ((array) $request->input('captions', []) as $photoId => $caption) {
            $siteEvent->photos()->whereKey((int) $photoId)->update(['caption' => $caption !== null ? mb_substr(trim((string) $caption), 0, 200) : null]);
        }

        $this->addPhotos($request, $siteEvent);

        return redirect()->route('website.events.edit', $siteEvent)->with('success', 'Event saved.');
    }

    public function destroy(SiteEvent $siteEvent): RedirectResponse
    {
        foreach ($siteEvent->photos as $photo) {
            SiteMedia::delete($photo->image);
        }

        SiteMedia::delete($siteEvent->cover);
        $siteEvent->delete();

        return redirect()->route('website.events.index')->with('success', 'Event deleted.');
    }

    public function destroyPhoto(SiteEvent $siteEvent, SiteEventPhoto $photo): RedirectResponse
    {
        abort_unless($photo->site_event_id === $siteEvent->id, 404);

        SiteMedia::delete($photo->image);
        $photo->delete();

        return redirect()->route('website.events.edit', $siteEvent)->with('success', 'Photo deleted.');
    }

    private function addPhotos(Request $request, SiteEvent $event): void
    {
        $next = (int) $event->photos()->max('sort_order');

        foreach ((array) $request->file('photos', []) as $file) {
            $event->photos()->create(['image' => SiteMedia::store($file, 'events'), 'sort_order' => ++$next]);
        }
    }

    /** @return array<string, mixed> */
    private function data(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'type' => ['nullable', 'string', 'max:60'],
            'event_date' => ['nullable', 'date'],
            'location' => ['nullable', 'string', 'max:120'],
            'summary' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'photos' => ['nullable', 'array', 'max:20'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'captions' => ['nullable', 'array'],
            'captions.*' => ['nullable', 'string', 'max:200'],
        ]);

        unset($data['cover'], $data['photos'], $data['captions']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
