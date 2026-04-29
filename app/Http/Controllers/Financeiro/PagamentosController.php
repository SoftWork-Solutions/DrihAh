<?php

namespace App\Http\Controllers\Financeiro;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Models\Pagamento;
use Illuminate\Http\Request;

class PagamentosController extends Controller
{
    public function saidasRecorrentes()
    {
        $this->authorizePermission('ver-orcamentos');

        $bills = Pagamento::orderBy('data_prevista_pagamento')->get();

        return view('financeiro.pagamentos.saidas_recorrentes', compact('bills'));
    }

    public function salvarSaidaRecorrente(Request $request)
    {
        $this->authorizePermission('criar-orcamentos');

        $request->validate([
            'description' => 'required|string',
            'value' => 'required|numeric',
            'date' => 'required|date',
            'payment_method' => 'nullable|in:dinheiro,credito,debito,pix,transferencia,outro',
            'notes' => 'nullable|string|max:1000',
        ]);

        Pagamento::create([
            'descricao' => $request->input('description'),
            'valor' => $request->input('value'),
            'data_prevista_pagamento' => $request->input('date'),
            'tipo_pagamento' => $request->input('payment_method', 'dinheiro'),
            'observacoes' => $request->input('notes'),
        ]);

        return redirect()->route('financeiro.saidas_recorrentes')->with('msg', 'Saída recorrente cadastrada.');
    }

    public function gerenciarSaidasRecorrentes()
    {
        $this->authorizePermission('ver-orcamentos');

        $bills = Pagamento::orderBy('data_prevista_pagamento')->get();

        return view('financeiro.pagamentos.gerenciar_saidas_recorrentes', compact('bills'));
    }

    public function editarSaidaRecorrente(int $id)
    {
        $this->authorizePermission('editar-orcamentos');

        $bill = Pagamento::findOrFail($id);

        return view('financeiro.pagamentos.editar_saida_recorrente', compact('bill'));
    }

    public function atualizarSaidaRecorrente(Request $request, int $id)
    {
        $this->authorizePermission('editar-orcamentos');

        $request->validate([
            'description' => 'required|string',
            'value' => 'required|numeric',
            'date' => 'required|date',
            'payment_method' => 'nullable|in:dinheiro,credito,debito,pix,transferencia,outro',
            'notes' => 'nullable|string|max:1000',
        ]);

        $bill = Pagamento::findOrFail($id);
        $bill->update([
            'descricao' => $request->input('description'),
            'valor' => $request->input('value'),
            'data_prevista_pagamento' => $request->input('date'),
            'tipo_pagamento' => $request->input('payment_method', $bill->tipo_pagamento ?? 'dinheiro'),
            'observacoes' => $request->input('notes', $bill->observacoes),
        ]);

        return redirect()->route('financeiro.gerenciar_saidas_recorrentes')->with('msg', 'Saída recorrente atualizada.');
    }

    public function saidaAvulsa()
    {
        $this->authorizePermission('ver-orcamentos');

        $clientes = Cliente::orderBy('nome')->get();

        return view('financeiro.pagamentos.saida_avulsa', compact('clientes'));
    }

    public function salvarSaidaAvulsa(Request $request)
    {
        $this->authorizePermission('criar-orcamentos');

        $request->validate([
            'description' => 'required|string|max:255',
            'value' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'payment_method' => 'required|in:dinheiro,credito,debito,pix,transferencia,outro',
            'notes' => 'nullable|string|max:1000',
        ]);

        Pagamento::create([
            'descricao' => $request->input('description'),
            'valor' => $request->input('value'),
            'data_prevista_pagamento' => $request->input('date'),
            'tipo_pagamento' => $request->input('payment_method'),
            'observacoes' => $request->input('notes'),
        ]);

        return redirect()->route('financeiro.saida_avulsa')->with('msg', 'Saída avulsa registrada com sucesso!');
    }
}
