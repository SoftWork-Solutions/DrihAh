<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ServicoController;
use App\Http\Controllers\ComandaController;
use App\Http\Controllers\Financeiro\CaixaController;
use App\Http\Controllers\Financeiro\DashboardController;
use App\Http\Controllers\Financeiro\PagamentosController;
use App\Http\Controllers\Financeiro\RecebimentosController;
use App\Http\Controllers\Financeiro\RelatoriosController;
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

    Route::group(['prefix' => 'financeiro'], function () {
        Route::get('/', [DashboardController::class, 'index'])->name('financeiro.index');

        Route::controller(CaixaController::class)->prefix('caixa')->group(function () {
            Route::get('/abrir', [CaixaController::class, 'abrirCaixa'])->name('financeiro.abertura_caixa');
            Route::post('/abrir', [CaixaController::class, 'salvarAberturaCaixa'])->name('financeiro.abertura_caixa.store');

            Route::get('/pagamentos', [CaixaController::class, 'pagamentosCaixa'])->name('financeiro.pagamentos_caixa');
            Route::post('/pagamentos', [CaixaController::class, 'salvarPagamentoCaixa'])->name('financeiro.pagamentos_caixa.store');
            Route::get('/fechamento', [CaixaController::class, 'pagamentosCaixa'])->name('financeiro.fechamento_caixa');
        });

        Route::controller(PagamentosController::class)->prefix('pagamentos')->group(function () {
            Route::get('/recorrentes', [PagamentosController::class, 'saidasRecorrentes'])->name('financeiro.saidas_recorrentes');
            Route::post('/recorrentes', [PagamentosController::class, 'salvarSaidaRecorrente'])->name('financeiro.saidas_recorrentes.store');
            Route::get('/recorrentes/{id}/editar', [PagamentosController::class, 'editarSaidaRecorrente'])->name('financeiro.saidas_recorrentes.edit');
            Route::post('/recorrentes/{id}', [PagamentosController::class, 'atualizarSaidaRecorrente'])->name('financeiro.saidas_recorrentes.update');
            Route::get('/gerenciar-pagamentos', [PagamentosController::class, 'gerenciarSaidasRecorrentes'])->name('financeiro.gerenciar_saidas_recorrentes');

            Route::get('/avulso', [PagamentosController::class, 'saidaAvulsa'])->name('financeiro.saida_avulsa');
            Route::post('/avulso', [PagamentosController::class, 'salvarSaidaAvulsa'])->name('financeiro.saida_avulsa.store');
        });

        Route::controller(RecebimentosController::class)->prefix('recebimentos')->group(function () {
            Route::get('/recorrentes', [RecebimentosController::class, 'recebimentosRecorrentes'])->name('financeiro.recebimentos_recorrentes');
            Route::post('/recorrentes', [RecebimentosController::class, 'salvarRecebimentoRecorrente'])->name('financeiro.recebimentos_recorrentes.store');
            Route::get('/recorrentes/{id}/editar', [RecebimentosController::class, 'editarRecebimentoRecorrente'])->name('financeiro.recebimentos_recorrentes.edit');
            Route::post('/recorrentes/{id}', [RecebimentosController::class, 'atualizarRecebimentoRecorrente'])->name('financeiro.recebimentos_recorrentes.update');
            Route::get('/gerenciar-recebimentos', [RecebimentosController::class, 'gerenciarRecebimentosRecorrentes'])->name('financeiro.gerenciar_recebimentos_recorrentes');

            Route::get('/avulso', [RecebimentosController::class, 'entradaAvulsa'])->name('financeiro.entrada_avulsa');
            Route::post('/avulso', [RecebimentosController::class, 'salvarEntradaAvulsa'])->name('financeiro.entrada_avulsa.store');
        });

        Route::controller(RelatoriosController::class)->prefix('relatorios')->group(function () {
            Route::get('/', [RelatoriosController::class, 'relatorios'])->name('financeiro.relatorios');
            Route::get('/dia', [RelatoriosController::class, 'relatorioDia'])->name('financeiro.relatorio_dia');
            Route::get('/semana', [RelatoriosController::class, 'relatorioSemana'])->name('financeiro.relatorio_semana');
            Route::get('/mes', [RelatoriosController::class, 'relatorioMes'])->name('financeiro.relatorio_mes');
            Route::get('/ano', [RelatoriosController::class, 'relatorioAno'])->name('financeiro.relatorio_ano');
            Route::match(['get', 'post'], '/periodo', [RelatoriosController::class, 'relatorioPeriodo'])->name('financeiro.relatorio_periodo');
        });
    });
});
