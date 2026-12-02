<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produto;
use App\Models\Fornecedor;
use App\Models\Movimentacao;
use App\Models\User;
use Auth;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    //Produtos
    public function getProdutos()
    {
        $produtos = Produto::with('estoque', 'unidade')->get();

        return response()->json([
            'success' => true,
            'data' => $produtos
        ], 200);
    }


    public function storeProduto(Request $request)
    {
        $validatedData = $request->validate([
            'nome' => 'required|string|max:45',
            'descricao' => 'string|max:60|nullable',
            'cod_barras' => 'string|max:45|nullable',
            'unidade_id' => 'required|integer|exists:unidade,id',
        ]);

        $produto = Produto::create($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Produto criado com sucesso!',
            'data' => $produto
        ], 201); // 201 Created
    }

    public function updateProduto(Request $request, $id)
    {
        $produto = Produto::find($id);
        if (!$produto) {
            return response()->json(['success' => false, 'message' => 'Produto não encontrado.'], 404);
        }

        $validatedData = $request->validate([
            'nome' => 'required|string|max:45',
            'descricao' => 'string|max:60|nullable',
            'cod_barras' => 'string|max:45|nullable',
            'unidade_id' => 'required|integer|exists:unidade,id',
        ]);

        $produto->update($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Produto atualizado com sucesso!',
            'data' => $produto
        ], 200);
    }

    public function destroyProduto($id)
    {
        $produto = Produto::find($id);
        if (!$produto) {
            return response()->json(['success' => false, 'message' => 'Produto não encontrado.'], 404);
        }

        if ($produto->estoque && $produto->estoque->quantidade > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Não é possível excluir um produto que possui estoque.'
            ], 409);
        }

        $produto->delete();

        return response()->json([
            'success' => true,
            'message' => 'Produto deletado com sucesso!'
        ], 200);
    }

    //Relatorios
    public function getRelatorio(Request $request)
    {
        $query = Movimentacao::query();

        if ($request->filled('search')) {
            $query->whereHas('estoque.produto', function ($q) use ($request) {
                $q->where('nome', 'like', '%' . $request->search . '%');
            });
        }

        // Filtro por tipo de movimentação
        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        // Filtro por data de início
        if ($request->filled('data_inicio')) {
            $query->whereDate('data', '>=', $request->data_inicio);
        }

        // Filtro por data de fim
        if ($request->filled('data_fim')) {
            $query->whereDate('data', '<=', $request->data_fim);
        }

        // Ordenação
        if ($request->filled('ordenar_por')) {
            $ordenarPor = $request->ordenar_por;
            switch ($ordenarPor) {
                case 'data_asc':
                    $query->orderBy('data', 'asc');
                    break;
                case 'data_desc':
                    $query->orderBy('data', 'desc');
                    break;
                // Outros casos de ordenação...
            }
        } else {
            // Ordenação padrão se nenhuma for especificada
            $query->orderBy('data', 'desc');
        }

        // Carrega relacionamentos e executa a consulta
        $movimentacoes = $query->with(['estoque.produto.unidade'])->get();

        // Retorna os dados como JSON para o Flutter
        return response()->json([
            'success' => true,
            'data' => $movimentacoes
        ], 200);
    }



    //Fornecedores
    public function getFornecedores()
    {
        $fornecedores = Fornecedor::all();

        $data = $fornecedores->map(function ($fornecedor) {
            return [
                'id' => $fornecedor->id,
                'nome' => $fornecedor->nome,
                'email' => $fornecedor->email,
                'celular' => $fornecedor->celular,
                'cnpj' => $fornecedor->getRawOriginal('cnpj'),
                'created_at' => $fornecedor->created_at,
                'updated_at' => $fornecedor->updated_at,
            ];
        });

        // Retorna os dados customizados como JSON
        return response()->json([
            'success' => true,
            'data' => $data
        ], 200);
    }

    public function storeFornecedor(Request $request)
    {
        $validatedData = $request->validate([
            'nome' => 'required|string|max:45',
            'cnpj' => 'required|string|digits:14',
            'email' => 'required|email|max:45',
            'celular' => 'required|string|digits:11',
        ]);

        $fornecedor = Fornecedor::create($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Fornecedor criado com sucesso!',
            'data' => $fornecedor
        ], 201);
    }

    public function updateFornecedor(Request $request, $id)
    {
        $fornecedor = Fornecedor::find($id);
        if (!$fornecedor) {
            return response()->json(['success' => false, 'message' => 'Fornecedor não encontrado.'], 404);
        }

        $validatedData = $request->validate([
            'nome' => 'required|string|max:45',
            'cnpj' => 'required|string|digits:45',
            'email' => 'required|email|max:45',
            'celular' => 'required|string|digits:11',
        ]);

        $fornecedor->update($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Fornecedor atualizado com sucesso!',
            'data' => $fornecedor
        ], 200);
    }

    public function destroyFornecedor($id)
    {
        $fornecedor = Fornecedor::find($id);
        if (!$fornecedor) {
            return response()->json(['success' => false, 'message' => 'Fornecedor não encontrado.'], 404);
        }

        $fornecedor->delete();

        return response()->json([
            'success' => true,
            'message' => 'Fornecedor deletado com sucesso!'
        ], 200);
    }


    //Unidades
    public function getUnidades()
    {
        $unidades = \App\Models\Unidade::all();
        return response()->json([
            'success' => true,
            'data' => $unidades
        ], 200);
    }

    //Funcionarios
    public function getFuncionarios()
    {
        $funcionarios = User::all();

        // Retorna os dados como JSON
        return response()->json([
            'success' => true,
            'data' => $funcionarios
        ], 200);
    }

}
