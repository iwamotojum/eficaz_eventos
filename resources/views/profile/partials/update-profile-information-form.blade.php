<section>
    <h2>Informações do Perfil</h2>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}">
        @csrf
        @method('patch')

        <div class="form-group">
            <x-input-label for="name" :value="__('Nome')" />
            <x-text-input id="name" name="name" type="text" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="form-group">
            <x-input-label for="email" :value="__('E-mail')" />
            <x-text-input id="email" name="email" type="email" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <p>
                    E-mail não verificado.
                    <button form="send-verification">Reenviar verificação</button>
                </p>
                @if (session('status') === 'verification-link-sent')
                    <p class="alert alert-success">Link de verificação enviado.</p>
                @endif
            @endif
        </div>

        <div class="form-row">
            <x-primary-button>Salvar</x-primary-button>
            @if (session('status') === 'profile-updated')
                <span class="alert alert-success">Salvo.</span>
            @endif
        </div>
    </form>
</section>
