@extends('layouts.public')

@section('title', __('Artists') . ' — ' . config('app.name'))

@section('content')
    <h1 class="h2 fw-bold mb-3">{{ __('Artists') }}</h1>
    <p class="text-muted mb-4">{{ __('Past and present participants. Replace with data from your database when the artists module is built.') }}</p>

    <div class="row g-3">
        @foreach ([__('Duo North'), __('Collective Echo'), __('Solo: Mira K.'), __('Ensemble Riverside')] as $name)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="ratio ratio-1x1 bg-secondary bg-opacity-10"></div>
                    <div class="card-body">
                        <h2 class="h6 card-title mb-0">{{ $name }}</h2>
                        <p class="small text-muted mb-0">{{ __('Performance / installation') }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
