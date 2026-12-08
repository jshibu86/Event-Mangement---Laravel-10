<?php

namespace App\Mail;

use App\Models\SiteContactMessage;
use Illuminate\Mail\Mailable;

/** Sent to the notification address (Website > Page content > Contact details) when a message arrives. */
class ContactReceivedMail extends Mailable
{
    public function __construct(public SiteContactMessage $contact)
    {
    }

    public function build(): static
    {
        return $this
            ->subject('New website message from '.$this->contact->name)
            ->replyTo($this->contact->email, $this->contact->name)
            ->view('website.emails.contact-received');
    }
}
