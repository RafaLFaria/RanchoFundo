{{-- Arquivo: resources/views/compra/index.blade.php (AJUSTADO) --}}

@extends('dashboard')

@section('title', 'Histórico de Compras')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card profile-card">
                
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Histórico de Compras</h4>
                    <a href="{{ route('compra.create') }}" class="btn btn-primary">
                        <i class="fa fa-shopping-cart"></i> Realizar Compra
                    </a>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="text-primary">
                                <th>Cód.</th>
                                <th>Fornecedor</th>
                                <th>Produto</th>
                                <th>Qtd.</th>
                                <th>Valor Unit. (R$)</th>
                                <th>Valor Total (R$)</th>
                                <th class="text-end">Ações</th>
                            </thead>
                            <tbody>
                                @forelse ($compras as $compra)
                                    <tr>
                                        <td>{{ $compra->id }}</td>
                                        <td>{{ $compra->fornecedor->nome ?? 'N/A' }}</td>
                                        <td>{{ $compra->produto->nome ?? 'N/A' }}</td>
                                        <td>{{ $compra->quantidade }} {{ $compra->produto->unidade->sigla ?? '' }}</td>
                                        <td>{{ number_format($compra->valor, 2, ',', '.') }}</td>
                                        <td>{{ number_format($compra->valor * $compra->quantidade, 2, ',', '.') }}</td>
                                        <td class="text-end">
                                            {{-- Adicionei um botão de Editar, que é uma ação comum --}}
                                            {{-- <a href="{{ route('compra.edit', $compra->id) }}" class="btn btn-warning btn-sm"><i class="fa fa-pencil"></i> Editar</a> --}}
                                            
                                            <form action="{{ route('compra.destroy', $compra->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir? Esta ação não pode ser desfeita.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fa fa-trash"></i> Excluir
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">Nenhuma compra registrada.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer">
                     {{-- {{ $compras->links() }} --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection