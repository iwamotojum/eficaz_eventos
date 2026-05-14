<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Eficaz'))</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script>
        (function(){var t=localStorage.getItem('eficaz-theme');if(t)document.documentElement.dataset.theme=t;}());
    </script>
    @stack('head')
</head>
<body>

<nav>
    <a href="{{ route('events.index') }}" class="nav-brand">{{ config('app.name', 'Eficaz') }}</a>
    <a href="{{ route('events.index') }}">Eventos</a>
    @auth
        <a href="{{ route('my-registrations') }}">Minhas inscrições</a>
        <a href="{{ route('events.create') }}">Criar evento</a>
        <span class="nav-spacer"></span>
        <span style="font-size:.875rem;color:var(--text-muted)">{{ Auth::user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}" style="display:inline">
            @csrf
            <button type="submit" class="btn-link">Sair</button>
        </form>
    @else
        <span class="nav-spacer"></span>
        <a href="{{ route('login') }}">Entrar</a>
        @if (Route::has('register'))
            <a href="{{ route('register') }}">Cadastrar</a>
        @endif
    @endauth
    <button id="theme-toggle" class="theme-toggle" aria-label="Alternar tema"></button>
</nav>

<main class="container">

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error">
            <ul style="margin:0;padding-left:1.25rem">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')

</main>

@include('partials.confirm-modal')

<script src="{{ asset('js/app.js') }}" defer></script>
@stack('scripts')

</body>
</html>
