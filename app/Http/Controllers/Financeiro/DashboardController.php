<?php

namespace App\Http\Controllers\Financeiro;

use App\Http\Controllers\Controller;
use App\Models\AberturaCaixa;
use App\Models\Comanda;
use App\Models\Pagamento;
use App\Models\Recebimento;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $this->authorizePermission('ver-orcamentos');

        $comandasNaoCredito = Comanda::where('tipo_pagamento', '!=', 'Crédito')->where('status', '=', '4')->get();

        $totalComandas = $comandasNaoCredito->where('status', '4')->sum('preco_final');

        $saldo = $totalComandas;
        if ($this->hasAberturaCaixaTable()) {
            $saldo = AberturaCaixa::latest('created_at')->first()?->saldo ?? 0;
        }

        $totalPagar = Pagamento::sum('valor');
        $totalReceber = Recebimento::sum('valor');

        return view('financeiro.index', compact('saldo', 'totalPagar', 'totalReceber'));
    }

    private function hasAberturaCaixaTable(): bool
    {
        return Schema::hasTable('abertura_caixa');
    }
}
