<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HistoricoController;
use App\Http\Controllers\MovimentacaoController;
use App\Http\Controllers\FerramentasController;
use Illuminate\Support\Facades\Route;

// Rota principal redireciona para ferramentas
Route::get('/', function () {
    return redirect()->route('ferramentas.index');
});

// Rotas de autenticação
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Rotas protegidas
Route::middleware('auth:usuarios')->group(function () {

    // ferramentas
    Route::get('/ferramentas', [FerramentasController::class, 'index'])->name('ferramentas.index');
    Route::post('/ferramentas', [FerramentasController::class, 'store'])->name('ferramentas.store');
    Route::get('/ferramentas/{ferramenta}/edit', [FerramentasController::class, 'edit'])->name('ferramentas.edit');
    Route::put('/ferramentas/{ferramenta}', [FerramentasController::class, 'update'])->name('ferramentas.update');
    Route::delete('/ferramentas/{ferramenta}', [FerramentasController::class, 'destroy'])->name('ferramentas.destroy');

    // Movimentações
    Route::get('/movimentacoes', [MovimentacaoController::class, 'index'])->name('movimentacoes.index');
    Route::post('/movimentacoes', [MovimentacaoController::class, 'store'])->name('movimentacoes.store');

    // Histórico
    Route::get('/historico', [HistoricoController::class, 'index'])->name('historico.index');

    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

});

