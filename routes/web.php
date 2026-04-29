<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ServicoController;
use App\Http\Controllers\ComandaController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\Admin\PostmarkController;
use App\Http\Controllers\Admin\RoleManagementController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\HistoricoManagementController;
use App\Http\Controllers\Admin\PermissionManagementController;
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
    Route::get('/nao-autorizado', function () {
        $user = Auth::user();

        if (! $user instanceof \App\Models\User) {
            return redirect()->route('home');
        }

        if ($user->getAllPermissions()->isNotEmpty()) {
            return redirect()->route('home');
        }

        return view('auth.nao-autorizado');
    })->name('nao-autorizado');

    Route::group(['middleware' => ['authorized-user']], function () {
        Route::get('/', function () {
            $user = Auth::user();

            if (! $user instanceof \App\Models\User) {
                abort(404);
            }

            abort_unless($user?->hasPermissionTo('ver-os'), 404);

            $comandas = Comanda::all();

            return view('home', compact('comandas'));
        })->name('home');

        Route::get('/dashboard', function () {
            $user = Auth::user();

            if (! $user instanceof \App\Models\User) {
                abort(404);
            }

            abort_unless($user->hasPermissionTo('ver-os'), 404);

            $comandas = Comanda::all();

            return view('home', compact('user', 'comandas'));
        })->name('dashboard');

        Route::get('/meu-perfil', [UserProfileController::class, 'edit'])->name('perfil.edit');
        Route::post('/meu-perfil', [UserProfileController::class, 'update'])->middleware('throttle:profile-update')->name('perfil.update');
        Route::post('/meu-perfil/remover-foto', [UserProfileController::class, 'destroyPhoto'])->middleware('throttle:profile-update')->name('perfil.photo.destroy');

        Route::prefix('admin')->middleware(['role:admin|super-admin', 'throttle:admin-actions'])->group(function () {
            Route::get('/', function () {
                return view('admin.index');
            })->name('admin.index');

            Route::get('/historicos', [HistoricoManagementController::class, 'index'])->name('admin.historicos.index');

            Route::get('/users', [UserManagementController::class, 'index'])->name('admin.users.index')->middleware('permission:ver-usuarios');
            Route::get('/users/create', [UserManagementController::class, 'create'])->name('admin.users.create')->middleware('permission:criar-usuarios');
            Route::post('/users', [UserManagementController::class, 'store'])->name('admin.users.store')->middleware('permission:criar-usuarios');
            Route::get('/users/{id}/edit', [UserManagementController::class, 'edit'])->name('admin.users.edit')->middleware('permission:editar-usuarios');
            Route::post('/users/{id}', [UserManagementController::class, 'update'])->name('admin.users.update')->middleware('permission:editar-usuarios');
            Route::post('/users/{id}/delete', [UserManagementController::class, 'destroy'])->name('admin.users.destroy')->middleware('permission:excluir-usuarios');

            Route::prefix('postmark')->middleware('role:super-admin')->group(function () {
                Route::get('/', [PostmarkController::class, 'index'])->name('admin.postmark.index');
                Route::post('/send-test', [PostmarkController::class, 'sendTest'])->name('admin.postmark.send-test');
            });

            Route::prefix('roles')->middleware(['role:super-admin', 'permission:ver-roles'])->group(function () {
                Route::get('/', [RoleManagementController::class, 'index'])->name('admin.roles.index');
                Route::get('/create', [RoleManagementController::class, 'create'])->name('admin.roles.create')->middleware('permission:criar-roles');
                Route::post('/', [RoleManagementController::class, 'store'])->name('admin.roles.store')->middleware('permission:criar-roles');
                Route::get('/{id}/edit', [RoleManagementController::class, 'edit'])->name('admin.roles.edit')->middleware('permission:editar-roles');
                Route::post('/{id}', [RoleManagementController::class, 'update'])->name('admin.roles.update')->middleware('permission:editar-roles');
                Route::post('/{id}/delete', [RoleManagementController::class, 'destroy'])->name('admin.roles.destroy')->middleware('permission:excluir-roles');
            });

            Route::prefix('permissions')->middleware('role:super-admin')->group(function () {
                Route::get('/', [PermissionManagementController::class, 'index'])->name('admin.permissions.index');
                Route::get('/create', [PermissionManagementController::class, 'create'])->name('admin.permissions.create');
                Route::post('/', [PermissionManagementController::class, 'store'])->name('admin.permissions.store');
                Route::get('/{id}/edit', [PermissionManagementController::class, 'edit'])->name('admin.permissions.edit');
                Route::post('/{id}', [PermissionManagementController::class, 'update'])->name('admin.permissions.update');
                Route::post('/{id}/delete', [PermissionManagementController::class, 'destroy'])->name('admin.permissions.destroy');
            });
        });

        Route::controller(ServicoController::class)->group(function () {
            Route::get('/servicos', [ServicoController::class, 'index'])->name('servicos.index')->middleware('permission:ver-servicos');
            Route::get('/servicos/create', [ServicoController::class, 'create'])->name('servicos.create')->middleware('permission:criar-servicos');
            Route::post('/servicos', [ServicoController::class, 'store'])->name('servicos.store')->middleware('permission:criar-servicos');
            Route::get('/servicos/{id}', [ServicoController::class, 'show'])->name('servicos.show')->middleware('permission:ver-servicos');
            Route::get('/servicos/{id}/edit', [ServicoController::class, 'edit'])->name('servicos.edit')->middleware('permission:editar-servicos');
            Route::post('/servicos/{id}', [ServicoController::class, 'update'])->name('servicos.update')->middleware('permission:editar-servicos');
            Route::post('/servicos/{id}/delete', [ServicoController::class, 'destroy'])->name('servicos.destroy')->middleware('permission:excluir-servicos');
        });


        Route::controller(ClienteController::class)->prefix('clientes')->group(function () {
            Route::get('/', [ClienteController::class, 'index'])->name('clientes')->middleware('permission:ver-clientes');
            Route::get('/create', [ClienteController::class, 'create'])->name('clientes.create')->middleware('permission:criar-clientes');
            Route::post('/', [ClienteController::class, 'store'])->name('clientes.store')->middleware('permission:criar-clientes');
            Route::get('/{id}', [ClienteController::class, 'show'])->name('clientes.show')->middleware('permission:ver-clientes');
            Route::get('/{id}/edit', [ClienteController::class, 'edit'])->name('clientes.edit')->middleware('permission:editar-clientes');
            Route::post('/{id}', [ClienteController::class, 'update'])->name('clientes.update')->middleware('permission:editar-clientes');
            Route::post('/{id}/delete', [ClienteController::class, 'destroy'])->name('clientes.destroy')->middleware('permission:excluir-clientes');
        });

        Route::controller(ComandaController::class)->prefix('comandas')->group(function () {
            Route::get('/', [ComandaController::class, 'index'])->name('comandas')->middleware('permission:ver-os');
            Route::get('/entregues', [ComandaController::class, 'entregues'])->name('comandas.entregues')->middleware('permission:ver-os');
            Route::get('/canceladas', [ComandaController::class, 'canceladas'])->name('comandas.canceladas')->middleware('permission:ver-os');
            Route::get('/create', [ComandaController::class, 'create'])->name('comandas.create')->middleware('permission:criar-os');
            Route::post('/', [ComandaController::class, 'store'])->name('comandas.store')->middleware('permission:criar-os');
            Route::get('/{id}/edit', [ComandaController::class, 'edit'])->name('comandas.edit')->middleware('permission:editar-os');
            Route::post('/{id}', [ComandaController::class, 'update'])->name('comandas.update')->middleware('permission:editar-os');
            Route::post('/{id}/destroy', [ComandaController::class, 'destroy'])->name('comandas.destroy')->middleware('permission:excluir-os');
        });

        Route::controller(InvoicePdf::class)->prefix('pdf')->group(function () {
            Route::get('/{id}', 'generate')->name('invoices.generate')->middleware('permission:ver-os');
        });

        Route::group(['prefix' => 'financeiro'], function () {
            Route::get('/', [DashboardController::class, 'index'])->name('financeiro.index')->middleware('permission:ver-orcamentos');

            Route::controller(PagamentosController::class)->prefix('pagamentos')->group(function () {
                Route::get('/avulso', [PagamentosController::class, 'saidaAvulsa'])->name('financeiro.saida_avulsa')->middleware('permission:criar-orcamentos');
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
                Route::get('/avulso', [RecebimentosController::class, 'entradaAvulsa'])->name('financeiro.entrada_avulsa')->middleware('permission:criar-orcamentos');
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
});
