{{-- Arquivo: resources/views/estoque/index.blade.php (AJUSTADO) --}}

@extends('dashboard')

@section('title', 'Posição do Estoque')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card profile-card">

                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="card-title mb-0">Relatório de Posição do Estoque</h4>
                            <p class="card-category">Valores e quantidades atuais dos produtos.</p>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="text-primary">
                                    <th>Cód. Produto</th>
                                    <th>Nome</th>
                                    <th class="text-center">Quantidade</th>
                                    <th>Unidade</th>
                                    <th class="text-end">Valor Unit. (R$)</th>
                                    <th class="text-end">Valor Total em Estoque (R$)</th>
                                </thead>
                                <tbody>
                                    @forelse ($estoques as $estoque)
                                        <tr>
                                            <td>{{ $estoque->produto_id }}</td>
                                            <td>{{ $estoque->produto->nome ?? 'Produto não encontrado' }}</td>
                                            <td class="text-center">{{ number_format($estoque->quantidade, 2, ',', '.') }}</td>
                                            <td>{{ $estoque->produto->unidade->sigla ?? 'N/A' }}</td>
                                            <td class="text-end">{{ number_format($estoque->valor, 2, ',', '.') }}</td>
                                            <td class="text-end fw-bold">
                                                {{ number_format($estoque->valor * $estoque->quantidade, 2, ',', '.') }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center text-muted py-4">Nenhum produto em estoque no
                                                momento.</td>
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