@extends('dashboard')

{{-- Início da seção de Estilos CSS customizados --}}
@section('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        /* 1. Correção do "Footer Branco" e Fundo da Página */
        body {
            background-color: #f8f9fa;
            /* Um cinza claro e neutro para todo o fundo da página */
        }

        /* 2. Melhorias nos Cards */
        .profile-card {
            border: none;
            /* Remove a borda padrão para um look mais suave */
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            /* Sombra sutil para dar profundidade */
            transition: all 0.3s ease;
        }

        .profile-card .card-header {
            background-color: #fff;
            border-bottom: 1px solid #e9ecef;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .profile-card .card-body {
            padding: 2rem;
            /* Mais espaçamento interno */
        }

        .profile-card .card-footer {
            background-color: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }

        /* 3. Estilo para a Seção de Perigo (Deletar Conta) */
        .card-danger {
            border: 1px solid #dc3545;
            /* Borda vermelha para indicar perigo */
        }

        .card-danger .card-header {
            background-color: #dc3545;
            color: #fff;
        }

        /* 4. Correção do Fundo Amarelo no Autofill do Chrome */
        input:-webkit-autofill,
        input:-webkit-autofill:hover,
        input:-webkit-autofill:focus,
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px white inset !important;
            box-shadow: 0 0 0 30px white inset !important;
        }

        /* 5. Melhorias nos botões e inputs */
        .form-label {
            font-weight: 500;
        }

        .form-text {
            font-size: 0.875em;
        }

        .logout {
            background: none;
            border: none;
            color: #56877d;
            font-size: 1rem;
            cursor: pointer;
        }

        .logout:hover {
            text-decoration: underline;
        }
    </style>
@endsection


@section('content')
    <div class="container py-5">
        <div class="row justi   fy-content-center">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="logout" type="submit">Logout <i class="bi bi-arrow-bar-left"></i></button>
            </form>


            <div class="col-lg-8">

                <div class="text-center mb-5">
                    <h1 class="fw-bolder">Meu Perfil</h1>
                    <p class="text-muted">Gerencie suas informações, senha e conta.</p>
                </div>

                <div class="card profile-card mb-4">
                    <div class="card-header">Informações do Perfil</div>
                    <div class="card-body">
                        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            @if (session('status') === 'profile-updated')
                                <div class="alert alert-success">Alteração concluída com sucesso.</div>
                            @endif

                            <div class="mb-4 text-center">
                                <img id="current-photo" src="{{ auth()->user()->profile_photo_url }}"
                                    alt="{{ auth()->user()->name }}" class="rounded-circle mb-3" width="100" height="100"
                                    style="object-fit: cover;">
                                <div id="photo-preview" class="rounded-circle mx-auto mb-3"
                                    style="width: 100px; height: 100px; background-size: cover; background-position: center; display: none;">
                                </div>
                                <label for="photo" class="btn btn-sm btn-outline-secondary">Trocar Foto</label>
                                <input type="file" name="photo" id="photo" class="d-none">
                                @error('photo') <div class="text-danger mt-1"><small>{{ $message }}</small></div> @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="name" class="form-label">Nome</label>
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                    name="name" value="{{ old('name', auth()->user()->name) }}" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                    name="email" value="{{ old('email', auth()->user()->email) }}" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="text-end mt-4">
                                <button type="submit" class="btn btn-primary px-4">Salvar</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card profile-card mb-4">
                    <div class="card-header">Alterar Senha</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('password.update') }}">
                            @csrf
                            @method('PUT')
                            @if (session('status') === 'password-updated')
                                <div class="alert alert-success">Senha alterada com sucesso.</div>
                            @endif

                            <div class="form-group mb-3">
                                <label for="current_password" class="form-label">Senha Atual</label>
                                <input id="current_password" name="current_password" type="password"
                                    class="form-control @error('current_password', 'updatePassword') is-invalid @enderror">
                                @error('current_password', 'updatePassword') <div class="invalid-feedback">{{ $message }}
                                </div> @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="password" class="form-label">Nova Senha</label>
                                <input id="password" name="password" type="password"
                                    class="form-control @error('password', 'updatePassword') is-invalid @enderror">
                                <div class="form-text">Sua nova senha deve ter no mínimo 8 caracteres.</div>
                                @error('password', 'updatePassword') <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="password_confirmation" class="form-label">Confirmar Nova Senha</label>
                                <input id="password_confirmation" name="password_confirmation" type="password"
                                    class="form-control">
                            </div>

                            <div class="text-end mt-4">
                                <button type="submit" class="btn btn-primary px-4">Alterar Senha</button>
                            </div>
                        </form>
                    </div>
                </div>


            </div>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const photoInput = document.getElementById('photo');
            if (photoInput) {
                const photoPreview = document.getElementById('photo-preview');
                const currentPhoto = document.getElementById('current-photo');

                photoInput.addEventListener('change', function () {
                    const file = this.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function (e) {
                            photoPreview.style.backgroundImage = `url('${e.target.result}')`;
                            photoPreview.style.display = 'block';
                            currentPhoto.style.display = 'none';
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }

            // Se houver um erro de validação ao deletar a conta, reabre o modal para mostrar o erro.
            @if ($errors->userDeletion->isNotEmpty())
                var deletionModal = new bootstrap.Modal(document.getElementById('confirmUserDeletionModal'));
                deletionModal.show();
            @endif
                                                });
    </script>
@endsection
