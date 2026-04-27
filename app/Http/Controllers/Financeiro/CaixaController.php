<?php

namespace App\Http\Controllers\Financeiro;

use App\Http\Controllers\Controller;
use App\Models\AberturaCaixa;
use App\Models\CaixaPagamento;
use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class CaixaController extends Controller
{
    public function abrirCaixa()
    {
        $this->authorizePermission('ver-orcamentos');

        $last = null;
        if ($this->hasAberturaCaixaTable()) {
            $last = AberturaCaixa::latest('created_at')->first();
        }

        return view('financeiro.caixa.abertura_caixa', [
            'last' => $last,
        ]);
    }

    public function salvarAberturaCaixa(Request $request)
    {
        $this->authorizePermission('criar-orcamentos');

        if (! $this->hasAberturaCaixaTable()) {
            return redirect()->route('financeiro.abertura_caixa')->with('msg', 'Tabela de abertura de caixa não está disponível neste schema.');
        }

        $request->validate([
            'cash' => 'required|numeric',
        ]);

        AberturaCaixa::create([
            'saldo' => $request->input('cash'),
            'nome' => Auth::user()?->name ?? 'Usuário',
        ]);

        return redirect()->route('financeiro.abertura_caixa')->with('msg', 'Caixa aberto com R$ ' . number_format($request->input('cash'), 2, ',', '.'));
    }

    public function pagamentosCaixa()
    {
        $this->authorizePermission('ver-orcamentos');

        $payments = collect();
        if ($this->hasCaixaPagamentoTable()) {
            $payments = CaixaPagamento::with('cliente')->orderByDesc('created_at')->get();
        }

        $clientes = Cliente::orderBy('nome')->get();

        return view('financeiro.caixa.pagamentos_caixa', compact('payments', 'clientes'));
    }

    public function salvarPagamentoCaixa(Request $request)
    {
        $this->authorizePermission('editar-orcamentos');

        if (! $this->hasCaixaPagamentoTable()) {
            return redirect()->route('financeiro.pagamentos_caixa')->with('msg', 'Tabela de pagamentos em caixa não está disponível neste schema.');
        }

        $request->validate([
            'client_id' => 'nullable|exists:clientes,id',
            'total' => 'required|numeric',
            'discount' => 'required|numeric',
            'payment' => 'required|numeric',
        ]);

        $change = $request->input('payment') - $request->input('total');

        CaixaPagamento::create([
            'cliente_id' => $request->input('client_id'),
            'total' => $request->input('total'),
            'desconto' => $request->input('discount'),
            'tipo_pagamento' => 'dinheiro',
            'troco' => $change,
        ]);

        return redirect()->route('financeiro.pagamentos_caixa')->with('msg', 'Pagamento registrado.');
    }

    private function hasAberturaCaixaTable(): bool
    {
        return Schema::hasTable('abertura_caixa');
    }

    private function hasCaixaPagamentoTable(): bool
    {
        return Schema::hasTable('caixa_pagamento');
    }
}
