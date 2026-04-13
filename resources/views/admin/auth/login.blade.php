@extends('layouts.admin-guest')

@section('title', __('Log in'))

@section('content')
    <h1 class="h5 fw-semibold mb-3">{{ __('Sign in') }}</h1>
    <form method="POST" action="{{ route('admin.login.store') }}" novalidate>
        @csrf
        <x-form.input name="email" type="email" :label="__('Email')" :required="true" autocomplete="username" />
        <x-form.input name="password" type="password" :label="__('Password')" :required="true" autocomplete="current-password" />
        <div class="mb-3 form-check">
            <input type="checkbox" name="remember" value="1" class="form-check-input" id="remember" @checked(old('remember'))>
            <label class="form-check-label" for="remember">{{ __('Remember me') }}</label>
        </div>
        <div class="d-grid gap-2">
            <x-button variant="dark" type="submit" class="w-100">{{ __('Log in') }}</x-button>
        </div>
    </form>
    <p class="small text-muted text-center mt-3 mb-0">
        <a href="{{ route('admin.password.request') }}">{{ __('Forgot password?') }}</a>
    </p>
@endsection
