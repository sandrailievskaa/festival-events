@extends('layouts.public')

@section('title', __('Program') . ' — ' . config('app.name'))

@section('content')
    <article>
        <h1 class="h2 fw-bold mb-3">{{ __('Program') }}</h1>
        <p class="text-muted lead mb-4">
            {{ __('Festival schedule, stages, and session times. Connect this page to a database or CMS when the programme is finalised.') }}
        </p>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h2 class="h6 fw-semibold text-uppercase text-muted mb-3">{{ __('Sample day') }}</h2>
                <ul class="list-unstyled mb-0">
                    <li class="d-flex flex-wrap justify-content-between gap-2 border-bottom py-3">
                        <span class="fw-medium">{{ __('Opening') }}</span>
                        <span class="text-muted small">10:00 — Main stage</span>
                    </li>
                    <li class="d-flex flex-wrap justify-content-between gap-2 border-bottom py-3">
                        <span class="fw-medium">{{ __('Artist performances') }}</span>
                        <span class="text-muted small">14:00 — Various venues</span>
                    </li>
                    <li class="d-flex flex-wrap justify-content-between gap-2 py-3">
                        <span class="fw-medium">{{ __('Evening programme') }}</span>
                        <span class="text-muted small">20:00 — Main stage</span>
                    </li>
                </ul>
            </div>
        </div>
    </article>
@endsection
