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
        $this->authorizePermission('ver-servicos');

        $sort = request('sort', 'id');
        $direction = request('direction', 'desc');

        $allowedSorts = ['id', 'nome', 'preco', 'tempo_estimado', 'created_at'];

        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'id';
        }

        if (!in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'desc';
        }

        $servicos = Servico::query()
            ->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString();

        return view('servicos.index', compact('servicos', 'sort', 'direction'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorizePermission('criar-servicos');

        return view('servicos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorizePermission('criar-servicos');

        $request->merge([
            'preco' => $this->normalizarValorMonetario($request->input('preco')),
        ]);

        $validate = $request->validate([
            'nome' => 'required|min:3|max:255|string',
            'preco' => 'required|numeric|min:0',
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
        $this->authorizePermission('ver-servicos');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $this->authorizePermission('editar-servicos');

        $servico = Servico::findOrFail($id);
        return view('servicos.edit', compact('servico'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $this->authorizePermission('editar-servicos');

        $request->merge([
            'preco' => $this->normalizarValorMonetario($request->input('preco')),
        ]);

        $validate = $request->validate([
            'nome' => 'required|min:3|max:255|string',
            'preco' => 'required|numeric|min:0',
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
        $this->authorizePermission('excluir-servicos');

        
        $servico = Servico::findOrFail($id);
        $servico->delete();
        return redirect('/servicos')->with("msg", "Evento excluido com sucesso.");
    }

    private function normalizarValorMonetario($valor): float
    {
        $limpo = preg_replace('/[^\d,.-]/', '', (string) $valor);

        if ($limpo === '' || $limpo === null) {
            return 0.0;
        }

        if (str_contains($limpo, ',') && str_contains($limpo, '.')) {
            if (strrpos($limpo, ',') > strrpos($limpo, '.')) {
                $limpo = str_replace('.', '', $limpo);
                $limpo = str_replace(',', '.', $limpo);
            } else {
                $limpo = str_replace(',', '', $limpo);
            }
        } elseif (str_contains($limpo, ',')) {
            $limpo = str_replace('.', '', $limpo);
            $limpo = str_replace(',', '.', $limpo);
        }

        return round((float) $limpo, 2);
    }
}
