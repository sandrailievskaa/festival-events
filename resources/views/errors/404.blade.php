@extends('layouts.public')

@section('title', 'Страницата не е пронајдена — ' . config('app.name'))

@section('meta_description', 'Пребаруваната страница не постои или е преместена. Врати се на почетната или отвори менито за навигација.')

@section('content')
    <div class="error-page py-4 py-md-5">
        <div class="error-page__card mx-auto p-4 p-md-5 text-center">
            <p class="error-page__code text-uppercase small fw-bold text-muted mb-2 letter-spacing-tight">404</p>
            <h1 class="h3 fw-bold mb-3">Страницата не е пронајдена</h1>
            <p class="text-muted mb-4">
                Линкот може да е застарен или адресата е погрешно напишана. Провери URL или одбери страница подолу.
            </p>
            <div class="d-flex flex-column flex-sm-row gap-2 justify-content-center">
                <x-button variant="evo" href="{{ route('home') }}" class="px-4">Дома</x-button>
                <a href="{{ route('blog.index') }}" class="btn btn-outline-secondary rounded-pill px-4">Блог</a>
                <a href="{{ route('work-with-us.create') }}" class="btn btn-outline-secondary rounded-pill px-4">Пријави се</a>
            </div>
        </div>
    </div>
@endsection
