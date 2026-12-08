<!doctype html>
<html>
<body style="font-family:Arial,Helvetica,sans-serif;color:#25233a;line-height:1.6">
    <h3 style="margin:0 0 8px">New message from the website</h3>
    <p style="margin:0">
        <strong>{{ $contact->name }}</strong> &lt;{{ $contact->email }}&gt;
        @if ($contact->phone) · {{ $contact->phone }} @endif
    </p>
    @if ($contact->subject)
        <p style="margin:6px 0 0"><strong>Subject:</strong> {{ $contact->subject }}</p>
    @endif
    <div style="margin:14px 0;padding:12px 14px;background:#f4f1f8;border-radius:8px;white-space:pre-line">{{ $contact->message }}</div>
    <p style="margin:0">
        Reply from the admin: <a href="{{ route('website.messages.show', $contact) }}">open this message</a>.
    </p>
</body>
</html>
