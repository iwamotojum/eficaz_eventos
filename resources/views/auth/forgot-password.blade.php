<x-guest-layout>
    <h2>Recuperar Senha</h2>
    <p>Informe seu e-mail e enviaremos um link para redefinir a senha.</p>

    <x-auth-session-status :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="form-group">
            <x-input-label for="email" :value="__('E-mail')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="form-row">
            <x-primary-button>Enviar link</x-primary-button>
        </div>
    </form>
</x-guest-layout>
