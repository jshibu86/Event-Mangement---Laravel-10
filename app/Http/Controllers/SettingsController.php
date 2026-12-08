<?php

namespace App\Http\Controllers;

use App\Mail\ContributorNotification;
use App\Models\AppSetting;
use App\Services\MailSettings;
use App\Traits\HandlesFileUploads;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
class SettingsController extends Controller
{
    use HandlesFileUploads;

    public function edit()
    {
        $keys = [
            'site_name',
            'logo',
            'currency_symbol',
            'pdf_footer',
            'mail_sandbox_mode',
            'mail_gmail_address',
            'mail_from_name',
            'mailtrap_host',
            'mailtrap_port',
            'mailtrap_username',
        ];

        $settings = [];
        foreach ($keys as $key) {
            $settings[$key] = AppSetting::value($key, $key === 'currency_symbol' ? '₹' : null);
        }

        // Only tell the view whether a password exists, never the password itself
        $settings['has_gmail_password'] = (bool) AppSetting::value('mail_gmail_app_password');
        $settings['has_mailtrap_password'] = (bool) AppSetting::value('mailtrap_password');

        return view('settings.edit', compact('settings'));
    }

    public function update(Request $r)
    {
        $data = $r->validate([
            'site_name' => 'required|max:100',
            'currency_symbol' => 'required|max:10',
            'pdf_footer' => 'nullable|max:500',
            'logo' => 'nullable|image|max:2048',
            'mail_sandbox_mode' => 'nullable',
            'mail_gmail_address' => 'nullable|email',
            'mail_gmail_app_password' => 'nullable|string',
            'mail_from_name' => 'nullable|max:100',
            'mailtrap_host' => 'nullable|max:255',
            'mailtrap_port' => 'nullable|integer',
            'mailtrap_username' => 'nullable|max:255',
            'mailtrap_password' => 'nullable',
        ]);

        // Plain settings: always saved
        foreach ([
            'site_name',
            'currency_symbol',
            'pdf_footer',
            'mail_gmail_address',
            'mail_from_name',
            'mailtrap_host',
            'mailtrap_port',
            'mailtrap_username',
        ] as $key) {
            AppSetting::updateOrCreate(['key' => $key], ['value' => $data[$key] ?? null]);
        }

        AppSetting::updateOrCreate(
            ['key' => 'mail_sandbox_mode'],
            ['value' => $r->boolean('mail_sandbox_mode') ? '1' : '0']
        );

        // Passwords: saved only when a new value is typed, so an empty field keeps the old one
        foreach (['mail_gmail_app_password', 'mailtrap_password'] as $key) {
            if (! empty($data[$key])) {
                AppSetting::updateOrCreate(['key' => $key], ['value' => $data[$key]]);
            }
        }

        // Logo: upload the new file and delete the old one
        if ($r->hasFile('logo')) {
            AppSetting::branding()
                ->addMediaFromRequest('logo')
                ->usingFileName(Str::uuid().'.'.$r->file('logo')->extension())
                ->toMediaCollection('logo');
        }

        return back()->with('success', 'Settings and mail configuration saved.');
    }

    public function testMail(Request $r)
    {
        $data = $r->validate(['test_email' => 'required|email']);

        try {
            MailSettings::apply();
            Mail::to($data['test_email'])->send(new ContributorNotification(
                'Festiva mail test',
                '<p>Your Festiva mail configuration is working.</p>'
            ));

            return response()->json(['ok' => true]);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}
