<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ServicoController;
use App\Http\Controllers\ComandaController;
use App\Http\Controllers\FinanceiroController;
use App\Http\Controllers\InvoicePdf;
use App\Models\Cliente;
use App\Models\Comanda;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request as FacadesRequest;
use Illuminate\Support\Facades\Route;
use Laravel\Cashier\Cashier;
use Stripe\Climate\Order;
use Symfony\Component\HttpFoundation\Request;

Route::group(['middleware' => ['auth']], function () {
    Route::get('/', function (Request $request) {
        $user = Auth::user();
        $comandas = Comanda::all();
        return view('home', compact('comandas', 'user'));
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
    });

    Route::get('/cashier', function () {
        return view('cashier.buyproducts');
    })->name('cashier')->middleware('auth');

    Route::get('/subscribe', function () {
        return view('cashier.subscribe');
    })->name('subscribe')->middleware('auth');

    Route::get('/checkout', function (HttpRequest $request) {
        return $request->user()->checkout(['price_1TBawQRMyCbwSMmvqxNAbeK8' => 3], [
            'success_url' => route('checkout-success') . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('checkout-cancel'),
        ]);
    })->name('checkout')->middleware('auth');

    Route::get('/checkout/success', function (HttpRequest $request) {
        $sessionId = $request->get('session_id');
        if (!$sessionId) {
            return redirect()->route('cashier')->with('error', 'Session ID is missing.');
        }

        $session = Cashier::stripe()->checkout->sessions->retrieve($sessionId);

        if ($session->payment_status !== 'paid') {
            return redirect()->route('cashier')->with('error', 'Payment was not successful.');
        }

        $orderId = $session['metadata']['order_id'] ?? null;

        $order = Order::findOrFail($orderId);
        $order->update(['status' => 'completed']);
        return view('cashier.checkout-success');
    })->name('checkout-success')->middleware('auth');

    Route::get('/checkout/cancel', function () {
        return view('cashier.checkout-cancel');
    })->name('checkout-cancel')->middleware('auth');
});
