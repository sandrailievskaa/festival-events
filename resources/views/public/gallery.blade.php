@extends('layouts.public')

@section('title', __('Gallery') . ' — ' . config('app.name'))

@section('content')
    <h1 class="h2 fw-bold mb-3">{{ __('Gallery') }}</h1>
    <p class="text-muted mb-4">{{ __('Moments from the festival. Swap placeholders for exported assets from Figma.') }}</p>

    <div class="row g-2 g-md-3">
        @for ($i = 1; $i <= 9; $i++)
            <div class="col-4 col-md-3">
                <div class="ratio ratio-1x1 bg-secondary bg-opacity-10 rounded-2"></div>
            </div>
        @endfor
    </div>
@endsection
