<form method="POST" action="{{ route('password.update') }}">
    @csrf
    @method('PUT')

    <div class="card-body">
        
        {{-- Mensagem de sucesso após a atualização da senha --}}
        @if (session('status') === 'password-updated')
            <div class="alert alert-success mb-3">
                Senha alterada com sucesso.
            </div>
        @endif

        <div class="form-group mb-3">
            <label for="current_password">Senha Atual</label>
            <input id="current_password" name="current_password" type="password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" autocomplete="current-password">
            @error('current_password', 'updatePassword')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="password">Nova Senha</label>
            <input id="password" name="password" type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" autocomplete="new-password">
            @error('password', 'updatePassword')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="password_confirmation">Confirmar Nova Senha</label>
            <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password">
        </div>
    </div>

    <div class="card-footer text-end">
        <button type="submit" class="btn btn-primary">Salvar Senha</button>
    </div>
</form>