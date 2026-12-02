@extends('dashboard')
@section('title', 'Lista de Produtos')
@section('content')

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card profile-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Produtos</h4>
                        <a href="{{ route('produtos.create') }}" class="btn btn-primary btn-sm">
                            <i class="fa fa-plus"></i> Adicionar Produto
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
                                    <tr>
                                        <th>Nome</th>
                                        <th>Unidade</th>
                                        <th>Descrição</th>
                                        <th>Cod. Barras</th>
                                        <th class="text-end">Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($produtos as $produto)
                                        <tr>
                                            <td>{{ $produto->nome }}</td>
                                            <td>{{ $produto->unidade->sigla ?? 'N/D' }}</td>
                                            <td>{{ $produto->descricao ?? '-' }}</td>
                                            <td>{{ $produto->cod_barras ?? 'Não cadastrado' }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('produtos.edit', $produto->id) }}"
                                                    class="btn btn-warning btn-sm">Editar</a>
                                                <form action="{{ route('produtos.destroy', $produto->id) }}" method="POST"
                                                    class="d-inline"
                                                    onsubmit="return confirm('Tem certeza que deseja excluir este produto?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Deletar</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">Nenhum produto cadastrado.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection