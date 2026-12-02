{{-- Arquivo: resources/views/unidade/create.blade.php (AJUSTADO) --}}

@extends('dashboard')

@section('title', 'Adicionar Nova Unidade')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card profile-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Adicionar Nova Unidade</h4>
                    <a href="{{ route('unidade.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fa fa-arrow-left"></i> Voltar à Lista
                    </a>
                </div>

                <div class="card-body">
                    <form action="{{ route('unidade.store') }}" method="POST">
                        @csrf
                        
                        {{-- Campo Nome --}}
                        <div class="form-group mb-3">
                            <label for="nome" class="form-label">Nome da Unidade</label>
                            <input type="text" class="form-control @error('nome') is-invalid @enderror" id="nome" name="nome" value="{{ old('nome') }}" required placeholder="Ex: Quilograma">
                            @error('nome')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Campo Sigla --}}
                        <div class="form-group mb-3">
                            <label for="sigla" class="form-label">Sigla</label>
                            <input type="text" class="form-control @error('sigla') is-invalid @enderror" id="sigla" name="sigla" value="{{ old('sigla') }}" required placeholder="Ex: KG">
                             @error('sigla')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        {{-- Botão de Salvar --}}
                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-primary">Salvar Unidade</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection