<?php

namespace App\Http\Controllers\Website;

use App\Http\Controllers\Controller;
use App\Mail\ContactReplyMail;
use App\Models\SiteContactMessage;
use App\Models\SiteContactReply;
use App\Support\SiteMailer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** Admin: Website > Messages (from the Contact us form), with email replies. */
class MessageController extends Controller
{
    public function index(Request $request)
    {
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('q', ''));

        $messages = SiteContactMessage::query()
            ->withCount('replies')
            ->when(array_key_exists($status, SiteContactMessage::STATUSES), fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%")
                        ->orWhere('message', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('website.messages.index', [
            'messages' => $messages,
            'status' => $status,
            'search' => $search,
            'counts' => SiteContactMessage::query()->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function show(SiteContactMessage $message)
    {
        // Opening a new message marks it as read.
        if ($message->status === 'new') {
            $message->update(['status' => 'open']);
        }

        return view('website.messages.show', ['contact' => $message->load('replies.user')]);
    }

    public function reply(Request $request, SiteContactMessage $message): RedirectResponse
    {
        $data = $request->validate(['body' => ['required', 'string', 'min:2', 'max:10000']]);

        $reply = $message->replies()->create([
            'user_id' => $request->user()->id,
            'body' => $data['body'],
        ]);

        $error = $this->deliver($message, $reply, $request);

        if ($error) {
            return redirect()->route('website.messages.show', $message)
                ->with('error', 'Your reply is saved, but the email could not be sent: '.$error);
        }

        return redirect()->route('website.messages.show', $message)->with('success', 'Reply sent to '.$message->email.'.');
    }

    /** Try again after an email failed (for example the mail settings were wrong). */
    public function resend(Request $request, SiteContactMessage $message, SiteContactReply $reply): RedirectResponse
    {
        abort_unless($reply->site_contact_message_id === $message->id, 404);

        $error = $this->deliver($message, $reply, $request);

        if ($error) {
            return redirect()->route('website.messages.show', $message)->with('error', 'Still could not send the email: '.$error);
        }

        return redirect()->route('website.messages.show', $message)->with('success', 'Reply sent to '.$message->email.'.');
    }

    public function status(Request $request, SiteContactMessage $message): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', 'in:open,closed']]);

        $message->update(['status' => $data['status']]);

        return redirect()->route('website.messages.show', $message)->with('success', 'Marked as '.strtolower($message->statusLabel()).'.');
    }

    public function destroy(SiteContactMessage $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('website.messages.index')->with('success', 'Message deleted.');
    }

    /** Email the reply and record what happened. Returns an error text, or null when sent. */
    private function deliver(SiteContactMessage $message, SiteContactReply $reply, Request $request): ?string
    {
        $error = SiteMailer::send($message->email, new ContactReplyMail($message, $reply, $request->user()));

        if ($error) {
            $reply->update(['error' => Str::limit($error, 480)]);

            return $error;
        }

        $reply->update(['sent_at' => now(), 'error' => null]);
        $message->update(['status' => 'replied', 'replied_at' => now()]);

        return null;
    }
}
