@props([
    'name',
    'label',
    'options' => [],
    'required' => false,
    'selected' => null,
])

<div class="mb-3">
    <label for="{{ $name }}" class="form-label">
        {{ $label }}
        @if ($required)
            <span class="text-danger" aria-hidden="true">*</span>
        @endif
    </label>
    <select
        name="{{ $name }}"
        id="{{ $name }}"
        class="form-select @error($name) is-invalid @enderror"
        @if ($required) required @endif
        {{ $attributes }}
    >
        @foreach ($options as $val => $text)
            <option value="{{ $val }}" @selected(old($name, $selected) == $val)>{{ $text }}</option>
        @endforeach
    </select>
    @error($name)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
