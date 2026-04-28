<?php

namespace App\Http\Controllers\Financeiro;

use App\Http\Controllers\Controller;
use App\Models\SaidaRecorrente;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class SaidaRecorrenteController extends Controller
{
    public function index()
    {
        $this->authorizePermission('ver-orcamentos');

        $saidas = SaidaRecorrente::orderBy('data_encerramento_recorrencia', 'desc')->paginate(15);

        return view('financeiro.saidas_recorrentes.index', compact('saidas'));
    }

    public function create()
    {
        $this->authorizePermission('criar-orcamentos');

        return view('financeiro.saidas_recorrentes.create');
    }

    public function store(Request $request)
    {
        $this->authorizePermission('criar-orcamentos');

        $validated = $request->validate([
            'descricao' => 'required|string|max:255',
            'total' => 'required|numeric|min:0.01',
            'tipo_pagamento' => 'required|in:dinheiro,credito,debito,pix,transferencia,outro',
            'qtd_parcelas' => 'required|integer|min:1|max:360',
            'data_encerramento_recorrencia' => 'nullable|date|after_or_equal:today',
        ]);

        try {
            $saida = SaidaRecorrente::create([
                'descricao' => $validated['descricao'],
                'total' => round((float) $validated['total'], 2),
                'tipo_pagamento' => $validated['tipo_pagamento'],
                'qtd_parcelas' => (int) $validated['qtd_parcelas'],
                'valor_parcela' => null, // Será calculado no boot do modelo
                'data_encerramento_recorrencia' => $validated['data_encerramento_recorrencia'] ?? null,
            ]);

            return redirect()
                ->route('financeiro.saidas_recorrentes.index')
                ->with('msg', "Saída recorrente '{$saida->descricao}' cadastrada com sucesso! ({$saida->descricaoParcelas()})");
        } catch (\Exception $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Erro ao cadastrar saída recorrente. Tente novamente em instantes.');
        }
    }

    public function edit(SaidaRecorrente $saidaRecorrente)
    {
        $this->authorizePermission('editar-orcamentos');

        return view('financeiro.saidas_recorrentes.edit', compact('saidaRecorrente'));
    }

    public function update(Request $request, SaidaRecorrente $saidaRecorrente)
    {
        $this->authorizePermission('editar-orcamentos');

        $validated = $request->validate([
            'descricao' => 'required|string|max:255',
            'total' => 'required|numeric|min:0.01',
            'tipo_pagamento' => 'required|in:dinheiro,credito,debito,pix,transferencia,outro',
            'qtd_parcelas' => 'required|integer|min:1|max:360',
            'data_encerramento_recorrencia' => 'nullable|date|after_or_equal:today',
        ]);

        try {
            $saidaRecorrente->update([
                'descricao' => $validated['descricao'],
                'total' => round((float) $validated['total'], 2),
                'tipo_pagamento' => $validated['tipo_pagamento'],
                'qtd_parcelas' => (int) $validated['qtd_parcelas'],
                'data_encerramento_recorrencia' => $validated['data_encerramento_recorrencia'] ?? null,
            ]);

            return redirect()
                ->route('financeiro.saidas_recorrentes.index')
                ->with('msg', "Saída recorrente '{$saidaRecorrente->descricao}' atualizada com sucesso! ({$saidaRecorrente->descricaoParcelas()})");
        } catch (\Exception $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'Erro ao atualizar saída recorrente. Tente novamente em instantes.');
        }
    }

    public function destroy(SaidaRecorrente $saidaRecorrente)
    {
        $this->authorizePermission('excluir-orcamentos');

        $descricao = $saidaRecorrente->descricao;
        $saidaRecorrente->delete();

        return redirect()
            ->route('financeiro.saidas_recorrentes.index')
            ->with('msg', "Saída recorrente '{$descricao}' removida com sucesso.");
    }

    public function show(SaidaRecorrente $saidaRecorrente)
    {
        $this->authorizePermission('ver-orcamentos');

        return view('financeiro.saidas_recorrentes.show', compact('saidaRecorrente'));
    }
}
