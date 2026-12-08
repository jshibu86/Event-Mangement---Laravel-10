Hello {{ $contact->name }},

{{ $reply->body }}

Warm regards,
@if ($admin){{ $admin->name }}
@endif{{ $brand }}

---
Your message to us on {{ $contact->created_at->format('d M Y') }}:
{{ $contact->message }}
