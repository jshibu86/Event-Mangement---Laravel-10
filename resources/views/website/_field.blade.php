@php
    // Only the group that was just submitted gets its old input and errors back.
    $useOld = old('_group') === $group;
    $current = $values[$group][$key] ?? '';
    $value = $useOld ? old('fields.'.$key, $current) : $current;
    $error = $useOld ? $errors->first('fields.'.$key) : null;
    $type = $field['type'];
@endphp

<div class="mb-3">
    <label class="form-label fw-semibold">{{ $field['label'] }}</label>

    @if ($type === 'textarea' || $type === 'lines')
        <textarea class="form-control @if ($error) is-invalid @endif"
                  name="fields[{{ $key }}]" rows="{{ $type === 'lines' ? 5 : 3 }}">{{ $value }}</textarea>

    @elseif ($type === 'image')
        @if ($current)
            <div class="mb-2">
                <img src="{{ \App\Support\SiteMedia::url($current) }}" alt="" style="max-height:90px;border-radius:8px">
            </div>
        @endif
        <input type="file" class="form-control @if ($error) is-invalid @endif"
               name="fields[{{ $key }}]" accept="image/jpeg,image/png,image/webp">
        @if ($current)
            <div class="form-check mt-1">
                <input class="form-check-input" type="checkbox" name="remove[{{ $key }}]" value="1" id="rm-{{ $group }}-{{ $key }}">
                <label class="form-check-label small" for="rm-{{ $group }}-{{ $key }}">Remove this image</label>
            </div>
        @endif

    @else
        <input class="form-control @if ($error) is-invalid @endif"
               type="{{ $type === 'email' ? 'email' : 'text' }}"
               name="fields[{{ $key }}]" value="{{ $value }}">
    @endif

    @if (! empty($field['help']))
        <div class="form-text">{{ $field['help'] }}</div>
    @endif
    @if ($error)
        <div class="invalid-feedback d-block">{{ $error }}</div>
    @endif
</div>
