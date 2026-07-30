<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PessoaController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\AlunoController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// ===== Rotas de Pessoas =====
Route::get('/pessoas', [PessoaController::class, 'index']);
Route::post('/pessoas', [PessoaController::class, 'store']);
Route::delete('/pessoas/{id}', [PessoaController::class, 'destroy']);

// ===== Rotas de Produtos =====

// GET - lista todos os produtos
Route::get('/produtos', [ProdutoController::class, 'index']);

// POST - cadastra um novo produto
Route::post('/produtos', [ProdutoController::class, 'store']);

// DELETE - exclui um produto pelo ID
Route::delete('/produtos/{id}', [ProdutoController::class, 'destroy']);

// ===== Rotas de Alunos =====

// GET - lista todos os alunos
Route::get('/alunos', [AlunoController::class, 'index']);

// POST - cadastra um novo aluno
Route::post('/alunos', [AlunoController::class, 'store']);

// DELETE - exclui um aluno pelo ID
Route::delete('/alunos/{id}', [AlunoController::class, 'destroy']);