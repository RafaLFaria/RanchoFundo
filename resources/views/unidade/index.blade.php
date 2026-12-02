{{-- Arquivo: resources/views/unidade/index.blade.php (AJUSTADO) --}}

@extends('dashboard')

@section('title', 'Unidades de Medida')

{{-- Adicionando a referência à seção de estilos definida no layout principal --}}
@section('styles')
    {{-- Se houver estilos específicos para esta página, eles podem ser adicionados aqui --}}
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            {{-- Usando a classe .profile-card para manter a consistência visual --}}
            <div class="card profile-card">
                
                {{-- Cabeçalho com título à esquerda e botão à direita --}}
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Unidades de Medida</h4>
                    <a href="{{ route('unidade.create') }}" class="btn btn-primary">
                        <i class="fa fa-plus"></i> Adicionar Nova
                    </a>
                </div>

                <div class="card-body">
                    {{-- Mensagem de sucesso após uma ação --}}
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="text-primary">
                                <th>Nome</th>
                                <th>Sigla</th>
                                <th class="text-end">Ações</th>
                            </thead>
                            <tbody>
                                {{-- Usando @forelse para tratar o caso de não haver dados --}}
                                @forelse ($unidades as $unidade)
                                    <tr>
                                        <td>{{ $unidade->nome }}</td>
                                        <td>{{ $unidade->sigla }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('unidade.edit', $unidade->id) }}" class="btn btn-warning btn-sm">
                                                <i class="fa fa-pencil"></i> Editar
                                            </a>
                                            
                                            <form action="{{ route('unidade.destroy', $unidade->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja deletar? Esta ação não pode ser desfeita.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fa fa-trash"></i> Deletar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    {{-- Mensagem para o "estado vazio" --}}
                                    <tr>
                                        <td colspan="3" class="text-center text-muted">Nenhuma unidade cadastrada.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer">
                    {{-- Espaço para paginação --}}
                    {{-- {{ $unidades->links() }} --}}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection