@props([
    'variant' => 'primary',
    'type' => 'button',
    'href' => null,
    'size' => null,
])

@php
    $variantClass = match ($variant) {
        'secondary' => 'btn-secondary',
        'dark' => 'btn-dark',
        'outline-primary' => 'btn-outline-primary',
        'outline-secondary' => 'btn-outline-secondary',
        'danger' => 'btn-danger',
        'festival' => 'btn-festival',
        'evo' => 'btn-evo',
        default => 'btn-primary',
    };
    $sizeClass = $size === 'sm' ? 'btn-sm' : ($size === 'lg' ? 'btn-lg' : '');
    $classes = trim('btn '.$variantClass.' '.$sizeClass);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
@endif
