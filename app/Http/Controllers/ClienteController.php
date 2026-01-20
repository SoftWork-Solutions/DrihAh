<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Comanda;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $search = request()->get('search');

        if ($search) {
            $clientes = Cliente::where([
                ['nome', 'like', '%' . $search . '%'],
            ])->orWhere([
                ['telefone', 'like', '%' . $search . '%']
            ])->orWhere([
                ['id', 'like', '%' . $search . '%']
            ])->get();
        } else {
            $clientes = Cliente::all();
        }
        $comandas = Comanda::all();

        return view('clientes.index', compact('clientes', 'comandas', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clientes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'nome' => 'required|min:3|max:255|string',
            'telefone' => 'required|string|min:10',
        ]);

        $cliente = new Cliente();
        $cliente->nome = $validate['nome'];
        $cliente->telefone = $validate['telefone'];
        $cliente->descricao = $request->input('descricao');

        $cliente->save();
        return redirect('/clientes')->with("msg", "Cliente criado com sucesso.");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //


    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $cliente = Cliente::findOrFail($id);
        return view('clientes.edit', compact('cliente'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //´
        $validate = $request->validate([
            'nome' => 'required|min:3|max:255|string',
            'telefone' => 'required|string|min:10',
        ]);

        $cliente = Cliente::findOrFail($id);
        $cliente->nome = $validate['nome'];
        $cliente->telefone = $validate['telefone'];
        $cliente->descricao = $request->input('descricao');

        $cliente->save();

        return redirect('/clientes')->with("msg", "Cliente atualizado com sucesso.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $cliente = Cliente::findOrFail($id);
        $cliente->delete();

        return redirect('/clientes')->with("msg", "Cliente excluido com sucesso.");
    }
}
