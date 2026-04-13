@extends('layouts.admin')

@php
    use App\Enums\ApplicationStatus;
@endphp

@section('title', __('Applications'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 admin-page-head">
        <div>
            <h1 class="h3 fw-bold mb-1">{{ __('Applications') }}</h1>
            <p class="text-muted small mb-0">{{ __('Filter by status and search the applicant directory.') }}</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary btn-sm">{{ __('Dashboard') }}</a>
    </div>

    <div class="card admin-card mb-4">
        <div class="card-body">
            <h2 class="h6 fw-semibold mb-3">{{ __('Search & filter') }}</h2>
            <form method="GET" action="{{ route('admin.applications.index') }}" class="row g-3 align-items-end">
                <div class="col-6 col-md-3">
                    <label class="form-label small mb-0" for="filter_name">{{ __('Name') }}</label>
                    <input type="text" name="name" id="filter_name" class="form-control form-control-sm" value="{{ old('name', $filters['name'] ?? '') }}">
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small mb-0" for="filter_surname">{{ __('Surname') }}</label>
                    <input type="text" name="surname" id="filter_surname" class="form-control form-control-sm" value="{{ old('surname', $filters['surname'] ?? '') }}">
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small mb-0" for="filter_email">{{ __('Email') }}</label>
                    <input type="text" name="email" id="filter_email" class="form-control form-control-sm" value="{{ old('email', $filters['email'] ?? '') }}">
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small mb-0" for="filter_phone">{{ __('Phone') }}</label>
                    <input type="text" name="phone" id="filter_phone" class="form-control form-control-sm" value="{{ old('phone', $filters['phone'] ?? '') }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label small mb-0" for="filter_status">{{ __('Status') }}</label>
                    <select name="status" id="filter_status" class="form-select form-select-sm">
                        <option value="pending" @selected($currentStatus === ApplicationStatus::Pending)>{{ __('Pending') }}</option>
                        <option value="approved" @selected($currentStatus === ApplicationStatus::Approved)>{{ __('Approved') }}</option>
                        <option value="rejected" @selected($currentStatus === ApplicationStatus::Rejected)>{{ __('Rejected') }}</option>
                    </select>
                </div>
                <div class="col-md-8 d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary btn-sm">{{ __('Apply') }}</button>
                    <a href="{{ route('admin.applications.index') }}" class="btn btn-outline-secondary btn-sm">{{ __('Clear') }}</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card admin-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>{{ __('Name') }}</th>
                        <th class="d-none d-md-table-cell">{{ __('Email') }}</th>
                        <th class="d-none d-lg-table-cell">{{ __('Phone') }}</th>
                        <th>{{ __('Status') }}</th>
                        <th class="text-end">{{ __('Actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($applications as $application)
                        <tr>
                            <td>
                                <span class="fw-medium">{{ $application->name }} {{ $application->surname }}</span>
                                <div class="d-md-none small text-muted">{{ $application->email }}</div>
                            </td>
                            <td class="d-none d-md-table-cell">{{ $application->email }}</td>
                            <td class="d-none d-lg-table-cell">{{ $application->phone }}</td>
                            <td>
                                @if ($application->status === ApplicationStatus::Pending)
                                    <span class="badge text-bg-warning text-dark">{{ __('Pending') }}</span>
                                @elseif ($application->status === ApplicationStatus::Approved)
                                    <span class="badge text-bg-success">{{ __('Approved') }}</span>
                                @else
                                    <span class="badge text-bg-danger">{{ __('Rejected') }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.applications.show', $application) }}" class="btn btn-sm btn-outline-primary">{{ __('View') }}</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">{{ __('No applications match your filters.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($applications->hasPages())
            <div class="card-body border-top">
                {{ $applications->links() }}
            </div>
        @endif
    </div>
@endsection
