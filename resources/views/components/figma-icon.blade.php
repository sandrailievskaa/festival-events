@props([
    'name',
])

@php
    $figma = 'icons.figma.'.$name;
@endphp

@if (\Illuminate\Support\Facades\View::exists($figma))
    <span {{ $attributes->merge(['class' => 'figma-icon']) }} aria-hidden="true">
        @include($figma)
    </span>
@else
    <x-ui.symbol :name="$name" {{ $attributes }} />
@endif
