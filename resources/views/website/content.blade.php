@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-11">
        <h2 class="mb-3">Website</h2>

        <div class="row g-4">
            <div class="col-md-3">@include('website._menu')</div>

            <div class="col-md-9">
                <p class="text-muted">
                    Everything written on the public website lives here. Open a section, change the text or image and press
                    <strong>Save</strong>. The website updates in a few seconds. The list items (services, events, reviews)
                    have their own pages in the menu.
                </p>

                @foreach ($groups as $group => $definition)
                    @php($isOpen = request('open') === $group || old('_group') === $group)

                    <details class="card mb-3" id="group-{{ $group }}" @if ($isOpen) open @endif>
                        <summary class="p-3 fw-semibold" style="cursor:pointer">{{ $definition['label'] }}</summary>

                        <form method="POST" action="{{ route('website.content.update', $group) }}"
                              enctype="multipart/form-data" class="p-3 pt-0">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="_group" value="{{ $group }}">

                            @foreach ($definition['fields'] as $key => $field)
                                @include('website._field', ['group' => $group, 'key' => $key, 'field' => $field, 'values' => $values])
                            @endforeach

                            <button class="btn btn-primary">Save</button>
                        </form>
                    </details>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
