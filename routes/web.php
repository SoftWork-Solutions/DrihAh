<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ServicoController;
use App\Http\Controllers\ComandaController;
use App\Http\Controllers\Financeiro\CaixaController;
use App\Http\Controllers\Financeiro\DashboardController;
use App\Http\Controllers\Financeiro\PagamentosController;
use App\Http\Controllers\Financeiro\RecebimentosController;
use App\Http\Controllers\Financeiro\RelatoriosController;
use App\Http\Controllers\Financeiro\SaidaRecorrenteController;
use App\Http\Controllers\Financeiro\RecebimentoRecorrenteController;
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
        Route::get('/servicos', [ServicoController::class, 'index'])->name('servicos.index')->middleware('permission:ver-servicos');
        Route::get('/servicos/create', [ServicoController::class, 'create'])->name('servicos.create')->middleware('permission:criar-servicos');
        Route::post('/servicos', [ServicoController::class, 'store'])->name('servicos.store')->middleware('permission:criar-servicos');
        Route::get('/servicos/{id}', [ServicoController::class, 'show'])->name('servicos.show')->middleware('permission:ver-servicos');
        Route::get('/servicos/{id}/edit', [ServicoController::class, 'edit'])->name('servicos.edit')->middleware('permission:editar-servicos');
        Route::post('/servicos/{id}', [ServicoController::class, 'update'])->name('servicos.update')->middleware('permission:editar-servicos');
        Route::get('/servicos/{id}/delete', [ServicoController::class, 'destroy'])->name('servicos.destroy')->middleware('permission:excluir-servicos');
    });


    Route::controller(ClienteController::class)->prefix('clientes')->group(function () {
        Route::get('/', [ClienteController::class, 'index'])->name('clientes')->middleware('permission:ver-clientes');
        Route::get('/create', [ClienteController::class, 'create'])->name('clientes.create')->middleware('permission:criar-clientes');
        Route::post('/', [ClienteController::class, 'store'])->name('clientes.store')->middleware('permission:criar-clientes');
        Route::get('/{id}', [ClienteController::class, 'show'])->name('clientes.show')->middleware('permission:ver-clientes');
        Route::get('/{id}/edit', [ClienteController::class, 'edit'])->name('clientes.edit')->middleware('permission:editar-clientes');
        Route::post('/{id}', [ClienteController::class, 'update'])->name('clientes.update')->middleware('permission:editar-clientes');
        Route::get('/{id}/delete', [ClienteController::class, 'destroy'])->name('clientes.destroy')->middleware('permission:excluir-clientes');
    });

    Route::controller(ComandaController::class)->prefix('comandas')->group(function () {
        Route::get('/', [ComandaController::class, 'index'])->name('comandas')->middleware('permission:ver-os');
        Route::get('/entregues', [ComandaController::class, 'entregues'])->name('comandas.entregues')->middleware('permission:ver-os');
        Route::get('/canceladas', [ComandaController::class, 'canceladas'])->name('comandas.canceladas')->middleware('permission:ver-os');
        Route::get('/create', [ComandaController::class, 'create'])->name('comandas.create')->middleware('permission:criar-os');
        Route::post('/', [ComandaController::class, 'store'])->name('comandas.store')->middleware('permission:criar-os');
        Route::get('/{id}/edit', [ComandaController::class, 'edit'])->name('comandas.edit')->middleware('permission:editar-os');
        Route::post('/{id}', [ComandaController::class, 'update'])->name('comandas.update')->middleware('permission:editar-os');
        Route::get('/{id}/destroy', [ComandaController::class, 'destroy'])->name('comandas.destroy')->middleware('permission:excluir-os');
    });

    Route::controller(InvoicePdf::class)->prefix('pdf')->group(function () {
        Route::get('/{id}', 'generate')->name('invoices.generate')->middleware('permission:ver-os');
    });

    Route::group(['prefix' => 'financeiro'], function () {
        Route::get('/', [DashboardController::class, 'index'])->name('financeiro.index')->middleware('permission:ver-orcamentos');

        Route::controller(CaixaController::class)->prefix('caixa')->group(function () {
            Route::get('/abrir', [CaixaController::class, 'abrirCaixa'])->name('financeiro.abertura_caixa')->middleware('permission:ver-orcamentos');
            Route::post('/abrir', [CaixaController::class, 'salvarAberturaCaixa'])->name('financeiro.abertura_caixa.store')->middleware('permission:criar-orcamentos');

            Route::get('/pagamentos', [CaixaController::class, 'pagamentosCaixa'])->name('financeiro.pagamentos_caixa')->middleware('permission:ver-orcamentos');
            Route::post('/pagamentos', [CaixaController::class, 'salvarPagamentoCaixa'])->name('financeiro.pagamentos_caixa.store')->middleware('permission:editar-orcamentos');
            Route::get('/fechamento', [CaixaController::class, 'pagamentosCaixa'])->name('financeiro.fechamento_caixa')->middleware('permission:ver-orcamentos');
        });

        Route::controller(PagamentosController::class)->prefix('pagamentos')->group(function () {
            Route::get('/avulso', [PagamentosController::class, 'saidaAvulsa'])->name('financeiro.saida_avulsa')->middleware('permission:ver-orcamentos');
            Route::post('/avulso', [PagamentosController::class, 'salvarSaidaAvulsa'])->name('financeiro.saida_avulsa.store')->middleware('permission:criar-orcamentos');
        });

        Route::controller(SaidaRecorrenteController::class)->prefix('saidas-recorrentes')->group(function () {
            Route::get('/', 'index')->name('financeiro.saidas_recorrentes.index')->middleware('permission:ver-orcamentos');
            Route::get('/create', 'create')->name('financeiro.saidas_recorrentes.create')->middleware('permission:criar-orcamentos');
            Route::post('/', 'store')->name('financeiro.saidas_recorrentes.store')->middleware('permission:criar-orcamentos');
            Route::get('/{saidas_recorrente}', 'show')->name('financeiro.saidas_recorrentes.show')->middleware('permission:ver-orcamentos');
            Route::get('/{saidas_recorrente}/edit', 'edit')->name('financeiro.saidas_recorrentes.edit')->middleware('permission:editar-orcamentos');
            Route::match(['put', 'patch'], '/{saidas_recorrente}', 'update')->name('financeiro.saidas_recorrentes.update')->middleware('permission:editar-orcamentos');
            Route::delete('/{saidas_recorrente}', 'destroy')->name('financeiro.saidas_recorrentes.destroy')->middleware('permission:excluir-orcamentos');
        });

        Route::controller(RecebimentoRecorrenteController::class)->prefix('recebimentos-recorrentes')->group(function () {
            Route::get('/', 'index')->name('financeiro.recebimentos_recorrentes.index')->middleware('permission:ver-orcamentos');
            Route::get('/create', 'create')->name('financeiro.recebimentos_recorrentes.create')->middleware('permission:criar-orcamentos');
            Route::post('/', 'store')->name('financeiro.recebimentos_recorrentes.store')->middleware('permission:criar-orcamentos');
            Route::get('/{recebimentos_recorrente}', 'show')->name('financeiro.recebimentos_recorrentes.show')->middleware('permission:ver-orcamentos');
            Route::get('/{recebimentos_recorrente}/edit', 'edit')->name('financeiro.recebimentos_recorrentes.edit')->middleware('permission:editar-orcamentos');
            Route::match(['put', 'patch'], '/{recebimentos_recorrente}', 'update')->name('financeiro.recebimentos_recorrentes.update')->middleware('permission:editar-orcamentos');
            Route::delete('/{recebimentos_recorrente}', 'destroy')->name('financeiro.recebimentos_recorrentes.destroy')->middleware('permission:excluir-orcamentos');
        });

        Route::controller(RecebimentosController::class)->prefix('recebimentos')->group(function () {
            Route::get('/avulso', [RecebimentosController::class, 'entradaAvulsa'])->name('financeiro.entrada_avulsa')->middleware('permission:ver-orcamentos');
            Route::post('/avulso', [RecebimentosController::class, 'salvarEntradaAvulsa'])->name('financeiro.entrada_avulsa.store')->middleware('permission:criar-orcamentos');
        });

        Route::controller(RelatoriosController::class)->prefix('relatorios')->group(function () {
            Route::get('/', [RelatoriosController::class, 'relatorios'])->name('financeiro.relatorios')->middleware('permission:ver-orcamentos');
            Route::get('/dia', [RelatoriosController::class, 'relatorioDia'])->name('financeiro.relatorio_dia')->middleware('permission:ver-orcamentos');
            Route::get('/semana', [RelatoriosController::class, 'relatorioSemana'])->name('financeiro.relatorio_semana')->middleware('permission:ver-orcamentos');
            Route::get('/mes', [RelatoriosController::class, 'relatorioMes'])->name('financeiro.relatorio_mes')->middleware('permission:ver-orcamentos');
            Route::get('/ano', [RelatoriosController::class, 'relatorioAno'])->name('financeiro.relatorio_ano')->middleware('permission:ver-orcamentos');
            Route::match(['get', 'post'], '/periodo', [RelatoriosController::class, 'relatorioPeriodo'])->name('financeiro.relatorio_periodo')->middleware('permission:ver-orcamentos');
        });
    });
});
