@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-11">
        <h2 class="mb-3">Website</h2>

        <div class="row g-4">
            <div class="col-md-3">@include('website._menu')</div>

            <div class="col-md-9">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Reviews</h5>
                    <a href="{{ route('website.reviews.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Add review</a>
                </div>
                <p class="text-muted small">Featured reviews are shown first, and the first three appear on the home page.</p>

                <div class="card">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr><th>Client</th><th>Review</th><th>Rating</th><th>Status</th><th class="text-end">Actions</th></tr>
                            </thead>
                            <tbody>
                                @forelse ($reviews as $review)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $review->name }}</div>
                                            <div class="text-muted small">{{ $review->role }}</div>
                                            @if ($review->event)
                                                <div class="small"><i class="bi bi-link-45deg"></i> {{ $review->event->title }}</div>
                                            @endif
                                        </td>
                                        <td class="small" style="max-width:340px">{{ \Illuminate\Support\Str::limit($review->comment, 110) }}</td>
                                        <td class="text-nowrap">{{ $review->rating }} / 5</td>
                                        <td>
                                            @if ($review->is_featured)<span class="badge text-bg-warning">Featured</span>@endif
                                            @if ($review->is_active)
                                                <span class="badge text-bg-success">Shown</span>
                                            @else
                                                <span class="badge text-bg-secondary">Hidden</span>
                                            @endif
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <a href="{{ route('website.reviews.edit', $review) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <form method="POST" action="{{ route('website.reviews.destroy', $review) }}" class="d-inline"
                                                  onsubmit="return confirm('Delete this review?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-muted py-4">No reviews yet.</td></tr>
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
