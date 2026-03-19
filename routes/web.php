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

    Route::get('/financeiro/open-cash', [FinanceiroController::class, 'openCash'])->name('financeiro.open_cash');
    Route::post('/financeiro/open-cash', [FinanceiroController::class, 'storeOpenCash'])->name('financeiro.open_cash.store');

    Route::get('/financeiro/bills-to-pay', [FinanceiroController::class, 'billsToPay'])->name('financeiro.bills_to_pay');
    Route::post('/financeiro/bills-to-pay', [FinanceiroController::class, 'storeBillsToPay'])->name('financeiro.bills_to_pay.store');
    Route::get('/financeiro/bills-to-pay/{id}/edit', [FinanceiroController::class, 'editBillToPay'])->name('financeiro.bills_to_pay.edit');
    Route::post('/financeiro/bills-to-pay/{id}', [FinanceiroController::class, 'updateBillToPay'])->name('financeiro.bills_to_pay.update');
    Route::get('/financeiro/pay-gerent', [FinanceiroController::class, 'payGerent'])->name('financeiro.pay_gerent');
    Route::get('/financeiro/pay-gerent/{id}/paid', [FinanceiroController::class, 'markPaid'])->name('financeiro.pay_gerent.paid');

    Route::get('/financeiro/make-payment', [FinanceiroController::class, 'makePayment'])->name('financeiro.make_payment');
    Route::post('/financeiro/make-payment', [FinanceiroController::class, 'storeMakePayment'])->name('financeiro.make_payment.store');

    Route::get('/financeiro/bills-to-receive', [FinanceiroController::class, 'billsToReceive'])->name('financeiro.bills_to_receive');
    Route::post('/financeiro/bills-to-receive', [FinanceiroController::class, 'storeBillsToReceive'])->name('financeiro.bills_to_receive.store');
    Route::get('/financeiro/bills-to-receive/{id}/edit', [FinanceiroController::class, 'editBillToReceive'])->name('financeiro.bills_to_receive.edit');
    Route::post('/financeiro/bills-to-receive/{id}', [FinanceiroController::class, 'updateBillToReceive'])->name('financeiro.bills_to_receive.update');
    Route::get('/financeiro/receive-gerent', [FinanceiroController::class, 'receiveGerent'])->name('financeiro.receive_gerent');
    Route::get('/financeiro/receive-gerent/{id}/received', [FinanceiroController::class, 'markReceived'])->name('financeiro.receive_gerent.received');

    Route::get('/financeiro/receive-payment', [FinanceiroController::class, 'receivePayment'])->name('financeiro.receive_payment');
    Route::post('/financeiro/receive-payment', [FinanceiroController::class, 'storeReceivePayment'])->name('financeiro.receive_payment.store');

    Route::get('/financeiro/payments-cash', [FinanceiroController::class, 'paymentsCash'])->name('financeiro.payments_cash');
    Route::post('/financeiro/payments-cash', [FinanceiroController::class, 'storePaymentsCash'])->name('financeiro.payments_cash.store');
    Route::get('/financeiro/close-cash', [FinanceiroController::class, 'paymentsCash'])->name('financeiro.close_cash');

    Route::get('/financeiro/reports', [FinanceiroController::class, 'reports'])->name('financeiro.reports');
    Route::get('/financeiro/report-day', [FinanceiroController::class, 'reportDay'])->name('financeiro.report_day');
    Route::get('/financeiro/report-week', [FinanceiroController::class, 'reportWeek'])->name('financeiro.report_week');
    Route::get('/financeiro/report-month', [FinanceiroController::class, 'reportMonth'])->name('financeiro.report_month');
    Route::get('/financeiro/report-year', [FinanceiroController::class, 'reportYear'])->name('financeiro.report_year');
    Route::match(['get','post'], '/financeiro/report-periodic', [FinanceiroController::class, 'reportPeriodic'])->name('financeiro.report_periodic');

});

});