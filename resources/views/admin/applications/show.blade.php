@extends('layouts.admin')

@php
    use App\Enums\ApplicationStatus;
@endphp

@section('title', __('Application').' #'.$application->id)

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.applications.index', request()->query()) }}" class="btn btn-outline-secondary btn-sm">{{ __('← Back to list') }}</a>
    </div>

    @if ($application->isPending())
        <x-alert type="info" class="mb-3">{{ __('Application status: awaiting your review.') }}</x-alert>
    @elseif ($application->status === ApplicationStatus::Approved)
        <x-alert type="success" class="mb-3">{{ __('Application update: approved. The applicant was notified by email.') }}</x-alert>
    @else
        <x-alert type="warning" class="mb-3">{{ __('Application update: not approved. The applicant was notified by email.') }}</x-alert>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card admin-card">
                <div class="card-header py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h1 class="h5 fw-bold mb-0">{{ __('Application') }} #{{ $application->id }}</h1>
                    @if ($application->status === ApplicationStatus::Pending)
                        <span class="badge text-bg-warning text-dark">{{ __('Pending') }}</span>
                    @elseif ($application->status === ApplicationStatus::Approved)
                        <span class="badge text-bg-success">{{ __('Approved') }}</span>
                    @else
                        <span class="badge text-bg-danger">{{ __('Rejected') }}</span>
                    @endif
                </div>
                <div class="card-body">
                    <dl class="row mb-0 small">
                        <dt class="col-sm-4 text-muted">{{ __('Name') }}</dt>
                        <dd class="col-sm-8">{{ $application->name }} {{ $application->surname }}</dd>
                        <dt class="col-sm-4 text-muted">{{ __('Email') }}</dt>
                        <dd class="col-sm-8"><a href="mailto:{{ $application->email }}">{{ $application->email }}</a></dd>
                        <dt class="col-sm-4 text-muted">{{ __('Collaboration area') }}</dt>
                        <dd class="col-sm-8">{{ $application->collaboration_area ?: '—' }}</dd>
                        <dt class="col-sm-4 text-muted">{{ __('Phone') }}</dt>
                        <dd class="col-sm-8">{{ $application->phone }}</dd>
                        <dt class="col-sm-4 text-muted">{{ __('Social link') }}</dt>
                        <dd class="col-sm-8">
                            @if ($application->social_link)
                                <a href="{{ $application->social_link }}" target="_blank" rel="noopener noreferrer">{{ $application->social_link }}</a>
                            @else
                                —
                            @endif
                        </dd>
                        <dt class="col-sm-4 text-muted">{{ __('Submitted') }}</dt>
                        <dd class="col-sm-8">{{ $application->created_at->format('Y-m-d H:i') }}</dd>
                        @if ($application->approved_at)
                            <dt class="col-sm-4 text-muted">{{ __('Approved at') }}</dt>
                            <dd class="col-sm-8">{{ $application->approved_at->format('Y-m-d H:i') }}</dd>
                        @endif
                        @if ($application->reviewer)
                            <dt class="col-sm-4 text-muted">{{ __('Reviewed by') }}</dt>
                            <dd class="col-sm-8">{{ $application->reviewer->name }}</dd>
                        @endif
                    </dl>
                    <hr>
                    <h2 class="h6 fw-semibold">{{ __('Artist message') }}</h2>
                    <p class="text-muted mb-0">{{ $application->message ?: '—' }}</p>
                    @if ($application->portfolio_path)
                        <hr>
                        <h2 class="h6 fw-semibold">{{ __('Portfolio / biography file') }}</h2>
                        <p class="mb-0">
                            <a href="{{ asset('storage/'.$application->portfolio_path) }}" target="_blank" rel="noopener noreferrer">{{ __('Download') }}</a>
                        </p>
                    @endif
                    @if ($application->admin_message)
                        <hr>
                        <h2 class="h6 fw-semibold">{{ __('Admin message') }}</h2>
                        <p class="mb-0">{{ $application->admin_message }}</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            @if ($application->isPending())
                <div class="card admin-card admin-review-card">
                    <div class="card-header py-3">
                        <h2 class="h6 fw-semibold mb-0">{{ __('Review application') }}</h2>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.applications.update', $application) }}">
                            @csrf
                            @method('PATCH')
                            <x-form.select
                                name="status"
                                :label="__('Decision')"
                                :required="true"
                                :options="[
                                    ApplicationStatus::Approved->value => __('Approve'),
                                    ApplicationStatus::Rejected->value => __('Reject'),
                                ]"
                                :selected="old('status')"
                            />
                            <x-form.textarea name="admin_message" :label="__('Message to applicant')" :required="true" :rows="5" :help="__('This text is emailed to the applicant with your decision.')" />
                            <x-button variant="primary" type="submit" class="w-100">{{ __('Submit decision') }}</x-button>
                        </form>
                    </div>
                </div>
            @else
                <div class="card admin-card admin-card--note">
                    <div class="card-body">
                        <p class="small text-muted mb-0">{{ __('This application was already reviewed. Only pending applications can be updated from this screen.') }}</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
