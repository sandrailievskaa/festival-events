@extends('layouts.admin-guest')

@section('title', __('Forgot password'))

@section('content')
    <h1 class="h5 fw-semibold mb-2">{{ __('Reset password') }}</h1>
    <p class="small text-muted mb-3">{{ __('Enter your email and we will send a reset link.') }}</p>
    <form method="POST" action="{{ route('admin.password.email') }}" novalidate>
        @csrf
        <x-form.input name="email" type="email" :label="__('Email')" :required="true" autocomplete="username" />
        <div class="d-grid gap-2">
            <x-button variant="dark" type="submit" class="w-100">{{ __('Email reset link') }}</x-button>
        </div>
    </form>
    <p class="small text-center mt-3 mb-0">
        <a href="{{ route('admin.login') }}">{{ __('Back to sign in') }}</a>
    </p>
@endsection
