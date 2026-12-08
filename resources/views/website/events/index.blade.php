@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-11">
        <h2 class="mb-3">Website</h2>

        <div class="row g-4">
            <div class="col-md-3">@include('website._menu')</div>

            <div class="col-md-9">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Previous events</h5>
                    <a href="{{ route('website.events.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Add event</a>
                </div>
                <p class="text-muted small">
                    The portfolio shown on the website, with photos and reviews. These are separate from your internal events,
                    so budgets and private details are never published.
                </p>

                <div class="card">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr><th>Event</th><th>Date</th><th>Photos</th><th>Reviews</th><th>Status</th><th class="text-end">Actions</th></tr>
                            </thead>
                            <tbody>
                                @forelse ($events as $event)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                @if ($event->cover)
                                                    <img src="{{ \App\Support\SiteMedia::url($event->cover) }}" alt="" style="width:56px;height:40px;object-fit:cover;border-radius:6px">
                                                @endif
                                                <div>
                                                    <div class="fw-semibold">{{ $event->title }}</div>
                                                    <div class="text-muted small">{{ $event->type }}@if ($event->location) · {{ $event->location }}@endif</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-nowrap">{{ $event->event_date?->format('d M Y') ?? '–' }}</td>
                                        <td>{{ $event->photos_count }}</td>
                                        <td>{{ $event->reviews_count }}</td>
                                        <td>
                                            @if ($event->is_active)
                                                <span class="badge text-bg-success">Shown</span>
                                            @else
                                                <span class="badge text-bg-secondary">Hidden</span>
                                            @endif
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <a href="{{ route('website.events.edit', $event) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <form method="POST" action="{{ route('website.events.destroy', $event) }}" class="d-inline"
                                                  onsubmit="return confirm('Delete this event and all its photos?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-4">No events yet.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
