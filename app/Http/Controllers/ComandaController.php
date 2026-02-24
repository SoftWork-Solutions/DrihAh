<?php

namespace App\Http\Controllers;

use App\Models\Comanda;
use App\Models\Cliente;
use App\Models\Servico;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ComandaController extends Controller
{
    public function index()
    {
        $search = request('search');

        $query = Comanda::with(['cliente', 'servico', 'itens']);

        if ($search) {
            $searchLimpo = trim((string) $search);
            $searchSemAcento = $this->normalizarTextoBusca($searchLimpo);
            $searchTelefone = preg_replace('/\D+/', '', $searchLimpo);

            $query->where(function ($subQuery) use ($searchLimpo, $searchSemAcento, $searchTelefone) {
                $subQuery->where('id', 'like', '%' . $searchLimpo . '%')
                    ->orWhereHas('cliente', function ($clienteQuery) use ($searchSemAcento, $searchTelefone) {
                        $this->adicionarFiltroSemAcento($clienteQuery, 'nome', $searchSemAcento);

                        if ($searchTelefone !== '') {
                            $clienteQuery->orWhereRaw($this->expressaoSomenteDigitos('telefone') . ' like ?', ['%' . $searchTelefone . '%']);
                        }
                    })
                    ->orWhereHas('servico', function ($servicoQuery) use ($searchSemAcento) {
                        $this->adicionarFiltroSemAcento($servicoQuery, 'nome', $searchSemAcento);
                    })
                    ->orWhereHas('itens', function ($itemQuery) use ($searchSemAcento) {
                        $this->adicionarFiltroSemAcento($itemQuery, 'nome_servico', $searchSemAcento);
                    });
            });
        }

        $comandas = $query->get();

        //$comandas = Comanda::with(['cliente', 'servico'])->orderBy('created_at', 'desc')->get();
        return view('comandas.index', compact('comandas', 'search'));
    }

    public function entregues()
    {
        $search = request('search');

        $query = Comanda::query()->where('status', 3);

        if ($search) {
            $searchLimpo = trim((string) $search);
            $searchSemAcento = $this->normalizarTextoBusca($searchLimpo);

            $query->where(function ($subQuery) use ($searchLimpo, $searchSemAcento) {
                $subQuery->where('id', 'like', '%' . $searchLimpo . '%')
                    ->orWhereHas('cliente', function ($clienteQuery) use ($searchSemAcento) {
                        $this->adicionarFiltroSemAcento($clienteQuery, 'nome', $searchSemAcento);
                    })
                    ->orWhereHas('servico', function ($servicoQuery) use ($searchSemAcento) {
                        $this->adicionarFiltroSemAcento($servicoQuery, 'nome', $searchSemAcento);
                    })
                    ->orWhereHas('itens', function ($itemQuery) use ($searchSemAcento) {
                        $this->adicionarFiltroSemAcento($itemQuery, 'nome_servico', $searchSemAcento);
                    });
            });
        }

        $comandas = $query->get();

        return view('comandas.entregues', compact('comandas', 'search'));
    }

    public function canceladas()
    {
        $search = request('search');

        $query = Comanda::query()->where('status', 4);

        if ($search) {
            $searchLimpo = trim((string) $search);
            $searchSemAcento = $this->normalizarTextoBusca($searchLimpo);

            $query->where(function ($subQuery) use ($searchLimpo, $searchSemAcento) {
                $subQuery->where('id', 'like', '%' . $searchLimpo . '%')
                    ->orWhereHas('cliente', function ($clienteQuery) use ($searchSemAcento) {
                        $this->adicionarFiltroSemAcento($clienteQuery, 'nome', $searchSemAcento);
                    })
                    ->orWhereHas('servico', function ($servicoQuery) use ($searchSemAcento) {
                        $this->adicionarFiltroSemAcento($servicoQuery, 'nome', $searchSemAcento);
                    })
                    ->orWhereHas('itens', function ($itemQuery) use ($searchSemAcento) {
                        $this->adicionarFiltroSemAcento($itemQuery, 'nome_servico', $searchSemAcento);
                    });
            });
        }

        $comandas = $query->get();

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
            'servicos' => 'required|array|min:1',
            'servicos.*.servico_id' => 'required|exists:servicos,id',
            'servicos.*.valor' => 'required|string',
            'servicos.*.quantidade' => 'nullable|integer|min:1',
            'descricao' => 'nullable|string',
            'preco_final' => 'nullable|string',
            'sinal' => 'nullable|string',
            'tipo_pagamento' => 'required|string',
            'status' => 'nullable|integer',
        ]);

        $servicos = Servico::whereIn('id', collect($data['servicos'])->pluck('servico_id')->unique()->values())
            ->get()
            ->keyBy('id');

        $itens = collect($data['servicos'])->values()->map(function ($item, $index) use ($servicos) {
            $servico = $servicos->get((int) $item['servico_id']);

            return [
                'servico_id' => (int) $item['servico_id'],
                'nome_servico' => $servico?->nome ?? 'Serviço',
                'valor' => $item['valor'],
                'quantidade' => max(1, (int) ($item['quantidade'] ?? 1)),
                'ordem' => $index + 1,
            ];
        })->all();

        $totalCalculado = $this->somarTotalItens($itens);
        $precoFinal = $data['preco_final'] ?: $this->formatarMoeda($totalCalculado);
        $this->validarSinalNaoSuperiorAoTotal($precoFinal, $data['sinal'] ?? null);
        $deveExibirAvisoSinal = $this->sinalAbaixoDeMetade($precoFinal, $data['sinal'] ?? null);
        $servicoPrincipal = $itens[0]['servico_id'] ?? null;

        $comanda = Comanda::create([
            'cliente_id' => $data['cliente_id'],
            'servico_id' => $servicoPrincipal,
            'descricao' => $data['descricao'] ?? null,
            'preco_final' => $precoFinal,
            'sinal' => $data['sinal'] ?? null,
            'tipo_pagamento' => $data['tipo_pagamento'] ?? null,
            'status' => $data['status'] ?? null,
        ]);

        $comanda->itens()->createMany($itens);

        $redirect = redirect('/comandas')->with("msg", "Comanda criada com sucesso.");

        if ($deveExibirAvisoSinal) {
            $redirect->with('warning', 'Comanda criada com sinal abaixo de 50% do valor total.');
        }

        return $redirect;
    }

    public function edit(string $id)
    {
        $comanda = Comanda::with('itens')->findOrFail($id);
        $clientes = Cliente::orderBy('nome')->get();
        $servicos = Servico::orderBy('nome')->get();

        $itensParaFormulario = $comanda->itens
            ->map(function ($item) {
                return [
                    'servico_id' => $item->servico_id,
                    'valor' => $item->valor,
                    'quantidade' => $item->quantidade ?? 1,
                ];
            })
            ->values();

        if ($itensParaFormulario->isEmpty() && $comanda->servico_id) {
            $itensParaFormulario = collect([
                [
                    'servico_id' => $comanda->servico_id,
                    'valor' => $comanda->preco_final,
                    'quantidade' => 1,
                ]
            ]);
        }

        return view('comandas.edit', compact('comanda', 'clientes', 'servicos', 'itensParaFormulario'));
    }

    public function update(Request $request, string $id)
    {
        $comanda = Comanda::findOrFail($id);
        $data = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'servicos' => 'required|array|min:1',
            'servicos.*.servico_id' => 'required|exists:servicos,id',
            'servicos.*.valor' => 'required|string',
            'servicos.*.quantidade' => 'nullable|integer|min:1',
            'descricao' => 'nullable|string',
            'preco_final' => 'nullable|string',
            'sinal' => 'nullable|string',
            'tipo_pagamento' => 'required|string',
            'status' => 'nullable|integer',
        ]);

        $servicos = Servico::whereIn('id', collect($data['servicos'])->pluck('servico_id')->unique()->values())
            ->get()
            ->keyBy('id');

        $itens = collect($data['servicos'])->values()->map(function ($item, $index) use ($servicos) {
            $servico = $servicos->get((int) $item['servico_id']);

            return [
                'servico_id' => (int) $item['servico_id'],
                'nome_servico' => $servico?->nome ?? 'Serviço',
                'valor' => $item['valor'],
                'quantidade' => max(1, (int) ($item['quantidade'] ?? 1)),
                'ordem' => $index + 1,
            ];
        })->all();

        $totalCalculado = $this->somarTotalItens($itens);
        $precoFinal = $data['preco_final'] ?: $this->formatarMoeda($totalCalculado);
        $this->validarSinalNaoSuperiorAoTotal($precoFinal, $data['sinal'] ?? null);
        $deveExibirAvisoSinal = $this->sinalAbaixoDeMetade($precoFinal, $data['sinal'] ?? null);
        $servicoPrincipal = $itens[0]['servico_id'] ?? null;

        $comanda->update([
            'cliente_id' => $data['cliente_id'],
            'servico_id' => $servicoPrincipal,
            'descricao' => $data['descricao'] ?? null,
            'preco_final' => $precoFinal,
            'sinal' => $data['sinal'] ?? null,
            'tipo_pagamento' => $data['tipo_pagamento'] ?? null,
            'status' => $data['status'] ?? null,
        ]);

        $comanda->itens()->delete();
        $comanda->itens()->createMany($itens);

        $redirect = redirect('/comandas')->with("msg", "Comanda atualizado com sucesso.");

        if ($deveExibirAvisoSinal) {
            $redirect->with('warning', 'Comanda atualizada com sinal abaixo de 50% do valor total.');
        }

        return $redirect;
    }

    public function destroy(string $id)
    {
        $comanda = Comanda::findOrFail($id);
        $comanda->delete();
        return redirect('/comandas')->with("msg", "Comanda excluida com sucesso.");
    }

    private function somarTotalItens(array $itens): float
    {
        return collect($itens)->reduce(function ($total, $item) {
            $valor = $this->normalizarValorMonetario((string) ($item['valor'] ?? '0'));
            $quantidade = max(1, (int) ($item['quantidade'] ?? 1));

            return $total + ($valor * $quantidade);
        }, 0.0);
    }

    private function normalizarValorMonetario(?string $valor): float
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

        return (float) $limpo;
    }

    private function formatarMoeda(float $valor): string
    {
        return 'R$ ' . number_format($valor, 2, ',', '.');
    }

    private function validarSinalNaoSuperiorAoTotal(?string $precoFinal, ?string $sinal): void
    {
        $valorTotal = $this->normalizarValorMonetario($precoFinal);
        $valorSinal = $this->normalizarValorMonetario($sinal);

        if ($valorTotal > 0 && $valorSinal > $valorTotal) {
            throw ValidationException::withMessages([
                'sinal' => 'O valor do sinal não pode ser superior ao valor total da ordem de serviço.',
            ]);
        }
    }

    private function sinalAbaixoDeMetade(?string $precoFinal, ?string $sinal): bool
    {
        $valorTotal = $this->normalizarValorMonetario($precoFinal);
        $valorSinal = $this->normalizarValorMonetario($sinal);

        return $valorTotal > 0 && $valorSinal > 0 && $valorSinal < ($valorTotal / 2);
    }

    private function adicionarFiltroSemAcento($query, string $coluna, string $termo): void
    {
        if ($termo === '') {
            return;
        }

        $query->whereRaw($this->expressaoSemAcento($coluna) . ' like ?', ['%' . $termo . '%']);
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
