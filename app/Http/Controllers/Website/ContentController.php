<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\SiteMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/** Admin: Website > Page content. One form per group (hero, about, contact...). */
class ContentController extends Controller
{
    public function edit()
    {
        return view('website.content', [
            'groups' => SiteSetting::definitions(),
            'values' => SiteSetting::values(),
        ]);
    }

    public function update(Request $request, string $group): RedirectResponse
    {
        $definition = SiteSetting::definitions()[$group] ?? null;
        abort_unless($definition, 404);

        $rules = [];
        foreach ($definition['fields'] as $key => $field) {
            $rules['fields.'.$key] = match ($field['type']) {
                'textarea', 'lines' => ['nullable', 'string', 'max:5000'],
                'email' => ['nullable', 'email', 'max:150'],
                'url' => ['nullable', 'string', 'max:500', 'regex:/^(\/[^\s]*|https?:\/\/[^\s]+|mailto:[^\s]+|tel:[^\s]+)$/i'],
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
                default => ['nullable', 'string', 'max:255'],
            };
        }

        $validator = Validator::make($request->all(), $rules, [
            'regex' => 'Use a page such as /contact, or a full address starting with https://',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $current = SiteSetting::values()[$group];

        foreach ($definition['fields'] as $key => $field) {
            if ($field['type'] === 'image') {
                $old = $current[$key] ?? null;

                if ($file = $request->file('fields.'.$key)) {
                    SiteMedia::delete($old);
                    SiteSetting::put($group, $key, SiteMedia::store($file, 'content'));
                } elseif ($request->boolean('remove.'.$key)) {
                    SiteMedia::delete($old);
                    SiteSetting::put($group, $key, null);
                }

                continue;
            }

            // "" is saved on purpose, so a field the admin cleared does not fall back to its default.
            SiteSetting::put($group, $key, trim((string) $request->input('fields.'.$key, '')));
        }

        return redirect(route('website.content.edit', ['open' => $group]).'#group-'.$group)
            ->with('success', $definition['label'].' saved. The website updates in a few seconds.');
    }
}
