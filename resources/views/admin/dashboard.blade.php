@extends('layouts.admin')

@section('title', __('Dashboard'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 admin-page-head">
        <div>
            <h1 class="h3 fw-bold mb-1">{{ __('Dashboard') }}</h1>
            <p class="text-muted mb-0">{{ __('Overview of applications and approvals.') }}</p>
        </div>
        <a href="{{ route('admin.applications.index') }}" class="btn btn-primary">
            {{ __('View applications') }}
            @if ($pendingCount > 0)
                <span class="badge text-bg-light text-dark ms-1">{{ $pendingCount }}</span>
            @endif
        </a>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-4">
            <div class="card admin-card h-100">
                <div class="card-body admin-stat">
                    <p class="admin-stat__label mb-0">{{ __('Pending review') }}</p>
                    <p class="admin-stat__value mb-0">{{ $pendingCount }}</p>
                </div>
            </div>
        </div>
    </div>

    <h2 class="h6 fw-semibold text-uppercase mb-3 admin-subsection-title">{{ __('Approved applications by year') }}</h2>
    @if ($approvedByYear->isEmpty())
        <x-alert type="info" class="mb-0">{{ __('No approved applications yet.') }}</x-alert>
    @else
        @foreach ($approvedByYear->sortKeysDesc() as $year => $group)
            <div class="card admin-card admin-year-card mb-3">
                <div class="card-header py-3 d-flex align-items-center gap-2 flex-wrap">
                    <span>{{ $year }}</span>
                    <span class="badge bg-secondary">{{ $group->count() }}</span>
                </div>
                <ul class="list-group list-group-flush">
                    @foreach ($group as $app)
                        <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <span>{{ $app->name }} {{ $app->surname }} — {{ $app->email }}</span>
                            <small class="text-muted">{{ $app->approved_at?->format('Y-m-d') }}</small>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    @endif
@endsection
