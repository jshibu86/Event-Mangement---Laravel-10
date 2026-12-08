@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-11">
        <h2 class="mb-3">Website</h2>

        <div class="row g-4">
            <div class="col-md-3">@include('website._menu')</div>

            <div class="col-md-9">
                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <a href="{{ route('website.messages.index') }}" class="small"><i class="bi bi-arrow-left"></i> All messages</a>

                {{-- The visitor's message --}}
                <div class="card p-4 mt-2 mb-4">
                    <div class="d-flex justify-content-between flex-wrap gap-2">
                        <div>
                            <h5 class="mb-1">{{ $contact->subject ?: 'Message from '.$contact->name }}</h5>
                            <div class="text-muted small">
                                {{ $contact->name }} &lt;{{ $contact->email }}&gt;
                                @if ($contact->phone) · <i class="bi bi-telephone"></i> {{ $contact->phone }} @endif
                            </div>
                            <div class="text-muted small">Received {{ $contact->created_at->format('d M Y, H:i') }}</div>
                        </div>
                        @php($badge = ['new' => 'danger', 'open' => 'secondary', 'replied' => 'success', 'closed' => 'dark'][$contact->status] ?? 'secondary')
                        <div><span class="badge text-bg-{{ $badge }}">{{ $contact->statusLabel() }}</span></div>
                    </div>

                    <hr>
                    <div style="white-space:pre-line">{{ $contact->message }}</div>
                </div>

                {{-- Replies already sent --}}
                @foreach ($contact->replies as $reply)
                    <div class="card p-3 mb-3 border-start border-4 {{ $reply->error ? 'border-danger' : 'border-success' }}">
                        <div class="d-flex justify-content-between flex-wrap gap-2 small text-muted mb-2">
                            <span>
                                <strong class="text-body">{{ $reply->user->name ?? 'Admin' }}</strong>
                                · {{ $reply->created_at->format('d M Y, H:i') }}
                            </span>
                            @if ($reply->sent_at)
                                <span class="text-success"><i class="bi bi-check2-circle"></i> Emailed to {{ $contact->email }}</span>
                            @else
                                <span class="text-danger"><i class="bi bi-exclamation-triangle"></i> Not sent</span>
                            @endif
                        </div>
                        <div style="white-space:pre-line">{{ $reply->body }}</div>

                        @if (! $reply->sent_at)
                            <div class="mt-2 small text-danger">{{ $reply->error }}</div>
                            <form method="POST" action="{{ route('website.messages.resend', [$contact, $reply]) }}" class="mt-2">
                                @csrf
                                <button class="btn btn-sm btn-outline-primary">Try sending again</button>
                            </form>
                        @endif
                    </div>
                @endforeach

                {{-- Write a reply --}}
                <form method="POST" action="{{ route('website.messages.reply', $contact) }}" class="card p-4 mb-3">
                    @csrf
                    <h6>Reply to {{ $contact->name }}</h6>
                    <p class="text-muted small mb-2">This is sent by email to <strong>{{ $contact->email }}</strong>. Their answer comes to your own email address.</p>
                    <textarea class="form-control @error('body') is-invalid @enderror" name="body" rows="6" required placeholder="Write your reply...">{{ old('body') }}</textarea>
                    @error('body')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    <div class="mt-3"><button class="btn btn-primary"><i class="bi bi-send"></i> Send reply</button></div>
                </form>

                <div class="d-flex flex-wrap gap-2">
                    @if ($contact->status === 'closed')
                        <form method="POST" action="{{ route('website.messages.status', $contact) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="open">
                            <button class="btn btn-sm btn-outline-secondary">Reopen</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('website.messages.status', $contact) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="closed">
                            <button class="btn btn-sm btn-outline-secondary">Mark as closed</button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('website.messages.destroy', $contact) }}" onsubmit="return confirm('Delete this message and its replies?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
