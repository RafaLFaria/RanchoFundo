@extends('dashboard')
@section('title', 'Adicionar Novo Fornecedor')
@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card profile-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Cadastrar Novo Fornecedor</h4>
                        <a href="{{ route('fornecedores.index') }}" class="btn btn-secondary btn-sm"><i
                                class="fa fa-arrow-left"></i> Voltar</a>
                    </div>

                    <div class="card-body">
                        <form id="cadastroForm" action="{{ route('fornecedores.store') }}" method="POST">
                            @csrf
                            <span id="msgErroNome" style="color: red;"></span>
                            <div class="form-group mb-3">
                                <label for="nome" class="form-label">Nome</label>
                                <input type="text" class="form-control @error('nome') is-invalid @enderror" name="nome"
                                    value="{{ old('nome') }}" required>@error('nome')<div class="invalid-feedback">
                                        {{ $message }}
                                    </div>@enderror
                            </div>
                            <div class="form-group mb-3">
                                <label for="cnpj" class="form-label">CNPJ</label>
                                <input type="text" class="form-control @error('cnpj') is-invalid @enderror" name="cnpj"
                                    id="cnpj" value="{{ old('cnpj') }}" oninput="handleCnpj(event)" maxlength="18"
                                    required>@error('cnpj')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="form-group mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" name="email"
                                    value="{{ old('email') }}" required>@error('email')<div class="invalid-feedback">
                                        {{ $message }}
                                    </div>@enderror
                            </div>
                            <div class="form-group mb-3">
                                <label for="celular" class="form-label">Celular</label>
                                <input type="tel" class="form-control @error('celular') is-invalid @enderror" name="celular"
                                    id="celular" value="{{ old('celular') }}" oninput="handlePhone(event)" maxlength="15"
                                    required>@error('celular')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="card-footer text-end bg-transparent"><button type="submit"
                                    class="btn btn-primary">Salvar Fornecedor</button></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {{-- Scripts para as máscaras de CNPJ e Celular --}}
    <script>
        // Máscara de CNPJ

        const handleCnpj = (event) => { event.target.value = cnpjMask(event.target.value); };
        const cnpjMask = (value) => {
            if (!value) return "";
            value = value.replace(/\D/g, '').slice(0, 14);
            value = value.replace(/^(\d{2})(\d)/, "$1.$2");
            value = value.replace(/^(\d{2})\.(\d{3})(\d)/, "$1.$2.$3");
            value = value.replace(/\.(\d{3})(\d)/, ".$1/$2");
            value = value.replace(/(\d{4})(\d)/, "$1-$2");
            return value;
        };

        // Máscara de Celular
        const handlePhone = (event) => { event.target.value = phoneMask(event.target.value); };
        const phoneMask = (value) => {
            if (!value) return "";
            value = value.replace(/\D/g, '').slice(0, 11);
            if (value.length > 7) {
                return value.replace(/^(\d{2})(\d{5})(\d{4}).*/, '($1) $2-$3');
            } else if (value.length > 2) {
                return value.replace(/^(\d{2})(\d{1,5}).*/, '($1) $2');
            } else if (value.length > 0) {
                return value.replace(/^(\d*)/, '($1');
            }
            return value;
        };

        document.getElementById('cadastroForm').addEventListener('submit', function (event) {
            const celularField = document.getElementById("celular");
            const cnpjField = document.getElementById("cnpj");


            celularField.value = document.getElementById('celular').value.replace(/\D/g, '');
            cnpjField.value = document.getElementById('cnpj').value.replace(/\D/g, '');
            
            if (celularField.value.length !== 11 || cnpjField.value.length !== 14) {
                event.preventDefault(); // cancela envio
                document.getElementById("msgErroNome").textContent =
                    "Número de caracteres de telefone (11) ou CNPJ (14) inválidos";
            }
        });
    </script>
@endsection
