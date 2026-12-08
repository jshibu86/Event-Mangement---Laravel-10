<?php

namespace App\Mail;

use App\Models\SiteContactMessage;
use App\Models\SiteContactReply;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Mail\Mailable;

/** The email a visitor receives when an admin replies to their contact message. */
class ContactReplyMail extends Mailable
{
    public function __construct(
        public SiteContactMessage $contact,
        public SiteContactReply $reply,
        public ?User $admin = null,
    ) {
    }

    public function build(): static
    {
        $brand = SiteSetting::get('brand', 'name') ?: config('app.name');

        $mail = $this
            ->subject('Re: '.($this->contact->subject ?: 'your message to '.$brand))
            ->view('website.emails.contact-reply')
            ->text('website.emails.contact-reply-text')
            ->with(['brand' => $brand]);

        // Their answer goes to the admin who replied.
        if ($this->admin && filter_var($this->admin->email, FILTER_VALIDATE_EMAIL)) {
            $mail->replyTo($this->admin->email, $this->admin->name);
        }

        return $mail;
    }
}
