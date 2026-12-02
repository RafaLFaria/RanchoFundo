{{-- Arquivo: resources/views/funcionarios/index.blade.php (AJUSTADO) --}}

@extends('dashboard')

@section('title', 'Gerenciar Funcionários')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card profile-card">
                
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Funcionários Cadastrados</h4>
                    <a href="{{ route('funcionarios.create') }}" class="btn btn-primary">
                        <i class="fa fa-plus"></i> Adicionar Funcionário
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
                                <th>Email</th>
                                <th class="text-end">Ações</th>
                            </thead>
                            <tbody>
                                @forelse ($funcionarios as $funcionario)
                                    <tr>
                                        <td>{{ $funcionario->name }}</td>
                                        <td>{{ $funcionario->email }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('funcionarios.edit', $funcionario->id) }}" class="btn btn-warning btn-sm">
                                                <i class="fa fa-pencil"></i> Editar
                                            </a>
                                            
                                            <form action="{{ route('funcionarios.destroy', $funcionario->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este funcionário?');">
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
                                        <td colspan="3" class="text-center text-muted">Nenhum funcionário cadastrado.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer">
                    {{-- Espaço para os links de paginação, se houver --}}
                    {{-- {{ $funcionarios->links() }} --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection