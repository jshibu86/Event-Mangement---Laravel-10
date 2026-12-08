<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\SiteService;
use App\Support\SiteMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Admin: Website > Services. */
class ServiceController extends Controller
{
    public function index()
    {
        return view('website.services.index', ['services' => SiteService::ordered()->get()]);
    }

    public function create()
    {
        return view('website.services.form', [
            'service' => new SiteService(['is_active' => true, 'sort_order' => (int) SiteService::max('sort_order') + 1]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->data($request);

        if ($request->hasFile('image')) {
            $data['image'] = SiteMedia::store($request->file('image'), 'services');
        }

        SiteService::query()->create($data);

        return redirect()->route('website.services.index')->with('success', 'Service added.');
    }

    public function edit(SiteService $service)
    {
        return view('website.services.form', ['service' => $service]);
    }

    public function update(Request $request, SiteService $service): RedirectResponse
    {
        $data = $this->data($request);

        if ($request->hasFile('image')) {
            SiteMedia::delete($service->image);
            $data['image'] = SiteMedia::store($request->file('image'), 'services');
        } elseif ($request->boolean('remove_image')) {
            SiteMedia::delete($service->image);
            $data['image'] = null;
        }

        $service->update($data);

        return redirect()->route('website.services.index')->with('success', 'Service saved.');
    }

    public function destroy(SiteService $service): RedirectResponse
    {
        SiteMedia::delete($service->image);
        $service->delete();

        return redirect()->route('website.services.index')->with('success', 'Service deleted.');
    }

    /** @return array<string, mixed> */
    private function data(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'summary' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:3000'],
            'icon' => ['nullable', 'string', 'max:40'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ]);

        unset($data['image']);
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
