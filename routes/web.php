<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ServicoController;
use App\Models\Cliente;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $user = Auth::user();
    return view('home', compact('user'));
})->name('home');

Route::get('/dashboard', function () {
     $user = Auth::user();
    return view('home', compact('user'));
})->name('dashboard');

Route::controller(ServicoController::class)->group(function () {
    Route::get('/servicos', [ServicoController::class, 'index'])->name('servicos.index');
    Route::get('/servicos/create', [ServicoController::class, 'create'])->name('servicos.create');
    Route::post('/servicos', [ServicoController::class, 'store'])->name('servicos.store');
    Route::get('/servicos/{id}', [ServicoController::class, 'show'])->name('servicos.show');
    Route::get('/servicos/{id}/edit', [ServicoController::class, 'edit'])->name('servicos.edit');
    Route::post('/servicos/{id}', [ServicoController::class, 'update'])->name('servicos.update');
    Route::get('/servicos/{id}/delete', [ServicoController::class, 'destroy'])->name('servicos.destroy');
});


Route::controller(ClienteController::class)->prefix('clientes')->group(function(){
    Route::get('/', [ClienteController::class, 'index'])->name('clientes');
    Route::get('/create', [ClienteController::class, 'create'])->name('clientes.create');
    Route::post('/', [ClienteController::class, 'store'])->name('clientes.store');
    Route::get('/{id}', [ClienteController::class, 'show'])->name('clientes.show');
    Route::get('/{id}/edit', [ClienteController::class, 'edit'])->name('clientes.edit');
    Route::post('/{id}', [ClienteController::class, 'update'])->name('clientes.update');
    Route::get('/{id}/delete', [ClienteController::class, 'destroy'])->name('clientes.destroy');
});