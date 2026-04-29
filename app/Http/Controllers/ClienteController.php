<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Comanda;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $this->authorizePermission('ver-clientes');

        $search = request('search');
        $sort = request('sort', 'id');
        $direction = request('direction', 'desc');

        $allowedSorts = ['id', 'nome', 'telefone', 'descricao', 'created_at'];

        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'id';
        }

        if (!in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'desc';
        }

        $query = Cliente::query();

        if ($search) {
            $searchLimpo = trim((string) $search);
            $searchSemAcento = $this->normalizarTextoBusca($searchLimpo);
            $searchTelefone = preg_replace('/\D+/', '', $searchLimpo);

            $query->where(function ($subQuery) use ($searchLimpo, $searchSemAcento, $searchTelefone) {
                $subQuery->where('id', 'like', '%' . $searchLimpo . '%');

                $this->adicionarFiltroSemAcento($subQuery, 'nome', $searchSemAcento);

                if ($searchTelefone !== '') {
                    $subQuery->orWhereRaw($this->expressaoSomenteDigitos('telefone') . ' like ?', ['%' . $searchTelefone . '%']);
                }
            });
        }

        $clientes = $query->orderBy($sort, $direction)->paginate(10)->withQueryString();
        $comandas = Comanda::all();

        return view('clientes.index', compact('clientes', 'comandas', 'search', 'sort', 'direction'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorizePermission('criar-clientes');

        return view('clientes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorizePermission('criar-clientes');

        $request->merge([
            'telefone' => preg_replace('/\D+/', '', (string) $request->input('telefone')),
        ]);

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
        $this->authorizePermission('ver-clientes');

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $this->authorizePermission('editar-clientes');

        $cliente = Cliente::findOrFail($id);
        return view('clientes.edit', compact('cliente'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $this->authorizePermission('editar-clientes');

        $request->merge([
            'telefone' => preg_replace('/\D+/', '', (string) $request->input('telefone')),
        ]);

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
        $this->authorizePermission('excluir-clientes');

        $cliente = Cliente::findOrFail($id);
        $cliente->delete();

        return redirect('/clientes')->with("msg", "Cliente excluido com sucesso.");
    }

    private function adicionarFiltroSemAcento($query, string $coluna, string $termo): void
    {
        if ($termo === '') {
            return;
        }

        $query->orWhereRaw($this->expressaoSemAcento($coluna) . ' like ?', ['%' . $termo . '%']);
    }

    private function expressaoSemAcento(string $coluna): string
    {
        $expressao = "LOWER($coluna)";
        $mapa = [
            'á' => 'a', 'à' => 'a', 'ã' => 'a', 'â' => 'a', 'ä' => 'a',
            'é' => 'e', 'è' => 'e', 'ẽ' => 'e', 'ê' => 'e', 'ë' => 'e',
            'í' => 'i', 'ì' => 'i', 'ĩ' => 'i', 'î' => 'i', 'ï' => 'i',
            'ó' => 'o', 'ò' => 'o', 'õ' => 'o', 'ô' => 'o', 'ö' => 'o',
            'ú' => 'u', 'ù' => 'u', 'ũ' => 'u', 'û' => 'u', 'ü' => 'u',
            'ç' => 'c',
        ];

        foreach ($mapa as $comAcento => $semAcento) {
            $expressao = "REPLACE($expressao, '$comAcento', '$semAcento')";
        }

        return $expressao;
    }

    private function expressaoSomenteDigitos(string $coluna): string
    {
        return "REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE($coluna, '(', ''), ')', ''), '-', ''), ' ', ''), '.', ''), '+', '')";
    }

    private function normalizarTextoBusca(string $texto): string
    {
        $texto = mb_strtolower(trim($texto), 'UTF-8');
        return strtr($texto, [
            'á' => 'a', 'à' => 'a', 'ã' => 'a', 'â' => 'a', 'ä' => 'a',
            'é' => 'e', 'è' => 'e', 'ẽ' => 'e', 'ê' => 'e', 'ë' => 'e',
            'í' => 'i', 'ì' => 'i', 'ĩ' => 'i', 'î' => 'i', 'ï' => 'i',
            'ó' => 'o', 'ò' => 'o', 'õ' => 'o', 'ô' => 'o', 'ö' => 'o',
            'ú' => 'u', 'ù' => 'u', 'ũ' => 'u', 'û' => 'u', 'ü' => 'u',
            'ç' => 'c',
        ]);
    }
}
