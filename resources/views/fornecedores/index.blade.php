{{-- Arquivo: resources/views/fornecedores/index.blade.php (NENHUMA ALTERAÇÃO NECESSÁRIA) --}}

@extends('dashboard')

@section('title', 'Gerenciar Fornecedores')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card profile-card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Fornecedores Cadastrados</h4>
                        <a href="{{ route('fornecedores.create') }}" class="btn btn-primary">
                            <i class="fa fa-plus"></i> Adicionar Fornecedor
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
                                    <th>Nome</th>
                                    <th>CNPJ</th>
                                    <th>Email</th>
                                    <th>Celular</th>
                                    <th class="text-end">Ações</th>
                                </thead>
                                <tbody>
                                    @forelse ($fornecedores as $fornecedor)
                                        <tr>
                                            <td>{{ $fornecedor->nome }}</td>
                                            {{-- Este campo agora exibirá o CNPJ mascarado automaticamente --}}
                                            <td>{{ $fornecedor->cnpj }}</td>
                                            <td>{{ $fornecedor->email }}</td>
                                            <td>{{ $fornecedor->celular }}</td>
                                            <td class="text-end">
                                                <a href="{{ route('fornecedores.edit', $fornecedor->id) }}"
                                                    class="btn btn-warning btn-sm">
                                                    <i class="fa fa-pencil"></i> Editar
                                                </a>
                                                <form action="{{ route('fornecedores.destroy', $fornecedor->id) }}"
                                                    method="POST" class="d-inline"
                                                    onsubmit="return confirm('Tem certeza que deseja excluir?');">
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
                                            <td colspan="5" class="text-center text-muted">Nenhum fornecedor cadastrado.</td>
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