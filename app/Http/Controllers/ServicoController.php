<?php

namespace App\Http\Controllers;

use App\Models\Servico;
use Illuminate\Http\Request;

class ServicoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $servicos = Servico::all();
        return view('servicos.index', ['servicos' => $servicos]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('servicos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'nome' => 'required|min:3|max:255|string',
            'preco' => 'required|string|min:0',
        ]);

        $servico = new Servico();
        $servico->nome = $validate['nome'];
        $servico->preco = $validate['preco'];
        $servico->tempo_estimado = $request->input('tempo_estimado');
        $servico->descricao = $request->input('descricao');

        $servico->save();
        return redirect('/servicos')->with("msg", "Serviço criado com sucesso.");
        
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
        $servico = Servico::findOrFail($id);
        return view('servicos.edit', compact('servico'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validate = $request->validate([
            'nome' => 'required|min:3|max:255|string',
            'preco' => 'required|string|min:0',
        ]);

        $servico = Servico::findOrFail($id);
        $servico->nome = $validate['nome'];
        $servico->preco = $validate['preco'];
        $servico->tempo_estimado = $request->input('tempo_estimado');
        $servico->descricao = $request->input('descricao');
        $servico->save();
        return redirect('/servicos')->with("msg", "Evento atualizado com sucesso.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        
        $servico = Servico::findOrFail($id);
        $servico->delete();
        return redirect('/servicos')->with("msg", "Evento excluido com sucesso.");
    }
}
