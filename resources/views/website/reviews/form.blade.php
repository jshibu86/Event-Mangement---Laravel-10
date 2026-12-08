@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-11">
        <h2 class="mb-3">Website</h2>

        <div class="row g-4">
            <div class="col-md-3">@include('website._menu')</div>

            <div class="col-md-9">
                @if ($errors->any())
                    <div class="alert alert-danger">Please fix the highlighted fields.</div>
                @endif

                <form method="POST" class="card p-4"
                      action="{{ $review->exists ? route('website.reviews.update', $review) : route('website.reviews.store') }}">
                    @csrf
                    @if ($review->exists) @method('PUT') @endif

                    <h5 class="mb-3">{{ $review->exists ? 'Edit review' : 'Add review' }}</h5>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Client name</label>
                            <input class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', $review->name) }}" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Role or event type</label>
                            <input class="form-control @error('role') is-invalid @enderror" name="role" placeholder="e.g. Wedding, Kochi" value="{{ old('role', $review->role) }}">
                            @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-semibold">Review</label>
                        <textarea class="form-control @error('comment') is-invalid @enderror" name="comment" rows="4" maxlength="1000" required>{{ old('comment', $review->comment) }}</textarea>
                        @error('comment')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3 mt-1">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Rating</label>
                            <select class="form-select" name="rating">
                                @foreach ([5, 4, 3, 2, 1] as $stars)
                                    <option value="{{ $stars }}" @selected((int) old('rating', $review->rating) === $stars)>{{ $stars }} / 5</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">About which previous event? (optional)</label>
                            <select class="form-select @error('site_event_id') is-invalid @enderror" name="site_event_id">
                                <option value="">None</option>
                                @foreach ($events as $event)
                                    <option value="{{ $event->id }}" @selected((int) old('site_event_id', $review->site_event_id) === $event->id)>{{ $event->title }}</option>
                                @endforeach
                            </select>
                            <div class="form-text">The review then also appears on that event's page.</div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Order</label>
                            <input type="number" min="0" class="form-control" name="sort_order" value="{{ old('sort_order', $review->sort_order) }}">
                        </div>
                    </div>

                    <div class="mt-3 d-flex flex-wrap gap-4">
                        <div class="form-check form-switch">
                            <input type="hidden" name="is_featured" value="0">
                            <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="is_featured" @checked(old('is_featured', $review->is_featured))>
                            <label class="form-check-label" for="is_featured">Featured (shown first and on the home page)</label>
                        </div>
                        <div class="form-check form-switch">
                            <input type="hidden" name="is_active" value="0">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $review->is_active))>
                            <label class="form-check-label" for="is_active">Show on the website</label>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button class="btn btn-primary">Save</button>
                        <a href="{{ route('website.reviews.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
