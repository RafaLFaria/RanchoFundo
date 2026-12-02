{{-- Arquivo: resources/views/compra/create.blade.php (AJUSTADO) --}}

@extends('dashboard')

@section('title', 'Registrar Nova Compra')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card profile-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Registrar Nova Compra</h4>
                    <a href="{{ route('compra.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fa fa-arrow-left"></i> Voltar ao Histórico
                    </a>
                </div>

                <div class="card-body">
                    <form action="{{ route('compra.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            {{-- Coluna do Produto --}}
                            <div class="col-md-6 form-group mb-3">
                                <label for="produto_id" class="form-label">Produto Comprado</label>
                                <select class="form-control @error('produto_id') is-invalid @enderror" id="produto_id" name="produto_id" required>
                                    <option value="">Selecione um produto...</option>
                                    @foreach ($produtos as $produto)
                                        <option value="{{ $produto->id }}" {{ old('produto_id') == $produto->id ? 'selected' : '' }}>
                                            {{ $produto->nome }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('produto_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Coluna do Fornecedor --}}
                            <div class="col-md-6 form-group mb-3">
                                <label for="fornecedor_id" class="form-label">Fornecedor</label>
                                <select class="form-control @error('fornecedor_id') is-invalid @enderror" id="fornecedor_id" name="fornecedor_id" required>
                                    <option value="">Selecione um fornecedor...</option>
                                    @foreach ($fornecedores as $fornecedor)
                                        <option value="{{ $fornecedor->id }}" {{ old('fornecedor_id') == $fornecedor->id ? 'selected' : '' }}>
                                            {{ $fornecedor->nome }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('fornecedor_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            {{-- Coluna da Quantidade --}}
                            <div class="col-md-6 form-group mb-3">
                                <label for="quantidade" class="form-label">Quantidade</label>
                                <input type="number" step="0.01" class="form-control @error('quantidade') is-invalid @enderror" id="quantidade" name="quantidade" value="{{ old('quantidade') }}" required placeholder="Ex: 50.5">
                                @error('quantidade')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Coluna do Valor Unitário --}}
                            <div class="col-md-6 form-group mb-3">
                                <label for="valor" class="form-label">Valor Unitário (R$)</label>
                                <input type="text" class="form-control money @error('valor') is-invalid @enderror" id="valor" name="valor" value="{{ old('valor') }}" required placeholder="Ex: 15,50">
                                @error('valor')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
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
                            <button type="submit" class="btn btn-primary">Registrar Compra</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection