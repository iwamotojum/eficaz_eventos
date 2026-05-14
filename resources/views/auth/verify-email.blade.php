<x-guest-layout>
    <h2>Verificar E-mail</h2>
    <p>Antes de continuar, verifique seu e-mail clicando no link enviado.</p>

    @if (session('status') == 'verification-link-sent')
        <div class="alert alert-success">Novo link de verificação enviado.</div>
    @endif

    <div class="form-row">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>Reenviar e-mail</x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-link">Sair</button>
        </form>
    </div>
</x-guest-layout>
