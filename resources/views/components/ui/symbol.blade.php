@props([
    'name',
    
    'filled' => null,
])

@php
    $fillClass = $filled === true ? ' mso-filled' : ($filled === false ? ' mso-outline' : '');
@endphp

<span {{ $attributes->merge(['class' => trim('material-symbols-outlined'.$fillClass)]) }} aria-hidden="true">{{ $name }}</span>
