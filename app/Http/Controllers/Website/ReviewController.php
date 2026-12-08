<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\SiteEvent;
use App\Models\SiteReview;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Admin: Website > Reviews. */
class ReviewController extends Controller
{
    public function index()
    {
        return view('website.reviews.index', [
            'reviews' => SiteReview::query()->with('event:id,title')->orderByDesc('is_featured')->orderBy('sort_order')->orderByDesc('id')->get(),
        ]);
    }

    public function create()
    {
        return view('website.reviews.form', [
            'review' => new SiteReview(['rating' => 5, 'is_active' => true, 'sort_order' => (int) SiteReview::max('sort_order') + 1]),
            'events' => SiteEvent::ordered()->get(['id', 'title']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        SiteReview::query()->create($this->data($request));

        return redirect()->route('website.reviews.index')->with('success', 'Review added.');
    }

    public function edit(SiteReview $review)
    {
        return view('website.reviews.form', [
            'review' => $review,
            'events' => SiteEvent::ordered()->get(['id', 'title']),
        ]);
    }

    public function update(Request $request, SiteReview $review): RedirectResponse
    {
        $review->update($this->data($request));

        return redirect()->route('website.reviews.index')->with('success', 'Review saved.');
    }

    public function destroy(SiteReview $review): RedirectResponse
    {
        $review->delete();

        return redirect()->route('website.reviews.index')->with('success', 'Review deleted.');
    }

    /** @return array<string, mixed> */
    private function data(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'role' => ['nullable', 'string', 'max:120'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'max:1000'],
            'site_event_id' => ['nullable', 'integer', 'exists:site_events,id'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
