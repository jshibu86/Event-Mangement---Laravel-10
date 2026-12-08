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

                <form method="POST" enctype="multipart/form-data" class="card p-4 mb-4"
                      action="{{ $event->exists ? route('website.events.update', $event) : route('website.events.store') }}">
                    @csrf
                    @if ($event->exists) @method('PUT') @endif

                    <h5 class="mb-3">{{ $event->exists ? 'Edit previous event' : 'Add previous event' }}</h5>

                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Title</label>
                            <input class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title', $event->title) }}" required>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Type</label>
                            <input class="form-control @error('type') is-invalid @enderror" name="type" placeholder="Wedding, Corporate event..." value="{{ old('type', $event->type) }}">
                            @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Date</label>
                            <input type="date" class="form-control @error('event_date') is-invalid @enderror" name="event_date" value="{{ old('event_date', $event->event_date?->format('Y-m-d')) }}">
                            @error('event_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Place</label>
                            <input class="form-control @error('location') is-invalid @enderror" name="location" value="{{ old('location', $event->location) }}">
                            @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-semibold">Short summary</label>
                        <input class="form-control @error('summary') is-invalid @enderror" name="summary" maxlength="255" value="{{ old('summary', $event->summary) }}" required>
                        @error('summary')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-semibold">Story</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="5">{{ old('description', $event->description) }}</textarea>
                        <div class="form-text">Shown on the event's own page. A blank line starts a new paragraph.</div>
                        @error('description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-semibold">Cover photo</label>
                        @if ($event->cover)
                            <div class="mb-2"><img src="{{ \App\Support\SiteMedia::url($event->cover) }}" alt="" style="max-height:100px;border-radius:8px"></div>
                        @endif
                        <input type="file" class="form-control @error('cover') is-invalid @enderror" name="cover" accept="image/jpeg,image/png,image/webp">
                        @error('cover')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        @if ($event->cover)
                            <div class="form-check mt-1">
                                <input class="form-check-input" type="checkbox" name="remove_cover" value="1" id="remove_cover">
                                <label class="form-check-label small" for="remove_cover">Remove the cover photo</label>
                            </div>
                        @endif
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-semibold">{{ $event->exists ? 'Add more photos' : 'Photos' }}</label>
                        <input type="file" class="form-control @error('photos') is-invalid @enderror @error('photos.*') is-invalid @enderror" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple>
                        <div class="form-text">Pick several at once (up to 20, 5 MB each). JPG, PNG or WebP.</div>
                        @error('photos')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        @error('photos.*')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3 mt-1">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Order</label>
                            <input type="number" min="0" class="form-control" name="sort_order" value="{{ old('sort_order', $event->sort_order) }}">
                            <div class="form-text">Smaller numbers come first.</div>
                        </div>
                        <div class="col-md-9 d-flex align-items-center">
                            <div class="form-check form-switch">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $event->is_active))>
                                <label class="form-check-label" for="is_active">Show on the website</label>
                            </div>
                        </div>
                    </div>

                    @if ($event->exists && $event->photos->isNotEmpty())
                        <hr class="my-4">
                        <h6>Photos of this event</h6>
                        <p class="text-muted small">Edit a caption and press Save, or delete a photo.</p>

                        <div class="row g-3">
                            @foreach ($event->photos as $photo)
                                <div class="col-sm-6 col-lg-4">
                                    <div class="border rounded p-2 h-100">
                                        <img src="{{ \App\Support\SiteMedia::url($photo->image) }}" alt="" class="w-100 mb-2" style="height:120px;object-fit:cover;border-radius:6px">
                                        <input class="form-control form-control-sm mb-2" name="captions[{{ $photo->id }}]" maxlength="200" placeholder="Caption" value="{{ old('captions.'.$photo->id, $photo->caption) }}">
                                        {{-- The delete button belongs to the separate form below (forms cannot be nested). --}}
                                        <button type="submit" form="delete-photo-{{ $photo->id }}" class="btn btn-sm btn-outline-danger w-100"
                                                onclick="return confirm('Delete this photo?')">Delete photo</button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-4 d-flex gap-2">
                        <button class="btn btn-primary">Save</button>
                        <a href="{{ route('website.events.index') }}" class="btn btn-outline-secondary">Back to list</a>
                    </div>
                </form>

                @if ($event->exists)
                    @foreach ($event->photos as $photo)
                        <form id="delete-photo-{{ $photo->id }}" method="POST" action="{{ route('website.events.photos.destroy', [$event, $photo]) }}">
                            @csrf
                            @method('DELETE')
                        </form>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
