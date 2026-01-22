<?php

namespace App\Http\Controllers;

use App\Models\Comanda;
use App\Models\Cliente;
use App\Models\Servico;
use Illuminate\Http\Request;

use function Laravel\Prompts\search;

class ComandaController extends Controller
{
    public function index()
    {
        $search = request()->get('search');

        if ($search) {
            $comandas = Comanda::where([
                ['id', 'like', '%' . $search . '%']
            ])->orWhereHas('cliente', function ($query) use ($search) {
                $query->where('nome', 'like', '%' . $search . '%');
            })->orWhereHas('servico', function ($query) use ($search) {
                $query->where('nome', 'like', '%' . $search . '%');
            })
            ->get();
        } else {
            $comandas = Comanda::all();
        }
        //$comandas = Comanda::with(['cliente', 'servico'])->orderBy('created_at', 'desc')->get();
        return view('comandas.index', compact('comandas', 'search'));
    }

    public function entregues()
    {
        $search = request()->get('search');

        if ($search) {
            $comandas = Comanda::where([
                ['id', 'like', '%' . $search . '%']
            ])->orWhereHas('cliente', function ($query) use ($search) {
                $query->where('nome', 'like', '%' . $search . '%');
            })->orWhereHas('servico', function ($query) use ($search) {
                $query->where('nome', 'like', '%' . $search . '%');
            })->get();
        } else {
            $comandas = Comanda::query()->where('status', 3)->get();
        }

        return view('comandas.entregues', compact('comandas', 'search'));
    }

    public function canceladas()
    {
        $search = request()->get('search');

        if ($search) {
            $comandas = Comanda::where([
                ['id', 'like', '%' . $search . '%']
            ])->orWhereHas('cliente', function ($query) use ($search) {
                $query->where('nome', 'like', '%' . $search . '%');
            })->orWhereHas('servico', function ($query) use ($search) {
                $query->where('nome', 'like', '%' . $search . '%');
            })->get();
        } else {
            $comandas = Comanda::query()->where('status', 4)->get();
        }

        return view('comandas.canceladas', compact('comandas', 'search'));
    }

    public function create()
    {
        $clientes = Cliente::orderBy('nome')->get();
        $servicos = Servico::orderBy('nome')->get();
        return view('comandas.create', compact('clientes', 'servicos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'servico_id' => 'required|exists:servicos,id',
            'descricao' => 'nullable|string',
            'preco_final' => 'nullable|string',
            'sinal' => 'nullable|string',
            'tipo_pagamento' => 'nullable|string',
            'status' => 'nullable|integer',
        ]);

        Comanda::create($data);

        //return redirect()->route('comandas')->with('success', 'Comanda criada com sucesso.');
        return redirect('/comandas')->with("msg", "Comanda criada com sucesso.");
    }

    public function edit(string $id)
    {
        $comanda = Comanda::findOrFail($id);
        $clientes = Cliente::orderBy('nome')->get();
        $servicos = Servico::orderBy('nome')->get();
        return view('comandas.edit', compact('comanda', 'clientes', 'servicos'));
    }

    public function update(Request $request, string $id)
    {
        $comanda = Comanda::findOrFail($id);
        $data = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'servico_id' => 'required|exists:servicos,id',
            'descricao' => 'nullable|string',
            'preco_final' => 'nullable|string',
            'sinal' => 'nullable|string',
            'tipo_pagamento' => 'nullable|string',
            'status' => 'nullable|integer',
        ]);

        $comanda->update($data);

        return redirect('/comandas')->with("msg", "Comanda atualizado com sucesso.");
    }

    public function destroy(string $id)
    {
        $comanda = Comanda::findOrFail($id);
        $comanda->delete();
        return redirect('/comandas')->with("msg", "Comanda excluida com sucesso.");
    }
}
