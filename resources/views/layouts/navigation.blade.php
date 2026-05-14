<nav>
    <a href="{{ route('dashboard') }}">{{ config('app.name') }}</a>
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <a href="{{ route('profile.edit') }}">{{ Auth::user()->name }}</a>
    <form method="POST" action="{{ route('logout') }}" style="display:inline">
        @csrf
        <button type="submit" class="btn-link">Sair</button>
    </form>
</nav>
