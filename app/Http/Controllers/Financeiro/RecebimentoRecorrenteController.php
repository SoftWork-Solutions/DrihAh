<?php

namespace App\Http\Controllers\Financeiro;

use App\Http\Controllers\Controller;
use App\Models\RecebimentoRecorrente;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class RecebimentoRecorrenteController extends Controller
{
    public function index()
    {
        $recebimentos = RecebimentoRecorrente::orderBy('data_encerramento_recorrencia', 'desc')->paginate(15);

        return view('financeiro.recebimentos_recorrentes.index', compact('recebimentos'));
    }

    public function create()
    {
        return view('financeiro.recebimentos_recorrentes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'descricao' => 'required|string|max:255',
            'total' => 'required|numeric|min:0.01',
            'tipo_pagamento' => 'required|in:dinheiro,credito,debito,pix,transferencia,outro',
            'qtd_parcelas' => 'required|integer|min:1|max:360',
            'data_encerramento_recorrencia' => 'nullable|date|after_or_equal:today',
        ]);

        try {
            $recebimento = RecebimentoRecorrente::create([
                'descricao' => $validated['descricao'],
                'total' => round((float) $validated['total'], 2),
                'tipo_pagamento' => $validated['tipo_pagamento'],
                'qtd_parcelas' => (int) $validated['qtd_parcelas'],
                'valor_parcela' => null, // Será calculado no boot do modelo
                'data_encerramento_recorrencia' => $validated['data_encerramento_recorrencia'] ?? null,
            ]);

            return redirect()
                ->route('financeiro.recebimentos_recorrentes.index')
                ->with('msg', "Recebimento recorrente '{$recebimento->descricao}' cadastrado com sucesso! ({$recebimento->descricaoParcelas()})");
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Erro ao cadastrar recebimento recorrente: ' . $e->getMessage());
        }
    }

    public function edit(RecebimentoRecorrente $recebimentoRecorrente)
    {
        return view('financeiro.recebimentos_recorrentes.edit', compact('recebimentoRecorrente'));
    }

    public function update(Request $request, RecebimentoRecorrente $recebimentoRecorrente)
    {
        $validated = $request->validate([
            'descricao' => 'required|string|max:255',
            'total' => 'required|numeric|min:0.01',
            'tipo_pagamento' => 'required|in:dinheiro,credito,debito,pix,transferencia,outro',
            'qtd_parcelas' => 'required|integer|min:1|max:360',
            'data_encerramento_recorrencia' => 'nullable|date|after_or_equal:today',
        ]);

        try {
            $recebimentoRecorrente->update([
                'descricao' => $validated['descricao'],
                'total' => round((float) $validated['total'], 2),
                'tipo_pagamento' => $validated['tipo_pagamento'],
                'qtd_parcelas' => (int) $validated['qtd_parcelas'],
                'data_encerramento_recorrencia' => $validated['data_encerramento_recorrencia'] ?? null,
            ]);

            return redirect()
                ->route('financeiro.recebimentos_recorrentes.index')
                ->with('msg', "Recebimento recorrente '{$recebimentoRecorrente->descricao}' atualizado com sucesso! ({$recebimentoRecorrente->descricaoParcelas()})");
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Erro ao atualizar recebimento recorrente: ' . $e->getMessage());
        }
    }

    public function destroy(RecebimentoRecorrente $recebimentoRecorrente)
    {
        $descricao = $recebimentoRecorrente->descricao;
        $recebimentoRecorrente->delete();

        return redirect()
            ->route('financeiro.recebimentos_recorrentes.index')
            ->with('msg', "Recebimento recorrente '{$descricao}' removido com sucesso.");
    }

    public function show(RecebimentoRecorrente $recebimentoRecorrente)
    {
        return view('financeiro.recebimentos_recorrentes.show', compact('recebimentoRecorrente'));
    }
}
