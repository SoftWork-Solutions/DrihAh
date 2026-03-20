<?php

namespace App\Http\Controllers\Financeiro;

use App\Http\Controllers\Controller;
use App\Models\AberturaCaixa;
use App\Models\Entrada;
use App\Models\Pagamento;
use App\Models\Recebimento;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function index()
    {
        $saldo = Entrada::sum('valor');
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
