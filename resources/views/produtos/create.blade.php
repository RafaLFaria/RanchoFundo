@extends('dashboard')
@section('title', 'Adicionar Produto')
@section('content')

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card profile-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Adicionar Novo Produto</h4>
                    <a href="{{ route('produtos.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fa fa-arrow-left"></i> Voltar
                    </a>
                </div>
                <div class="card-body">
                    <form action="{{ route('produtos.store') }}" method="POST">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="nome" class="form-label">Nome</label>
                            <input type="text" class="form-control @error('nome') is-invalid @enderror" name="nome" id="nome" value="{{ old('nome') }}" required>
                            @error('nome')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="unidade_id" class="form-label">Unidade de Medida</label>
                            <select class="form-control @error('unidade_id') is-invalid @enderror" name="unidade_id" id="unidade_id" required>
                                <option value="">Selecione uma unidade</option>
                                @foreach ($unidades as $unidade)
                                    <option value="{{ $unidade->id }}" {{ old('unidade_id') == $unidade->id ? 'selected' : '' }}>
                                        {{ $unidade->sigla }}
                                    </option>
                                @endforeach
                            </select>
                            @error('unidade_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="descricao" class="form-label">Descrição</label>
                            <input type="text" class="form-control @error('descricao') is-invalid @enderror" name="descricao" id="descricao" value="{{ old('descricao') }}">
                             @error('descricao')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="cod_barras" class="form-label">Código de Barras</label>
                            <input type="text" class="form-control @error('cod_barras') is-invalid @enderror" name="cod_barras" id="cod_barras" value="{{ old('cod_barras') }}">
                             @error('cod_barras')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="card-footer text-end bg-transparent">
                            <button type="submit" class="btn btn-primary">Salvar Produto</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
