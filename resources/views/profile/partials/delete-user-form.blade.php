<section>
    <h2>Excluir Conta</h2>
    <p>Após excluir sua conta, todos os dados serão removidos permanentemente.</p>

    <details>
        <summary class="btn btn-primary" style="background:#dc2626;list-style:none;cursor:pointer;">Excluir Conta</summary>
        <form method="post" action="{{ route('profile.destroy') }}" style="margin-top:1rem;">
            @csrf
            @method('delete')

            <p>Esta ação não pode ser desfeita. Confirme sua senha para continuar.</p>

            <div class="form-group">
                <x-input-label for="password" :value="__('Senha')" />
                <x-text-input id="password" name="password" type="password" placeholder="Senha" />
                <x-input-error :messages="$errors->userDeletion->get('password')" />
            </div>

            <x-primary-button style="background:#dc2626;">Confirmar Exclusão</x-primary-button>
        </form>
    </details>
</section>
