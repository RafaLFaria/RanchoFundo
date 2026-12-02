<?php

use App\Http\Controllers\Api\ApiController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\EstoqueApiController;
use App\Http\Controllers\Api\ProfileApiController;
use Illuminate\Support\Facades\Route;


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/prepare-web-login', [AuthController::class, 'prepareWebLogin']);

    Route::get('/profile', [ProfileApiController::class, 'profile']);
    Route::post('/profile', [ProfileApiController::class, 'update']); 
    Route::post('/profile/password', [ProfileApiController::class, 'updatePassword']); 
    Route::delete('/profile', [ProfileApiController::class, 'destroy']); 
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::get('/produtos', [ApiController::class, 'getProdutos']);
Route::post('/produtos', [ApiController::class, 'storeProduto']);
Route::put('/produtos/{id}', [ApiController::class, 'updateProduto']);
Route::delete('/produtos/{id}', [ApiController::class, 'destroyProduto']);

// Rotas para Fornecedores
Route::get('/fornecedores', [ApiController::class, 'getFornecedores']);
Route::post('/fornecedores', [ApiController::class, 'storeFornecedor']);
Route::put('/fornecedores/{id}', [ApiController::class, 'updateFornecedor']);
Route::delete('/fornecedores/{id}', [ApiController::class, 'destroyFornecedor']);

Route::get('/relatorio', [ApiController::class, 'getRelatorio']);
Route::get('/funcionarios', [ApiController::class, 'getFuncionarios']);
Route::get('/unidades', [ApiController::class, 'getUnidades']);

Route::post('/comprar', [EstoqueApiController::class, 'comprar']);
Route::post('/baixar', [EstoqueApiController::class, 'baixar']);


Route::post('/login', [AuthController::class, 'login']);