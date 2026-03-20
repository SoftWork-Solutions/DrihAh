<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\AberturaCaixa;
use App\Models\CaixaPagamento;
use App\Models\Cliente;
use App\Models\Pagamento;
use App\Models\Recebimento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class FinanceiroController extends Controller
{
    public function index()
    {
        $saldo = 0;
        if ($this->hasAberturaCaixaTable()) {
            $saldo = AberturaCaixa::latest('created_at')->first()?->saldo ?? 0;
        }

        $totalPagar = Pagamento::sum('valor');
        $totalReceber = Recebimento::sum('valor');

        return view('financeiro.index', compact('saldo', 'totalPagar', 'totalReceber'));
    }

    public function abrirCaixa()
    {
        $last = null;
        if ($this->hasAberturaCaixaTable()) {
            $last = AberturaCaixa::latest('created_at')->first();
        }

        return view('financeiro.abertura_caixa', [
            'last' => $last,
        ]);
    }

    public function salvarAberturaCaixa(Request $request)
    {
        if (! $this->hasAberturaCaixaTable()) {
            return redirect()->route('financeiro.abertura_caixa')->with('msg', 'Tabela de abertura de caixa não está disponível neste schema.');
        }

        $request->validate([
            'cash' => 'required|numeric',
        ]);

        AberturaCaixa::create([
            'saldo' => $request->input('cash'),
            'nome' => Auth::user()?->name ?? 'Usuário',
        ]);

        return redirect()->route('financeiro.abertura_caixa')->with('msg', 'Caixa aberto com R$ ' . number_format($request->input('cash'), 2, ',', '.'));
    }

    public function contasPagar()
    {
        $bills = Pagamento::orderBy('data_prevista_pagamento')->get();

        return view('financeiro.contas_pagar', compact('bills'));
    }

    public function salvarContaPagar(Request $request)
    {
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

        return redirect()->route('financeiro.contas_pagar')->with('msg', 'Conta a pagar cadastrada.');
    }

    public function gerenciarPagamentos()
    {
        $bills = Pagamento::orderBy('data_prevista_pagamento')->get();

        return view('financeiro.gerenciar_pagamentos', compact('bills'));
    }

    public function editarContaPagar(int $id)
    {
        $bill = Pagamento::findOrFail($id);

        return view('financeiro.editar_conta_pagar', compact('bill'));
    }

    public function atualizarContaPagar(Request $request, int $id)
    {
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

        return redirect()->route('financeiro.gerenciar_pagamentos')->with('msg', 'Conta a pagar atualizada.');
    }

    public function contasReceber()
    {
        $bills = Recebimento::orderBy('data_recebimento')->get();

        return view('financeiro.contas_receber', compact('bills'));
    }

    public function salvarContaReceber(Request $request)
    {
        $request->validate([
            'description' => 'required|string',
            'value' => 'required|numeric',
            'date' => 'required|date',
            'payment_method' => 'nullable|in:dinheiro,credito,debito,pix,transferencia,outro',
            'notes' => 'nullable|string|max:1000',
        ]);

        Recebimento::create([
            'descricao' => $request->input('description'),
            'valor' => $request->input('value'),
            'data_recebimento' => $request->input('date'),
            'tipo_pagamento' => $request->input('payment_method', 'dinheiro'),
            'observacoes' => $request->input('notes'),
        ]);

        return redirect()->route('financeiro.contas_receber')->with('msg', 'Conta a receber cadastrada.');
    }

    public function gerenciarRecebimentos()
    {
        $bills = Recebimento::orderBy('data_recebimento')->get();

        return view('financeiro.gerenciar_recebimentos', compact('bills'));
    }

    public function editarContaReceber(int $id)
    {
        $bill = Recebimento::findOrFail($id);

        return view('financeiro.editar_conta_receber', compact('bill'));
    }

    public function atualizarContaReceber(Request $request, int $id)
    {
        $request->validate([
            'description' => 'required|string',
            'value' => 'required|numeric',
            'date' => 'required|date',
            'payment_method' => 'nullable|in:dinheiro,credito,debito,pix,transferencia,outro',
            'notes' => 'nullable|string|max:1000',
        ]);

        $bill = Recebimento::findOrFail($id);
        $bill->update([
            'descricao' => $request->input('description'),
            'valor' => $request->input('value'),
            'data_recebimento' => $request->input('date'),
            'tipo_pagamento' => $request->input('payment_method', $bill->tipo_pagamento ?? 'dinheiro'),
            'observacoes' => $request->input('notes', $bill->observacoes),
        ]);

        return redirect()->route('financeiro.gerenciar_recebimentos')->with('msg', 'Conta a receber atualizada.');
    }

    public function pagamentosCaixa()
    {
        $payments = collect();
        if ($this->hasCaixaPagamentoTable()) {
            $payments = CaixaPagamento::with('cliente')->orderByDesc('created_at')->get();
        }

        $clientes = Cliente::orderBy('nome')->get();

        return view('financeiro.pagamentos_caixa', compact('payments', 'clientes'));
    }

    public function salvarPagamentoCaixa(Request $request)
    {
        if (! $this->hasCaixaPagamentoTable()) {
            return redirect()->route('financeiro.pagamentos_caixa')->with('msg', 'Tabela de pagamentos em caixa não está disponível neste schema.');
        }

        $request->validate([
            'client_id' => 'nullable|exists:clientes,id',
            'total' => 'required|numeric',
            'discount' => 'required|numeric',
            'payment' => 'required|numeric',
        ]);

        $change = $request->input('payment') - $request->input('total');

        CaixaPagamento::create([
            'cliente_id' => $request->input('client_id'),
            'total' => $request->input('total'),
            'desconto' => $request->input('discount'),
            'tipo_pagamento' => 'dinheiro',
            'troco' => $change,
        ]);

        return redirect()->route('financeiro.pagamentos_caixa')->with('msg', 'Pagamento registrado.');
    }

    public function pagamentoAvulso()
    {
        $clientes = Cliente::orderBy('nome')->get();

        return view('financeiro.pagamento_avulso', compact('clientes'));
    }

    public function salvarPagamentoAvulso(Request $request)
    {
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

        return redirect()->route('financeiro.pagamento_avulso')->with('msg', 'Pagamento único registrado com sucesso!');
    }

    public function recebimentoAvulso()
    {
        $clientes = Cliente::orderBy('nome')->get();

        return view('financeiro.recebimento_avulso', compact('clientes'));
    }

    public function salvarRecebimentoAvulso(Request $request)
    {
        $request->validate([
            'description' => 'required|string|max:255',
            'value' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'payment_method' => 'required|in:dinheiro,credito,debito,pix,transferencia,outro',
            'notes' => 'nullable|string|max:1000',
        ]);

        Recebimento::create([
            'descricao' => $request->input('description'),
            'valor' => $request->input('value'),
            'data_recebimento' => $request->input('date'),
            'tipo_pagamento' => $request->input('payment_method'),
            'observacoes' => $request->input('notes'),
        ]);

        return redirect()->route('financeiro.recebimento_avulso')->with('msg', 'Recebimento único registrado com sucesso!');
    }

    public function relatorios()
    {
        return view('financeiro.relatorios');
    }

    public function relatorioDia()
    {
        $today = now()->toDateString();

        $caixaTotals = null;
        if ($this->hasCaixaPagamentoTable()) {
            $caixaTotals = CaixaPagamento::whereDate('created_at', $today)
                ->selectRaw('SUM(total) as total, SUM(desconto) as discount, SUM(troco) as troco')
                ->first();
        }

        $pagamentosTotals = Pagamento::whereDate('data_prevista_pagamento', $today)
            ->selectRaw('SUM(valor) as total')
            ->first();

        $recebimentosTotals = Recebimento::whereDate('data_recebimento', $today)
            ->selectRaw('SUM(valor) as total')
            ->first();

        return view('financeiro.relatorio_dia', [
            'total' => $caixaTotals->total ?? 0,
            'discount' => $caixaTotals->discount ?? 0,
            'troco' => $caixaTotals->troco ?? 0,
            'credits' => $recebimentosTotals->total ?? 0,
            'debits' => $pagamentosTotals->total ?? 0,
            'revenue' => ($recebimentosTotals->total ?? 0) - ($pagamentosTotals->total ?? 0),
        ]);
    }

    public function relatorioSemana()
    {
        $diasSemana = ['domingo', 'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sábado'];
        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();

        $data = [];
        for ($day = $weekStart->copy(); $day->lte($weekEnd); $day->addDay()) {
            $caixaTotals = null;
            if ($this->hasCaixaPagamentoTable()) {
                $caixaTotals = CaixaPagamento::whereDate('created_at', $day)
                    ->selectRaw('SUM(total) as total, SUM(desconto) as discount, SUM(troco) as troco')
                    ->first();
            }

            $pagamentosTotals = Pagamento::whereDate('data_prevista_pagamento', $day)
                ->selectRaw('SUM(valor) as total')
                ->first();

            $recebimentosTotals = Recebimento::whereDate('data_recebimento', $day)
                ->selectRaw('SUM(valor) as total')
                ->first();

            $data[] = [
                'label' => $diasSemana[$day->dayOfWeek],
                'total' => $caixaTotals->total ?? 0,
                'discount' => $caixaTotals->discount ?? 0,
                'troco' => $caixaTotals->troco ?? 0,
                'credits' => $recebimentosTotals->total ?? 0,
                'debits' => $pagamentosTotals->total ?? 0,
                'revenue' => ($recebimentosTotals->total ?? 0) - ($pagamentosTotals->total ?? 0),
            ];
        }

        return view('financeiro.relatorio_semana', [
            'week' => $data,
        ]);
    }

    public function relatorioMes()
    {
        $start = now()->startOfMonth();
        $end = now()->endOfMonth();

        $data = [];
        for ($date = $start->copy(); $date->lte($end); $date->addWeek()) {
            $weekEnd = $date->copy()->endOfWeek();

            $caixaTotals = null;
            if ($this->hasCaixaPagamentoTable()) {
                $caixaTotals = CaixaPagamento::whereBetween('created_at', [$date, $weekEnd])
                    ->selectRaw('SUM(total) as total, SUM(desconto) as discount, SUM(troco) as troco')
                    ->first();
            }

            $pagamentosTotals = Pagamento::whereBetween('data_prevista_pagamento', [$date, $weekEnd])
                ->selectRaw('SUM(valor) as total')
                ->first();

            $recebimentosTotals = Recebimento::whereBetween('data_recebimento', [$date, $weekEnd])
                ->selectRaw('SUM(valor) as total')
                ->first();

            $data[] = [
                'label' => $date->translatedFormat('W').'ª Semana',
                'total' => $caixaTotals->total ?? 0,
                'discount' => $caixaTotals->discount ?? 0,
                'troco' => $caixaTotals->troco ?? 0,
                'credits' => $recebimentosTotals->total ?? 0,
                'debits' => $pagamentosTotals->total ?? 0,
                'revenue' => ($recebimentosTotals->total ?? 0) - ($pagamentosTotals->total ?? 0),
            ];
        }

        return view('financeiro.relatorio_mes', [
            'weeks' => $data,
        ]);
    }

    public function relatorioAno()
    {
        $meses = ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];
        $data = [];
        for ($m = 1; $m <= 12; $m++) {
            $start = now()->startOfYear()->month($m);
            $end = $start->copy()->endOfMonth();

            $caixaTotals = null;
            if ($this->hasCaixaPagamentoTable()) {
                $caixaTotals = CaixaPagamento::whereBetween('created_at', [$start, $end])
                    ->selectRaw('SUM(total) as total, SUM(desconto) as discount, SUM(troco) as troco')
                    ->first();
            }

            $pagamentosTotals = Pagamento::whereBetween('data_prevista_pagamento', [$start, $end])
                ->selectRaw('SUM(valor) as total')
                ->first();

            $recebimentosTotals = Recebimento::whereBetween('data_recebimento', [$start, $end])
                ->selectRaw('SUM(valor) as total')
                ->first();

            $data[] = [
                'label' => $meses[$m - 1],
                'total' => $caixaTotals->total ?? 0,
                'discount' => $caixaTotals->discount ?? 0,
                'troco' => $caixaTotals->troco ?? 0,
                'credits' => $recebimentosTotals->total ?? 0,
                'debits' => $pagamentosTotals->total ?? 0,
                'revenue' => ($recebimentosTotals->total ?? 0) - ($pagamentosTotals->total ?? 0),
            ];
        }

        return view('financeiro.relatorio_ano', [
            'months' => $data,
        ]);
    }

    public function relatorioPeriodo(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'start_date' => 'required|date',
                'end_date' => 'required|date',
            ]);

            $start = $request->input('start_date');
            $end = $request->input('end_date');

            $caixaData = collect();
            if ($this->hasCaixaPagamentoTable()) {
                $caixaData = CaixaPagamento::whereBetween('created_at', [$start, $end])
                    ->selectRaw('DATE(created_at) as date, SUM(total) as total, SUM(desconto) as discount, SUM(troco) as troco')
                    ->groupBy('date')
                    ->orderBy('date')
                    ->get()
                    ->keyBy('date');
            }

            $pagamentosData = Pagamento::whereBetween('data_prevista_pagamento', [$start, $end])
                ->selectRaw('DATE(data_prevista_pagamento) as date, SUM(valor) as debits')
                ->groupBy('date')
                ->orderBy('date')
                ->get()
                ->keyBy('date');

            $recebimentosData = Recebimento::whereBetween('data_recebimento', [$start, $end])
                ->selectRaw('DATE(data_recebimento) as date, SUM(valor) as credits')
                ->groupBy('date')
                ->orderBy('date')
                ->get()
                ->keyBy('date');

            $allDates = collect(array_merge(
                $caixaData->keys()->toArray(),
                $pagamentosData->keys()->toArray(),
                $recebimentosData->keys()->toArray()
            ))->unique()->sort();

            $periodData = collect();
            foreach ($allDates as $date) {
                $caixa = $caixaData->get($date);
                $pagamentos = $pagamentosData->get($date);
                $recebimentos = $recebimentosData->get($date);

                $periodData->push([
                    'date' => $date,
                    'total' => $caixa->total ?? 0,
                    'discount' => $caixa->discount ?? 0,
                    'troco' => $caixa->troco ?? 0,
                    'credits' => $recebimentos->credits ?? 0,
                    'debits' => $pagamentos->debits ?? 0,
                    'revenue' => ($recebimentos->credits ?? 0) - ($pagamentos->debits ?? 0),
                ]);
            }

            return view('financeiro.relatorio_periodo', [
                'period' => $periodData,
            ]);
        }

        return view('financeiro.relatorio_periodo', [
            'period' => collect(),
        ]);
    }

    private function hasAberturaCaixaTable(): bool
    {
        return Schema::hasTable('abertura_caixa');
    }

    private function hasCaixaPagamentoTable(): bool
    {
        return Schema::hasTable('caixa_pagamento');
    }
}
