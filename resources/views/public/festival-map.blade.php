@extends('layouts.public')

@section('title', __('Festival map') . ' — ' . config('app.name'))

@section('content')
    <h1 class="h2 fw-bold mb-3">{{ __('Festival map') }}</h1>
    <p class="text-muted mb-4">{{ __('Main stages and event locations. Replace the embed URL with your real Google Maps link.') }}</p>

    <div class="ratio ratio-16x9 rounded-3 overflow-hidden shadow-sm border bg-white">
        <iframe
            title="{{ __('Festival map placeholder') }}"
            class="border-0 w-100 h-100"
            loading="lazy"
            allowfullscreen
            referrerpolicy="no-referrer-when-downgrade"
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2965.0824050173574!2d-87.6849256845543!3d41.97926297921436!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x880fd3f2e4e5b5b5%3A0x5b5b5b5b5b5b5b5b!2sChicago%2C%20IL!5e0!3m2!1sen!2sus!4v1"
        ></iframe>
    </div>
@endsection
