<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TransactionController;

// Redireciona a página inicial para o login
Route::get('/', function () {
    return redirect()->route('login');
});

// Rotas de Autenticação (Usando o SEU AuthController)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rotas Protegidas (Só acessa se estiver logado)
Route::middleware(['auth'])->group(function () {
    Route::resource('transactions', TransactionController::class);
});