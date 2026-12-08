@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-11">
        <h2 class="mb-3">Website</h2>

        <div class="row g-4">
            <div class="col-md-3">@include('website._menu')</div>

            <div class="col-md-9">
                <h5 class="mb-3">Messages from the Contact us form</h5>

                <div class="d-flex flex-wrap gap-2 mb-3">
                    <a href="{{ route('website.messages.index') }}" class="btn btn-sm {{ $status === '' ? 'btn-primary' : 'btn-outline-secondary' }}">
                        All <span class="badge text-bg-light">{{ $counts->sum() }}</span>
                    </a>
                    @foreach (\App\Models\SiteContactMessage::STATUSES as $key => $label)
                        <a href="{{ route('website.messages.index', ['status' => $key]) }}" class="btn btn-sm {{ $status === $key ? 'btn-primary' : 'btn-outline-secondary' }}">
                            {{ $label }} <span class="badge text-bg-light">{{ $counts[$key] ?? 0 }}</span>
                        </a>
                    @endforeach

                    <form method="GET" class="ms-auto d-flex gap-2">
                        @if ($status !== '') <input type="hidden" name="status" value="{{ $status }}"> @endif
                        <input class="form-control form-control-sm" name="q" value="{{ $search }}" placeholder="Search name, email, phone...">
                        <button class="btn btn-sm btn-outline-primary">Search</button>
                    </form>
                </div>

                <div class="card">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr><th>From</th><th>Message</th><th>Received</th><th>Status</th><th></th></tr>
                            </thead>
                            <tbody>
                                @forelse ($messages as $message)
                                    <tr>
                                        <td>
                                            <div class="{{ $message->status === 'new' ? 'fw-bold' : 'fw-semibold' }}">{{ $message->name }}</div>
                                            <div class="text-muted small">{{ $message->email }}</div>
                                            @if ($message->phone) <div class="text-muted small"><i class="bi bi-telephone"></i> {{ $message->phone }}</div> @endif
                                        </td>
                                        <td class="small" style="max-width:320px">
                                            @if ($message->subject) <div class="fw-semibold">{{ $message->subject }}</div> @endif
                                            {{ \Illuminate\Support\Str::limit($message->message, 100) }}
                                        </td>
                                        <td class="text-nowrap small">{{ $message->created_at->format('d M Y, H:i') }}</td>
                                        <td>
                                            @php($badge = ['new' => 'danger', 'open' => 'secondary', 'replied' => 'success', 'closed' => 'dark'][$message->status] ?? 'secondary')
                                            <span class="badge text-bg-{{ $badge }}">{{ $message->statusLabel() }}</span>
                                            @if ($message->replies_count) <div class="text-muted small">{{ $message->replies_count }} repl{{ $message->replies_count === 1 ? 'y' : 'ies' }}</div> @endif
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('website.messages.show', $message) }}" class="btn btn-sm btn-outline-primary">Open</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-4">No messages here.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="mt-3">{{ $messages->links('pagination::bootstrap-5') }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
