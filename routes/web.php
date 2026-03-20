<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ServicoController;
use App\Http\Controllers\ComandaController;
use App\Http\Controllers\FinanceiroController;
use App\Http\Controllers\InvoicePdf;
use App\Models\Cliente;
use App\Models\Comanda;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['auth']], function () {
Route::get('/', function () {
    $comandas = Comanda::all();
    return view('home', compact('comandas'));
})->name('home');

Route::get('/dashboard', function () {
    $user = Auth::user();
    $comandas = Comanda::all();
    return view('home', compact('user', 'comandas'));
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


Route::controller(ClienteController::class)->prefix('clientes')->group(function () {
    Route::get('/', [ClienteController::class, 'index'])->name('clientes');
    Route::get('/create', [ClienteController::class, 'create'])->name('clientes.create');
    Route::post('/', [ClienteController::class, 'store'])->name('clientes.store');
    Route::get('/{id}', [ClienteController::class, 'show'])->name('clientes.show');
    Route::get('/{id}/edit', [ClienteController::class, 'edit'])->name('clientes.edit');
    Route::post('/{id}', [ClienteController::class, 'update'])->name('clientes.update');
    Route::get('/{id}/delete', [ClienteController::class, 'destroy'])->name('clientes.destroy');
});

Route::controller(ComandaController::class)->prefix('comandas')->group(function () {
    Route::get('/', [ComandaController::class, 'index'])->name('comandas');
    Route::get('/entregues', [ComandaController::class, 'entregues'])->name('comandas.entregues');
    Route::get('/canceladas', [ComandaController::class, 'canceladas'])->name('comandas.canceladas');
    Route::get('/create', [ComandaController::class, 'create'])->name('comandas.create');
    Route::post('/', [ComandaController::class, 'store'])->name('comandas.store');
    Route::get('/{id}/edit', [ComandaController::class, 'edit'])->name('comandas.edit');
    Route::post('/{id}', [ComandaController::class, 'update'])->name('comandas.update');
    Route::get('/{id}/destroy', [ComandaController::class, 'destroy'])->name('comandas.destroy');
});

Route::controller(InvoicePdf::class)->prefix('pdf')->group(function () {
    Route::get('/{id}', 'generate')->name('invoices.generate');
});

Route::controller(FinanceiroController::class)->group(function () {
    Route::get('/financeiro', [FinanceiroController::class, 'index'])->name('financeiro.index');

    Route::get('/financeiro/abrir-caixa', [FinanceiroController::class, 'abrirCaixa'])->name('financeiro.abertura_caixa');
    Route::post('/financeiro/abrir-caixa', [FinanceiroController::class, 'salvarAberturaCaixa'])->name('financeiro.abertura_caixa.store');

    Route::get('/financeiro/contas-pagar', [FinanceiroController::class, 'contasPagar'])->name('financeiro.contas_pagar');
    Route::post('/financeiro/contas-pagar', [FinanceiroController::class, 'salvarContaPagar'])->name('financeiro.contas_pagar.store');
    Route::get('/financeiro/contas-pagar/{id}/editar', [FinanceiroController::class, 'editarContaPagar'])->name('financeiro.contas_pagar.edit');
    Route::post('/financeiro/contas-pagar/{id}', [FinanceiroController::class, 'atualizarContaPagar'])->name('financeiro.contas_pagar.update');
    Route::get('/financeiro/gerenciar-pagamentos', [FinanceiroController::class, 'gerenciarPagamentos'])->name('financeiro.gerenciar_pagamentos');

    Route::get('/financeiro/pagamento-avulso', [FinanceiroController::class, 'pagamentoAvulso'])->name('financeiro.pagamento_avulso');
    Route::post('/financeiro/pagamento-avulso', [FinanceiroController::class, 'salvarPagamentoAvulso'])->name('financeiro.pagamento_avulso.store');

    Route::get('/financeiro/contas-receber', [FinanceiroController::class, 'contasReceber'])->name('financeiro.contas_receber');
    Route::post('/financeiro/contas-receber', [FinanceiroController::class, 'salvarContaReceber'])->name('financeiro.contas_receber.store');
    Route::get('/financeiro/contas-receber/{id}/editar', [FinanceiroController::class, 'editarContaReceber'])->name('financeiro.contas_receber.edit');
    Route::post('/financeiro/contas-receber/{id}', [FinanceiroController::class, 'atualizarContaReceber'])->name('financeiro.contas_receber.update');
    Route::get('/financeiro/gerenciar-recebimentos', [FinanceiroController::class, 'gerenciarRecebimentos'])->name('financeiro.gerenciar_recebimentos');

    Route::get('/financeiro/recebimento-avulso', [FinanceiroController::class, 'recebimentoAvulso'])->name('financeiro.recebimento_avulso');
    Route::post('/financeiro/recebimento-avulso', [FinanceiroController::class, 'salvarRecebimentoAvulso'])->name('financeiro.recebimento_avulso.store');

    Route::get('/financeiro/pagamentos-caixa', [FinanceiroController::class, 'pagamentosCaixa'])->name('financeiro.pagamentos_caixa');
    Route::post('/financeiro/pagamentos-caixa', [FinanceiroController::class, 'salvarPagamentoCaixa'])->name('financeiro.pagamentos_caixa.store');
    Route::get('/financeiro/fechamento-caixa', [FinanceiroController::class, 'pagamentosCaixa'])->name('financeiro.fechamento_caixa');

    Route::get('/financeiro/relatorios', [FinanceiroController::class, 'relatorios'])->name('financeiro.relatorios');
    Route::get('/financeiro/relatorio-dia', [FinanceiroController::class, 'relatorioDia'])->name('financeiro.relatorio_dia');
    Route::get('/financeiro/relatorio-semana', [FinanceiroController::class, 'relatorioSemana'])->name('financeiro.relatorio_semana');
    Route::get('/financeiro/relatorio-mes', [FinanceiroController::class, 'relatorioMes'])->name('financeiro.relatorio_mes');
    Route::get('/financeiro/relatorio-ano', [FinanceiroController::class, 'relatorioAno'])->name('financeiro.relatorio_ano');
    Route::match(['get','post'], '/financeiro/relatorio-periodo', [FinanceiroController::class, 'relatorioPeriodo'])->name('financeiro.relatorio_periodo');

});

});