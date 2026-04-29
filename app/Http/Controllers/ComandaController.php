<?php

namespace App\Http\Controllers;

use App\Actions\Historico\RegistrarHistoricoAction;
use App\Models\Comanda;
use App\Models\Cliente;
use App\Models\Servico;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ComandaController extends Controller
{
    public function index()
    {
        $this->authorizePermission('ver-os');

        $search = request('search');
        $sort = request('sort', 'created_at');
        $direction = request('direction', 'desc');

        $allowedSorts = ['id', 'cliente', 'preco_final', 'sinal', 'tipo_pagamento', 'status', 'created_at'];

        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'created_at';
        }

        if (!in_array($direction, ['asc', 'desc'], true)) {
            $direction = 'desc';
        }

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

        if ($sort === 'cliente') {
            $query->leftJoin('clientes', 'clientes.id', '=', 'comandas.cliente_id')
                ->select('comandas.*')
                ->orderBy('clientes.nome', $direction);
        } else {
            $query->orderBy('comandas.' . $sort, $direction);
        }

        $comandas = $query->paginate(10)->withQueryString();

        //$comandas = Comanda::with(['cliente', 'servico'])->orderBy('created_at', 'desc')->get();
        return view('comandas.index', compact('comandas', 'search', 'sort', 'direction'));
    }

    public function entregues()
    {
        $this->authorizePermission('ver-os');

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

        $comandas = $query->with(['cliente', 'servico', 'itens'])->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('comandas.entregues', compact('comandas', 'search'));
    }

    public function canceladas()
    {
        $this->authorizePermission('ver-os');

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

        $comandas = $query->with(['cliente', 'servico', 'itens'])->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return view('comandas.canceladas', compact('comandas', 'search'));
    }

    public function create()
    {
        $this->authorizePermission('criar-os');

        $clientes = Cliente::orderBy('nome')->get();
        $servicos = Servico::orderBy('nome')->get();
        return view('comandas.create', compact('clientes', 'servicos'));
    }

    public function store(Request $request, RegistrarHistoricoAction $registrarHistorico)
    {
        $this->authorizePermission('criar-os');

        $servicosSanitizados = collect($request->input('servicos', []))
            ->map(function ($item) {
                return [
                    'servico_id' => $item['servico_id'] ?? null,
                    'valor' => $this->normalizarValorMonetario($item['valor'] ?? null),
                    'quantidade' => $item['quantidade'] ?? 1,
                ];
            })
            ->values()
            ->all();

        $request->merge([
            'preco_final' => $this->normalizarValorMonetario($request->input('preco_final')),
            'sinal' => $this->normalizarValorMonetario($request->input('sinal')),
            'valor_parcela' => $this->normalizarValorMonetario($request->input('valor_parcela')),
            'quantidade_parcelas' => (int) ($request->input('quantidade_parcelas', 1)),
            'servicos' => $servicosSanitizados,
        ]);

        $data = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'servicos' => 'required|array|min:1',
            'servicos.*.servico_id' => 'required|exists:servicos,id',
            'servicos.*.valor' => 'required|numeric|min:0',
            'servicos.*.quantidade' => 'nullable|integer|min:1',
            'descricao' => 'nullable|string',
            'justificativa' => ['required', 'string', 'max:1000', 'regex:/.*\S.*/'],
            'preco_final' => 'nullable|numeric|min:0',
            'sinal' => 'nullable|numeric|min:0',
            'valor_parcela' => 'nullable|numeric|min:0',
            'quantidade_parcelas' => 'required_if:tipo_pagamento,Crédito|integer|min:1|max:50',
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
                'valor' => round((float) $item['valor'], 2),
                'quantidade' => max(1, (int) ($item['quantidade'] ?? 1)),
                'ordem' => $index + 1,
            ];
        })->all();

        $totalCalculado = $this->somarTotalItens($itens);
        $precoFinal = isset($data['preco_final']) ? (float) $data['preco_final'] : $totalCalculado;
        $sinal = isset($data['sinal']) ? round((float) $data['sinal'], 2) : null;
        $quantidadeParcelas = $this->normalizarQuantidadeParcelas($data['tipo_pagamento'] ?? null, $data['quantidade_parcelas'] ?? 1);

        if (($data['tipo_pagamento'] ?? null) === 'Crédito' && $quantidadeParcelas === 1) {
            $sinal = round($precoFinal, 2);
        }

        $valorParcela = $this->calcularValorParcela((string) $precoFinal, $sinal !== null ? (string) $sinal : null, $data['tipo_pagamento'] ?? null, $quantidadeParcelas);
        $this->validarSinalNaoSuperiorAoTotal($precoFinal, $data['sinal'] ?? null);
        $deveExibirAvisoSinal = $this->sinalAbaixoDeMetade($precoFinal, $data['sinal'] ?? null);
        $servicoPrincipal = $itens[0]['servico_id'] ?? null;

        $comanda = Comanda::create([
            'cliente_id' => $data['cliente_id'],
            'servico_id' => $servicoPrincipal,
            'descricao' => $data['descricao'] ?? null,
            'preco_final' => round($precoFinal, 2),
            'sinal' => $sinal,
            'valor_parcela' => $valorParcela,
            'quantidade_parcelas' => $quantidadeParcelas,
            'tipo_pagamento' => $data['tipo_pagamento'] ?? null,
            'status' => $data['status'] ?? null,
        ]);

        $comanda->itens()->createMany($itens);

        $registrarHistorico->execute([
            'nome_tabela' => 'comandas',
            'tipo_acao' => 'create',
            'descricao' => 'Criacao de ordem de servico',
            'user_id' => (int) $request->user()?->id,
            'user_nome' => (string) ($request->user()?->name ?? 'Sistema'),
            'registro' => $this->historicoSnapshot($comanda),
            'anterior' => null,
            'justificativa' => $data['justificativa'] ?? null,
        ]);

        $redirect = redirect('/comandas')->with("msg", "Comanda criada com sucesso.");

        if ($deveExibirAvisoSinal) {
            $redirect->with('warning', 'Comanda criada com sinal abaixo de 50% do valor total.');
        }

        return $redirect;
    }

    public function edit(string $id)
    {
        $this->authorizePermission('editar-os');

        $comanda = Comanda::with('itens')->findOrFail($id);
        $clientes = Cliente::orderBy('nome')->get();
        $servicos = Servico::orderBy('nome')->get();

        $itensParaFormulario = $comanda->itens
            ->map(function ($item) {
                return [
                    'servico_id' => $item->servico_id,
                    'valor' => $this->formatarMoeda((float) $item->valor),
                    'quantidade' => $item->quantidade ?? 1,
                ];
            })
            ->values();

        if ($itensParaFormulario->isEmpty() && $comanda->servico_id) {
            $itensParaFormulario = collect([
                [
                    'servico_id' => $comanda->servico_id,
                    'valor' => $this->formatarMoeda((float) $comanda->preco_final),
                    'quantidade' => 1,
                ]
            ]);
        }

        return view('comandas.edit', compact('comanda', 'clientes', 'servicos', 'itensParaFormulario'));
    }

    public function update(Request $request, string $id, RegistrarHistoricoAction $registrarHistorico)
    {
        $this->authorizePermission('editar-os');

        $comanda = Comanda::findOrFail($id);
        $anterior = $this->historicoSnapshot($comanda);

        $servicosSanitizados = collect($request->input('servicos', []))
            ->map(function ($item) {
                return [
                    'servico_id' => $item['servico_id'] ?? null,
                    'valor' => $this->normalizarValorMonetario($item['valor'] ?? null),
                    'quantidade' => $item['quantidade'] ?? 1,
                ];
            })
            ->values()
            ->all();

        $request->merge([
            'preco_final' => $this->normalizarValorMonetario($request->input('preco_final')),
            'sinal' => $this->normalizarValorMonetario($request->input('sinal')),
            'valor_parcela' => $this->normalizarValorMonetario($request->input('valor_parcela')),
            'quantidade_parcelas' => (int) ($request->input('quantidade_parcelas', 1)),
            'servicos' => $servicosSanitizados,
        ]);

        $data = $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'servicos' => 'required|array|min:1',
            'servicos.*.servico_id' => 'required|exists:servicos,id',
            'servicos.*.valor' => 'required|numeric|min:0',
            'servicos.*.quantidade' => 'nullable|integer|min:1',
            'descricao' => 'nullable|string',
            'justificativa' => ['required', 'string', 'max:1000', 'regex:/.*\S.*/'],
            'preco_final' => 'nullable|numeric|min:0',
            'sinal' => 'nullable|numeric|min:0',
            'valor_parcela' => 'nullable|numeric|min:0',
            'quantidade_parcelas' => 'required_if:tipo_pagamento,Crédito|integer|min:1|max:50',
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
                'valor' => round((float) $item['valor'], 2),
                'quantidade' => max(1, (int) ($item['quantidade'] ?? 1)),
                'ordem' => $index + 1,
            ];
        })->all();

        $totalCalculado = $this->somarTotalItens($itens);
        $precoFinal = isset($data['preco_final']) ? (float) $data['preco_final'] : $totalCalculado;
        $sinal = isset($data['sinal']) ? round((float) $data['sinal'], 2) : null;
        $quantidadeParcelas = $this->normalizarQuantidadeParcelas($data['tipo_pagamento'] ?? null, $data['quantidade_parcelas'] ?? 1);

        if (($data['tipo_pagamento'] ?? null) === 'Crédito' && $quantidadeParcelas === 1) {
            $sinal = round($precoFinal, 2);
        }

        $valorParcela = $this->calcularValorParcela((string) $precoFinal, $sinal !== null ? (string) $sinal : null, $data['tipo_pagamento'] ?? null, $quantidadeParcelas);
        $this->validarSinalNaoSuperiorAoTotal($precoFinal, $data['sinal'] ?? null);
        $deveExibirAvisoSinal = $this->sinalAbaixoDeMetade($precoFinal, $data['sinal'] ?? null);
        $servicoPrincipal = $itens[0]['servico_id'] ?? null;

        $comanda->update([
            'cliente_id' => $data['cliente_id'],
            'servico_id' => $servicoPrincipal,
            'descricao' => $data['descricao'] ?? null,
            'preco_final' => round($precoFinal, 2),
            'sinal' => $sinal,
            'valor_parcela' => $valorParcela,
            'quantidade_parcelas' => $quantidadeParcelas,
            'tipo_pagamento' => $data['tipo_pagamento'] ?? null,
            'status' => $data['status'] ?? null,
        ]);

        $comanda->itens()->delete();
        $comanda->itens()->createMany($itens);

        $registrarHistorico->execute([
            'nome_tabela' => 'comandas',
            'tipo_acao' => 'update',
            'descricao' => 'Atualizacao de ordem de servico',
            'user_id' => (int) $request->user()?->id,
            'user_nome' => (string) ($request->user()?->name ?? 'Sistema'),
            'registro' => $this->historicoSnapshot($comanda),
            'anterior' => $anterior,
            'justificativa' => $data['justificativa'],
        ]);

        $redirect = redirect('/comandas')->with("msg", "Comanda atualizado com sucesso.");

        if ($deveExibirAvisoSinal) {
            $redirect->with('warning', 'Comanda atualizada com sinal abaixo de 50% do valor total.');
        }

        return $redirect;
    }

    public function destroy(Request $request, string $id, RegistrarHistoricoAction $registrarHistorico)
    {
        $this->authorizePermission('excluir-os');

        $validated = $request->validate([
            'justificativa' => ['required', 'string', 'max:1000', 'regex:/.*\S.*/'],
        ]);

        $comanda = Comanda::findOrFail($id);
        $anterior = $this->historicoSnapshot($comanda);
        $comanda->delete();

        $registrarHistorico->execute([
            'nome_tabela' => 'comandas',
            'tipo_acao' => 'delete',
            'descricao' => 'Exclusao de ordem de servico',
            'user_id' => (int) $request->user()?->id,
            'user_nome' => (string) ($request->user()?->name ?? 'Sistema'),
            'registro' => null,
            'anterior' => $anterior,
            'justificativa' => $validated['justificativa'],
        ]);

        return redirect('/comandas')->with("msg", "Comanda excluida com sucesso.");
    }

    /**
     * @return array<string, mixed>
     */
    private function historicoSnapshot(Comanda $comanda): array
    {
        return $comanda->fresh(['cliente', 'servico', 'itens'])?->toArray() ?? $comanda->toArray();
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

        return round((float) $limpo, 2);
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

    private function calcularValorParcela(?string $precoFinal, ?string $sinal, ?string $tipoPagamento, int $quantidadeParcelas): float
    {
        $valorTotal = $this->normalizarValorMonetario($precoFinal);
        $valorSinal = $this->normalizarValorMonetario($sinal);
        $saldo = max($valorTotal - $valorSinal, 0);

        if ($tipoPagamento !== 'Crédito') {
            return round($saldo, 2);
        }

        if ($quantidadeParcelas === 1) {
            return 0.0;
        }

        $divisor = max($quantidadeParcelas - 1, 1);

        return round($saldo / $divisor, 2);
    }

    private function normalizarQuantidadeParcelas(?string $tipoPagamento, $quantidadeParcelas): int
    {
        if ($tipoPagamento !== 'Crédito') {
            return 1;
        }

        $quantidade = (int) $quantidadeParcelas;

        if ($quantidade < 1) {
            return 1;
        }

        if ($quantidade > 50) {
            return 50;
        }

        return $quantidade;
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
            'á' => 'a',
            'à' => 'a',
            'ã' => 'a',
            'â' => 'a',
            'ä' => 'a',
            'é' => 'e',
            'è' => 'e',
            'ẽ' => 'e',
            'ê' => 'e',
            'ë' => 'e',
            'í' => 'i',
            'ì' => 'i',
            'ĩ' => 'i',
            'î' => 'i',
            'ï' => 'i',
            'ó' => 'o',
            'ò' => 'o',
            'õ' => 'o',
            'ô' => 'o',
            'ö' => 'o',
            'ú' => 'u',
            'ù' => 'u',
            'ũ' => 'u',
            'û' => 'u',
            'ü' => 'u',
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
            'á' => 'a',
            'à' => 'a',
            'ã' => 'a',
            'â' => 'a',
            'ä' => 'a',
            'é' => 'e',
            'è' => 'e',
            'ẽ' => 'e',
            'ê' => 'e',
            'ë' => 'e',
            'í' => 'i',
            'ì' => 'i',
            'ĩ' => 'i',
            'î' => 'i',
            'ï' => 'i',
            'ó' => 'o',
            'ò' => 'o',
            'õ' => 'o',
            'ô' => 'o',
            'ö' => 'o',
            'ú' => 'u',
            'ù' => 'u',
            'ũ' => 'u',
            'û' => 'u',
            'ü' => 'u',
            'ç' => 'c',
        ]);
    }
}
