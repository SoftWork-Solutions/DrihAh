<?php

namespace App\Http\Controllers\Financeiro;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Recebimento;
use Illuminate\Http\Request;

class RecebimentosController extends Controller
{
    public function recebimentosRecorrentes()
    {
        $this->authorizePermission('ver-orcamentos');

        $bills = Recebimento::orderBy('data_recebimento')->get();

        return view('financeiro.recebimentos.recebimentos_recorrentes', compact('bills'));
    }

    public function salvarRecebimentoRecorrente(Request $request)
    {
        $this->authorizePermission('criar-orcamentos');

        $request->validate([
            'description' => 'required|string',
            'value' => 'required|numeric',
            'date' => 'required|date',
            'payment_method' => 'nullable|in:dinheiro,credito,debito,pix,transferencia,outro',
            'notes' => 'nullable|string|max:1000',
        ]);

        Recebimento::create([
            'descricao' => $request->input('description'),
            'valor' => $request->input('value'),
            'data_recebimento' => $request->input('date'),
            'tipo_pagamento' => $request->input('payment_method', 'dinheiro'),
            'observacoes' => $request->input('notes'),
        ]);

        return redirect()->route('financeiro.recebimentos_recorrentes')->with('msg', 'Recebimento recorrente cadastrado.');
    }

    public function gerenciarRecebimentosRecorrentes()
    {
        $this->authorizePermission('ver-orcamentos');

        $bills = Recebimento::orderBy('data_recebimento')->get();

        return view('financeiro.recebimentos.gerenciar_recebimentos_recorrentes', compact('bills'));
    }

    public function editarRecebimentoRecorrente(int $id)
    {
        $this->authorizePermission('editar-orcamentos');

        $bill = Recebimento::findOrFail($id);

        return view('financeiro.recebimentos.editar_recebimento_recorrente', compact('bill'));
    }

    public function atualizarRecebimentoRecorrente(Request $request, int $id)
    {
        $this->authorizePermission('editar-orcamentos');

        $request->validate([
            'description' => 'required|string',
            'value' => 'required|numeric',
            'date' => 'required|date',
            'payment_method' => 'nullable|in:dinheiro,credito,debito,pix,transferencia,outro',
            'notes' => 'nullable|string|max:1000',
        ]);

        $bill = Recebimento::findOrFail($id);
        $bill->update([
            'descricao' => $request->input('description'),
            'valor' => $request->input('value'),
            'data_recebimento' => $request->input('date'),
            'tipo_pagamento' => $request->input('payment_method', $bill->tipo_pagamento ?? 'dinheiro'),
            'observacoes' => $request->input('notes', $bill->observacoes),
        ]);

        return redirect()->route('financeiro.gerenciar_recebimentos_recorrentes')->with('msg', 'Recebimento recorrente atualizado.');
    }

    public function entradaAvulsa()
    {
        $this->authorizePermission('ver-orcamentos');

        $clientes = Cliente::orderBy('nome')->get();

        return view('financeiro.recebimentos.entrada_avulsa', compact('clientes'));
    }

    public function salvarEntradaAvulsa(Request $request)
    {
        $this->authorizePermission('criar-orcamentos');

        $request->validate([
            'description' => 'required|string|max:255',
            'value' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'payment_method' => 'required|in:dinheiro,credito,debito,pix,transferencia,outro',
            'notes' => 'nullable|string|max:1000',
        ]);

        Recebimento::create([
            'descricao' => $request->input('description'),
            'valor' => $request->input('value'),
            'data_recebimento' => $request->input('date'),
            'tipo_pagamento' => $request->input('payment_method'),
            'observacoes' => $request->input('notes'),
        ]);

        return redirect()->route('financeiro.entrada_avulsa')->with('msg', 'Entrada avulsa registrada com sucesso!');
    }
}
