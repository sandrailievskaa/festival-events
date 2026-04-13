@extends('layouts.public')

@section('title', 'Пријави се — ' . config('app.name'))

@section('content')
    <div class="apply-page-bleed">
        <div class="apply-page-deco apply-page-deco--circles" aria-hidden="true"></div>
        <div class="container position-relative z-1 py-4 py-lg-5">
            <div class="row g-5 align-items-start">
                <div class="col-lg-5 apply-page-aside">
                    <span class="apply-page-slash" aria-hidden="true"></span>
                    <h1 class="apply-page-heading fw-bold text-uppercase mb-4 mb-lg-5">Биди дел од нашиот тим</h1>
                    <ul class="apply-page-contact list-unstyled mb-0">
                        <li class="apply-page-contact__row">
                            <span class="material-symbols-outlined apply-page-contact__icon" aria-hidden="true">mail</span>
                            <a href="mailto:xxxxxxxxxxxxxxxx@yahoo.com" class="apply-page-contact__link">xxxxxxxxxxxxxxxx@yahoo.com</a>
                        </li>
                        <li class="apply-page-contact__row">
                            <span class="material-symbols-outlined apply-page-contact__icon" aria-hidden="true">mail</span>
                            <a href="mailto:xxxxxxxxxxxxxxxx@yahoo.com" class="apply-page-contact__link">xxxxxxxxxxxxxxxx@yahoo.com</a>
                        </li>
                        <li class="apply-page-contact__row">
                            <span class="material-symbols-outlined apply-page-contact__icon" aria-hidden="true">mail</span>
                            <a href="mailto:xxxxxxxxxxxxxxxx@yahoo.com" class="apply-page-contact__link">xxxxxxxxxxxxxxxx@yahoo.com</a>
                        </li>
                        <li class="apply-page-contact__row">
                            <span class="material-symbols-outlined apply-page-contact__icon" aria-hidden="true">location_on</span>
                            <span class="apply-page-contact__text">Ул. 1, Ѓорче Петров бр.55, Скопје</span>
                        </li>
                        <li class="apply-page-contact__row">
                            <span class="material-symbols-outlined apply-page-contact__icon" aria-hidden="true">call</span>
                            <span class="apply-page-contact__text">07X XXX XXX</span>
                        </li>
                    </ul>
                </div>
                <div class="col-lg-7">
                    <form
                        class="apply-form"
                        method="POST"
                        action="{{ route('work-with-us.store') }}"
                        enctype="multipart/form-data"
                        novalidate
                    >
                        @csrf
                        <div class="row apply-form__grid g-4">
                            <div class="col-md-6">
                                <div class="apply-field">
                                    <label for="name" class="apply-field__label">Име <span class="text-danger" aria-hidden="true">*</span></label>
                                    <input
                                        type="text"
                                        name="name"
                                        id="name"
                                        value="{{ old('name') }}"
                                        class="apply-field__control @error('name') is-invalid @enderror"
                                        autocomplete="given-name"
                                        required
                                    >
                                    @error('name')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="apply-field">
                                    <label for="surname" class="apply-field__label">Презиме <span class="text-danger" aria-hidden="true">*</span></label>
                                    <input
                                        type="text"
                                        name="surname"
                                        id="surname"
                                        value="{{ old('surname') }}"
                                        class="apply-field__control @error('surname') is-invalid @enderror"
                                        autocomplete="family-name"
                                        required
                                    >
                                    @error('surname')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="apply-field">
                                    <label for="email" class="apply-field__label">E-Mail <span class="text-danger" aria-hidden="true">*</span></label>
                                    <input
                                        type="email"
                                        name="email"
                                        id="email"
                                        value="{{ old('email') }}"
                                        class="apply-field__control @error('email') is-invalid @enderror"
                                        autocomplete="email"
                                        required
                                    >
                                    @error('email')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="apply-field apply-field--question">
                                    <label for="collaboration_area" class="apply-field__label apply-field__label--question">Во која област сакаш да соработуваш со нас? <span class="text-danger" aria-hidden="true">*</span></label>
                                    <input
                                        type="text"
                                        name="collaboration_area"
                                        id="collaboration_area"
                                        value="{{ old('collaboration_area') }}"
                                        class="apply-field__control @error('collaboration_area') is-invalid @enderror"
                                        required
                                    >
                                    @error('collaboration_area')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="apply-field apply-field--textarea-block">
                                    <label for="message" class="apply-field__label">Остави кратка порака</label>
                                    <textarea
                                        name="message"
                                        id="message"
                                        rows="4"
                                        class="apply-field__control apply-field__control--textarea @error('message') is-invalid @enderror"
                                    >{{ old('message') }}</textarea>
                                    @error('message')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="apply-field">
                                    <label for="phone" class="apply-field__label">Телефон <span class="text-danger" aria-hidden="true">*</span></label>
                                    <input
                                        type="tel"
                                        name="phone"
                                        id="phone"
                                        value="{{ old('phone') }}"
                                        class="apply-field__control @error('phone') is-invalid @enderror"
                                        autocomplete="tel"
                                        required
                                    >
                                    @error('phone')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="apply-field">
                                    <label for="social_link" class="apply-field__label">Социјална мрежа</label>
                                    <input
                                        type="text"
                                        name="social_link"
                                        id="social_link"
                                        value="{{ old('social_link') }}"
                                        class="apply-field__control @error('social_link') is-invalid @enderror"
                                        placeholder="Instagram, линк или @корисник"
                                    >
                                    @error('social_link')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="apply-field apply-field--file">
                                    <span class="apply-field__label apply-field__label--file d-block">Прикачи портфолио и кратка биографија</span>
                                    <input
                                        type="file"
                                        name="portfolio"
                                        id="portfolio"
                                        class="apply-file-input @error('portfolio') is-invalid @enderror"
                                        accept=".pdf,.jpg,.jpeg,.png,.webp,application/pdf,image/*"
                                    >
                                    @error('portfolio')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    <p class="apply-file-hint small text-muted mb-0 mt-2">PDF или слика, до 10&nbsp;MB.</p>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-center mt-4 pt-2">
                            <x-button variant="evo" type="submit" class="px-4 px-md-5">Испрати</x-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
