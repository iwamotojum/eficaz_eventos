<nav>
    <a href="{{ route('events.index') }}">{{ config('app.name') }}</a>
    @auth
        <a href="{{ route('profile.edit') }}">{{ Auth::user()->name }}</a>
        <form method="POST" action="{{ route('logout') }}" style="display:inline">
            @csrf
            <button type="submit" class="btn-link">Sair</button>
        </form>
    @else
        <a href="{{ route('login') }}">Entrar</a>
    @endauth
</nav>
