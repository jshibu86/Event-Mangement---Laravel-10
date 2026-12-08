@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-11">
        <h2 class="mb-3">Website</h2>

        <div class="row g-4">
            <div class="col-md-3">@include('website._menu')</div>

            <div class="col-md-9">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Services</h5>
                    <a href="{{ route('website.services.create') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg"></i> Add service</a>
                </div>
                <p class="text-muted small">Shown on the home page and the Services page, in this order. Services have no prices on the website.</p>

                <div class="card">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr><th style="width:60px">Order</th><th>Service</th><th>Status</th><th class="text-end">Actions</th></tr>
                            </thead>
                            <tbody>
                                @forelse ($services as $service)
                                    <tr>
                                        <td>{{ $service->sort_order }}</td>
                                        <td>
                                            <div class="fw-semibold">{{ $service->icon }} {{ $service->title }}</div>
                                            <div class="text-muted small">{{ \Illuminate\Support\Str::limit($service->summary, 90) }}</div>
                                        </td>
                                        <td>
                                            @if ($service->is_active)
                                                <span class="badge text-bg-success">Shown</span>
                                            @else
                                                <span class="badge text-bg-secondary">Hidden</span>
                                            @endif
                                        </td>
                                        <td class="text-end text-nowrap">
                                            <a href="{{ route('website.services.edit', $service) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                            <form method="POST" action="{{ route('website.services.destroy', $service) }}" class="d-inline"
                                                  onsubmit="return confirm('Delete this service?')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted py-4">No services yet.</td></tr>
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
