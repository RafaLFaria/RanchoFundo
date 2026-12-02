{{-- Arquivo: resources/views/baixa/create.blade.php (AJUSTADO) --}}

@extends('dashboard')

@section('title', 'Realizar Baixa de Estoque')

@section('content')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card profile-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Realizar Baixa de Estoque</h4>
                        <a href="{{ route('baixa.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fa fa-arrow-left"></i> Voltar ao Relatório
                        </a>
                    </div>
                    
                    <div class="card-body">
                        <form action="{{ route('baixa.store') }}" method="POST">
                            @csrf

                            <div class="form-group mb-3">
                                <label for="produto_id" class="form-label">Produto a ser Baixado</label>
                                <select class="form-control @error('produto_id') is-invalid @enderror" id="produto_id"
                                    name="produto_id" required>
                                    <option value="">Selecione um produto...</option>
                                    @foreach ($produtos as $produto)
                                        <option value="{{ $produto->id }}" {{ old('produto_id') == $produto->id ? 'selected' : '' }}>
                                            {{ $produto->nome }} (Estoque atual: {{ $produto->estoque->quantidade ?? 0 }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('produto_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="quantidade" class="form-label">Quantidade a ser baixada</label>
                                <input type="number" step="0.01"
                                    class="form-control @error('quantidade') is-invalid @enderror" id="quantidade"
                                    name="quantidade" value="{{ old('quantidade') }}" required placeholder="Ex: 5.5">
                                @error('quantidade')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div class="card-footer text-end bg-transparent border-0">
                                <button type="submit" class="btn btn-success">Registrar Baixa</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection