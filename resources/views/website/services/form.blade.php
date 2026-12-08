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

                <form method="POST" enctype="multipart/form-data" class="card p-4"
                      action="{{ $service->exists ? route('website.services.update', $service) : route('website.services.store') }}">
                    @csrf
                    @if ($service->exists) @method('PUT') @endif

                    <h5 class="mb-3">{{ $service->exists ? 'Edit service' : 'Add service' }}</h5>

                    <div class="row g-3">
                        <div class="col-md-9">
                            <label class="form-label fw-semibold">Title</label>
                            <input class="form-control @error('title') is-invalid @enderror" name="title" value="{{ old('title', $service->title) }}" required>
                            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Icon</label>
                            <input class="form-control @error('icon') is-invalid @enderror" name="icon" maxlength="40" placeholder="e.g. 💍" value="{{ old('icon', $service->icon) }}">
                            @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-semibold">Short summary</label>
                        <input class="form-control @error('summary') is-invalid @enderror" name="summary" maxlength="255" value="{{ old('summary', $service->summary) }}" required>
                        <div class="form-text">One or two lines, shown on the cards.</div>
                        @error('summary')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-semibold">Full description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="6">{{ old('description', $service->description) }}</textarea>
                        <div class="form-text">Shown on the Services page. A blank line starts a new paragraph.</div>
                        @error('description')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-semibold">Photo (optional)</label>
                        @if ($service->image)
                            <div class="mb-2"><img src="{{ \App\Support\SiteMedia::url($service->image) }}" alt="" style="max-height:90px;border-radius:8px"></div>
                        @endif
                        <input type="file" class="form-control @error('image') is-invalid @enderror" name="image" accept="image/jpeg,image/png,image/webp">
                        @error('image')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                        @if ($service->image)
                            <div class="form-check mt-1">
                                <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_image">
                                <label class="form-check-label small" for="remove_image">Remove this photo</label>
                            </div>
                        @endif
                    </div>

                    <div class="row g-3 mt-1">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Order</label>
                            <input type="number" min="0" class="form-control" name="sort_order" value="{{ old('sort_order', $service->sort_order) }}">
                            <div class="form-text">Smaller numbers come first.</div>
                        </div>
                        <div class="col-md-9 d-flex align-items-center">
                            <div class="form-check form-switch">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $service->is_active))>
                                <label class="form-check-label" for="is_active">Show on the website</label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button class="btn btn-primary">Save</button>
                        <a href="{{ route('website.services.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
