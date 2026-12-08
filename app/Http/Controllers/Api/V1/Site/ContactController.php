<?php

namespace App\Http\Controllers\Api\V1\Site;

use App\Http\Controllers\Controller;
use App\Mail\ContactReceivedMail;
use App\Models\SiteContactMessage;
use App\Models\SiteSetting;
use App\Support\SiteMailer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class ContactController extends Controller
{
    /**
     * Send a contact message
     *
     * Used by the Contact us form. The message appears under Website > Messages in the admin,
     * where an admin can reply by email. The phone number is optional.
     * Limited to 5 messages a minute and a daily cap per IP address.
     */
    public function store(Request $request): JsonResponse
    {
        $thanks = ['message' => 'Thank you! We have received your message and will reply by email soon.'];

        // Hidden "website" field: people never fill it in, simple bots do. Pretend it worked.
        if ($request->filled('website')) {
            return response()->json($thanks, 201);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ], [
            'phone.regex' => 'Please enter a valid phone number, or leave it empty.',
        ]);

        $key = 'site-contact:'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, (int) config('site.contact_daily_limit', 30))) {
            return response()->json(['message' => 'You have sent many messages today. Please try again tomorrow.'], 429);
        }

        RateLimiter::hit($key, 86400);

        $message = SiteContactMessage::query()->create([
            'name' => preg_replace('/\s+/', ' ', trim($data['name'])),
            'email' => strtolower(trim($data['email'])),
            'phone' => $data['phone'] ?? null,
            'subject' => isset($data['subject']) ? preg_replace('/\s+/', ' ', trim($data['subject'])) : null,
            'message' => trim($data['message']),
            'status' => 'new',
            'ip' => $request->ip(),
        ]);

        // Optional "you have a new message" email, sent after the visitor already got their answer.
        $notify = (string) SiteSetting::get('contact', 'notify_email');

        if ($notify !== '' && filter_var($notify, FILTER_VALIDATE_EMAIL)) {
            app()->terminating(fn () => SiteMailer::send($notify, new ContactReceivedMail($message)));
        }

        return response()->json($thanks, 201);
    }
}
