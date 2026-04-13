@extends('layouts.admin-guest')

@section('title', __('Set new password'))

@section('content')
    <h1 class="h5 fw-semibold mb-3">{{ __('Choose a new password') }}</h1>
    <form method="POST" action="{{ route('admin.password.store') }}" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-form.input name="email" type="email" :label="__('Email')" :required="true" :value="$email" autocomplete="username" />
        <x-form.input name="password" type="password" :label="__('Password')" :required="true" autocomplete="new-password" />
        <x-form.input name="password_confirmation" type="password" :label="__('Confirm password')" :required="true" autocomplete="new-password" />
        <div class="d-grid gap-2">
            <x-button variant="dark" type="submit" class="w-100">{{ __('Reset password') }}</x-button>
        </div>
    </form>
@endsection
