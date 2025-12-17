<?php

use App\Http\Controllers\ServicoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});


Route::controller(ServicoController::class)->group(function () {
    Route::get('/servicos', [ServicoController::class, 'index'])->name('servicos.index');
    Route::get('/servicos/create', [ServicoController::class, 'create'])->name('servicos.create');
    Route::post('/servicos', [ServicoController::class, 'store'])->name('servicos.store');
    Route::get('/servicos/{id}', [ServicoController::class, 'show'])->name('servicos.show');
    Route::get('/servicos/{id}/edit', [ServicoController::class, 'edit'])->name('servicos.edit');
    Route::post('/servicos/{id}', [ServicoController::class, 'update'])->name('servicos.update');
    Route::get('/servicos/{id}/delete', [ServicoController::class, 'destroy'])->name('servicos.destroy');
});