@extends('layouts.admin')

@section('title', __('Profile'))

@section('content')
    <div class="admin-page-head">
        <h1 class="h3 fw-bold mb-1">{{ __('Admin profile') }}</h1>
        <p class="text-muted small mb-0">{{ __('Contact details used for festival correspondence.') }}</p>
    </div>
    <div class="row">
        <div class="col-lg-8">
            <div class="card admin-card">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.profile.update') }}">
                        @csrf
                        @method('PATCH')
                        <x-form.input name="name" :label="__('Name')" :required="true" :value="$user->name" autocomplete="name" />
                        <x-form.input name="email" type="email" :label="__('Email')" :required="true" :value="$user->email" autocomplete="email" />
                        <x-form.input name="phone" :label="__('Phone')" :value="$user->phone" autocomplete="tel" />
                        <x-form.textarea name="address" :label="__('Address')" :rows="3" :value="$user->address" />
                        <hr class="my-4">
                        <p class="small text-muted">{{ __('Leave password fields empty to keep your current password.') }}</p>
                        <x-form.input name="password" type="password" :label="__('New password')" autocomplete="new-password" />
                        <x-form.input name="password_confirmation" type="password" :label="__('Confirm new password')" autocomplete="new-password" />
                        <x-button variant="primary" type="submit">{{ __('Save profile') }}</x-button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
