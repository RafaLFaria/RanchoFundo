<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\StoreBaixaRequest;
use App\Http\Requests\Api\StoreCompraRequest;
use App\Models\Baixa;
use App\Models\Compra;
use App\Models\Estoque;
use App\Models\Movimentacao;
use Illuminate\Support\Facades\DB;
use Exception;

class EstoqueApiController extends Controller
{
    /**
     * Registra a compra de um novo item e atualiza o estoque.
     *
     * @param  \App\Http\Requests\Api\StoreCompraRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function comprar(StoreCompraRequest $request)
    {
        // A validação já foi feita pelo StoreCompraRequest
        $dadosValidados = $request->validated();

        DB::beginTransaction();
        try {
            //  Criar a linha na tabela `compra`
            $compra = Compra::create($dadosValidados);

            // Buscar ou criar o registro do estoque
            $estoque = Estoque::firstOrCreate(
                ['produto_id' => $dadosValidados['produto_id']],
                ['quantidade' => 0, 'valor' => 0]
            );

            // Atualizar o valor médio e a quantidade do estoque
            $novaQuantidade = $estoque->quantidade + $dadosValidados['quantidade'];
            if ($novaQuantidade > 0) {
                 $estoque->valor = (($estoque->quantidade * $estoque->valor) + ($dadosValidados['quantidade'] * $dadosValidados['valor'])) / $novaQuantidade;
            }
            $estoque->quantidade = $novaQuantidade;
            $estoque->save();

            //  Criar a linha na tabela `movimentacao`
            Movimentacao::create([
                'quantidade' => $dadosValidados['quantidade'],
                'valor' => $dadosValidados['valor'],
                'data' => now(),
                'tipo' => 1, // 'entrada'
                'estoque_id' => $estoque->id,
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Compra registrada com sucesso!',
                'data' => $compra
            ], 201); // 201 Created

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Erro ao registrar compra.',
                'error' => $e->getMessage()
            ], 500); // 500 Internal Server Error
        }
    }

    /**
     * Registra a baixa de um item do estoque.
     *
     * @param  \App\Http\Requests\Api\StoreBaixaRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function baixar(StoreBaixaRequest $request)
    {
        // A validação já foi feita pelo StoreBaixaRequest
        $dadosValidados = $request->validated();

        DB::beginTransaction();
        try {
            //  Buscar o estoque do produto
            $estoque = Estoque::where('produto_id', $dadosValidados['produto_id'])->first();

            // Validação de negócio: verificar se há estoque suficiente
            if (!$estoque || $estoque->quantidade < $dadosValidados['quantidade']) {
                DB::rollBack(); // Importante reverter a transação antes de sair
                return response()->json(['message' => 'Estoque insuficiente para realizar a baixa.'], 422); // 422 Unprocessable Entity
            }

            //  Calcular valor da baixa e criar o registro
            $valorUnitario = $estoque->valor;
            $valorTotalBaixa = $valorUnitario * $dadosValidados['quantidade'];

            $baixa = Baixa::create([
                'produto_id' => $dadosValidados['produto_id'],
                'quantidade' => $dadosValidados['quantidade'],
                'valor' => $valorTotalBaixa,
                'data' => now(),
            ]);

            // Atualizar o estoque
            $estoque->quantidade -= $dadosValidados['quantidade'];
            // O valor unitário do estoque não muda na baixa
            $estoque->save();

            //  Registrar a movimentação de saída
            Movimentacao::create([
                'quantidade' => $dadosValidados['quantidade'],
                'valor' => $valorTotalBaixa,
                'data' => now(),
                'tipo' => 2, // 'saida'
                'estoque_id' => $estoque->id,
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Baixa registrada com sucesso!',
                'data' => $baixa
            ], 201); // 201 Created

        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Erro ao registrar baixa.',
                'error' => $e->getMessage()
            ], 500); // 500 Internal Server Error
        }
    }
}
