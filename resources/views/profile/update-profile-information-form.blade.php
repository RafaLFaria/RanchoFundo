{{-- Arquivo: resources/views/profile/update-profile-information-form.blade.php --}}

{{-- O formulário agora é padrão, apontando para uma rota e permitindo upload de arquivos --}}
<form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT') {{-- Usamos PUT para atualizações --}}

    <div class="card-body">

        {{-- Mensagem de sucesso após a atualização --}}
        @if (session('status') === 'profile-updated')
            <div class="alert alert-success mb-3">
                Alteração concluída com sucesso.
            </div>
        @endif

        {{-- Seção da Foto de Perfil --}}
        <div class="mb-4">
            <label for="photo">Foto de Perfil</label>
            <div class="d-flex align-items-center mt-2">
                
                {{-- Foto de Perfil Atual --}}
                <img id="current-photo" src="{{ auth()->user()->profile_photo_url }}" alt="{{ auth()->user()->name }}" class="rounded-circle" width="80" height="80" style="object-fit: cover;">
                
                {{-- Preview da Nova Foto (inicialmente oculto) --}}
                <div id="photo-preview" class="rounded-circle" style="width: 80px; height: 80px; background-size: cover; background-position: center; display: none;"></div>

                <div class="ms-3">
                    {{-- Botão que parece um botão mas é um label para o input de arquivo --}}
                    <label for="photo" class="btn btn-secondary">
                        Selecionar Nova Foto
                    </label>
                    {{-- Input de arquivo real, que fica oculto --}}
                    <input type="file" name="photo" id="photo" class="d-none">

                    {{-- Mostra erro de validação para a foto --}}
                    @error('photo')
                        <div class="text-danger mt-2">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Seção do Nome --}}
        <div class="form-group mb-3">
            <label for="name">Nome do usuário:</label>
            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name', auth()->user()->name) }}" required autocomplete="name">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Seção do Email --}}
        <div class="form-group mb-3">
            <label for="email">Email:</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email', auth()->user()->email) }}" required autocomplete="username">
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="card-footer text-end">
        <button type="submit" class="btn btn-primary">
            Salvar
        </button>
    </div>
</form>