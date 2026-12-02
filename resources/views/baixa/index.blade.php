{{-- Arquivo: resources/views/baixa/index.blade.php (AJUSTADO) --}}

@extends('dashboard')

@section('title', 'Relatório de Baixas')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card profile-card">
                
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Relatório de Baixas de Estoque</h4>
                    <a href="{{ route('baixa.create') }}" class="btn btn-primary">
                        <i class="fa fa-minus-circle"></i> Realizar Baixa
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
                                <th>Produto</th>
                                <th>Quantidade</th>
                                <th>Unidade</th>
                                <th>Valor Unit. (R$)</th>
                                <th>Valor Total (R$)</th>
                                <th class="text-end">Ações</th>
                            </thead>
                            <tbody>
                                @forelse ($baixas as $baixa)
                                    <tr>
                                        <td>{{ $baixa->id }}</td>
                                        <td>{{ $baixa->produto->nome ?? 'Produto não encontrado' }}</td>
                                        <td>{{ $baixa->quantidade }}</td>
                                        <td>{{ $baixa->produto->unidade->sigla ?? 'N/A' }}</td>
                                        <td>{{ number_format($baixa->valor / $baixa->quantidade, 2, ',', '.') }}</td>
                                        <td>{{ number_format($baixa->valor, 2, ',', '.') }}</td>
                                        <td class="text-end">
                                            {{-- A ação de baixa geralmente é apenas de exclusão, para estornar a operação --}}
                                            <form action="{{ route('baixa.destroy', $baixa->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja estornar esta baixa? O estoque do produto será devolvido.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fa fa-undo"></i> Estornar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center text-muted">Nenhuma baixa registrada.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer">
                </div>
            </div>
        </div>
    </div>
</div>
@endsection