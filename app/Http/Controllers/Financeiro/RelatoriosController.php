<?php

namespace App\Http\Controllers\Financeiro;

use App\Http\Controllers\Controller;
use App\Models\CaixaPagamento;
use App\Models\Pagamento;
use App\Models\Recebimento;
use App\Models\SaidaRecorrente;
use App\Models\RecebimentoRecorrente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class RelatoriosController extends Controller
{
    public function relatorios()
    {
        $this->authorizePermission('ver-orcamentos');

        return view('financeiro.relatorios.relatorios');
    }

    public function relatorioDia()
    {
        $this->authorizePermission('ver-orcamentos');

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

        // Saídas Recorrentes (ativas no dia)
        $saidasRecorrentesTotals = SaidaRecorrente::where('created_at', '<=', $today)
            ->where(function ($query) use ($today) {
                $query->whereNull('data_encerramento_recorrencia')
                    ->orWhere('data_encerramento_recorrencia', '>=', $today);
            })
            ->selectRaw('SUM(valor_parcela) as total')
            ->first();

        // Recebimentos Recorrentes (ativos no dia)
        $recebimentosRecorrentesTotals = RecebimentoRecorrente::where('created_at', '<=', $today)
            ->where(function ($query) use ($today) {
                $query->whereNull('data_encerramento_recorrencia')
                    ->orWhere('data_encerramento_recorrencia', '>=', $today);
            })
            ->selectRaw('SUM(valor_parcela) as total')
            ->first();

        $totalCredits = ($recebimentosTotals->total ?? 0) + ($recebimentosRecorrentesTotals->total ?? 0);
        $totalDebits = ($pagamentosTotals->total ?? 0) + ($saidasRecorrentesTotals->total ?? 0);

        return view('financeiro.relatorios.relatorio_dia', [
            'total' => $caixaTotals->total ?? 0,
            'discount' => $caixaTotals->discount ?? 0,
            'troco' => $caixaTotals->troco ?? 0,
            'credits' => $totalCredits,
            'debits' => $totalDebits,
            'revenue' => $totalCredits - $totalDebits,
        ]);
    }

    public function relatorioSemana()
    {
        $this->authorizePermission('ver-orcamentos');

        $diasSemana = ['domingo', 'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sábado'];
        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();

        $data = [];
        for ($day = $weekStart->copy(); $day->lte($weekEnd); $day->addDay()) {
            $dayString = $day->toDateString();
            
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

            // Saídas Recorrentes (ativas no dia)
            $saidasRecorrentesTotals = SaidaRecorrente::where('created_at', '<=', $dayString)
                ->where(function ($query) use ($dayString) {
                    $query->whereNull('data_encerramento_recorrencia')
                        ->orWhere('data_encerramento_recorrencia', '>=', $dayString);
                })
                ->selectRaw('SUM(valor_parcela) as total')
                ->first();

            // Recebimentos Recorrentes (ativos no dia)
            $recebimentosRecorrentesTotals = RecebimentoRecorrente::where('created_at', '<=', $dayString)
                ->where(function ($query) use ($dayString) {
                    $query->whereNull('data_encerramento_recorrencia')
                        ->orWhere('data_encerramento_recorrencia', '>=', $dayString);
                })
                ->selectRaw('SUM(valor_parcela) as total')
                ->first();

            $totalCredits = ($recebimentosTotals->total ?? 0) + ($recebimentosRecorrentesTotals->total ?? 0);
            $totalDebits = ($pagamentosTotals->total ?? 0) + ($saidasRecorrentesTotals->total ?? 0);

            $data[] = [
                'label' => $diasSemana[$day->dayOfWeek],
                'total' => $caixaTotals->total ?? 0,
                'discount' => $caixaTotals->discount ?? 0,
                'troco' => $caixaTotals->troco ?? 0,
                'credits' => $totalCredits,
                'debits' => $totalDebits,
                'revenue' => $totalCredits - $totalDebits,
            ];
        }

        return view('financeiro.relatorios.relatorio_semana', [
            'week' => $data,
        ]);
    }

    public function relatorioMes()
    {
        $this->authorizePermission('ver-orcamentos');

        $start = now()->startOfMonth();
        $end = now()->endOfMonth();

        $data = [];
        for ($date = $start->copy(); $date->lte($end); $date->addWeek()) {
            $weekEnd = $date->copy()->endOfWeek();
            $dateString = $date->toDateString();
            $weekEndString = $weekEnd->toDateString();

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

            // Saídas Recorrentes (ativas na semana)
            $saidasRecorrentesTotals = SaidaRecorrente::where('created_at', '<=', $weekEndString)
                ->where(function ($query) use ($dateString) {
                    $query->whereNull('data_encerramento_recorrencia')
                        ->orWhere('data_encerramento_recorrencia', '>=', $dateString);
                })
                ->selectRaw('SUM(valor_parcela) as total')
                ->first();

            // Recebimentos Recorrentes (ativos na semana)
            $recebimentosRecorrentesTotals = RecebimentoRecorrente::where('created_at', '<=', $weekEndString)
                ->where(function ($query) use ($dateString) {
                    $query->whereNull('data_encerramento_recorrencia')
                        ->orWhere('data_encerramento_recorrencia', '>=', $dateString);
                })
                ->selectRaw('SUM(valor_parcela) as total')
                ->first();

            $totalCredits = ($recebimentosTotals->total ?? 0) + ($recebimentosRecorrentesTotals->total ?? 0);
            $totalDebits = ($pagamentosTotals->total ?? 0) + ($saidasRecorrentesTotals->total ?? 0);

            $data[] = [
                'label' => $date->translatedFormat('W').'ª Semana',
                'total' => $caixaTotals->total ?? 0,
                'discount' => $caixaTotals->discount ?? 0,
                'troco' => $caixaTotals->troco ?? 0,
                'credits' => $totalCredits,
                'debits' => $totalDebits,
                'revenue' => $totalCredits - $totalDebits,
            ];
        }

        return view('financeiro.relatorios.relatorio_mes', [
            'weeks' => $data,
        ]);
    }

    public function relatorioAno()
    {
        $this->authorizePermission('ver-orcamentos');

        $meses = ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];
        $data = [];
        for ($m = 1; $m <= 12; $m++) {
            $start = now()->startOfYear()->month($m);
            $end = $start->copy()->endOfMonth();
            $startString = $start->toDateString();
            $endString = $end->toDateString();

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

            // Saídas Recorrentes (ativas no mês)
            $saidasRecorrentesTotals = SaidaRecorrente::where('created_at', '<=', $endString)
                ->where(function ($query) use ($startString) {
                    $query->whereNull('data_encerramento_recorrencia')
                        ->orWhere('data_encerramento_recorrencia', '>=', $startString);
                })
                ->selectRaw('SUM(valor_parcela) as total')
                ->first();

            // Recebimentos Recorrentes (ativos no mês)
            $recebimentosRecorrentesTotals = RecebimentoRecorrente::where('created_at', '<=', $endString)
                ->where(function ($query) use ($startString) {
                    $query->whereNull('data_encerramento_recorrencia')
                        ->orWhere('data_encerramento_recorrencia', '>=', $startString);
                })
                ->selectRaw('SUM(valor_parcela) as total')
                ->first();

            $totalCredits = ($recebimentosTotals->total ?? 0) + ($recebimentosRecorrentesTotals->total ?? 0);
            $totalDebits = ($pagamentosTotals->total ?? 0) + ($saidasRecorrentesTotals->total ?? 0);

            $data[] = [
                'label' => $meses[$m - 1],
                'total' => $caixaTotals->total ?? 0,
                'discount' => $caixaTotals->discount ?? 0,
                'troco' => $caixaTotals->troco ?? 0,
                'credits' => $totalCredits,
                'debits' => $totalDebits,
                'revenue' => $totalCredits - $totalDebits,
            ];
        }

        return view('financeiro.relatorios.relatorio_ano', [
            'months' => $data,
        ]);
    }

    public function relatorioPeriodo(Request $request)
    {
        $this->authorizePermission('ver-orcamentos');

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

            // Saídas Recorrentes (ativas no período)
            $saidasRecorrentesData = SaidaRecorrente::where('created_at', '<=', $end)
                ->where(function ($query) use ($start) {
                    $query->whereNull('data_encerramento_recorrencia')
                        ->orWhere('data_encerramento_recorrencia', '>=', $start);
                })
                ->selectRaw('DATE(created_at) as date, SUM(valor_parcela) as debits')
                ->groupBy('date')
                ->orderBy('date')
                ->get()
                ->keyBy('date');

            // Recebimentos Recorrentes (ativos no período)
            $recebimentosRecorrentesData = RecebimentoRecorrente::where('created_at', '<=', $end)
                ->where(function ($query) use ($start) {
                    $query->whereNull('data_encerramento_recorrencia')
                        ->orWhere('data_encerramento_recorrencia', '>=', $start);
                })
                ->selectRaw('DATE(created_at) as date, SUM(valor_parcela) as credits')
                ->groupBy('date')
                ->orderBy('date')
                ->get()
                ->keyBy('date');

            $allDates = collect(array_merge(
                $caixaData->keys()->toArray(),
                $pagamentosData->keys()->toArray(),
                $recebimentosData->keys()->toArray(),
                $saidasRecorrentesData->keys()->toArray(),
                $recebimentosRecorrentesData->keys()->toArray()
            ))->unique()->sort();

            $periodData = collect();
            foreach ($allDates as $date) {
                $caixa = $caixaData->get($date);
                $pagamentos = $pagamentosData->get($date);
                $recebimentos = $recebimentosData->get($date);
                $saidasRecorrentes = $saidasRecorrentesData->get($date);
                $recebimentosRecorrentes = $recebimentosRecorrentesData->get($date);

                $totalCredits = ($recebimentos->credits ?? 0) + ($recebimentosRecorrentes->credits ?? 0);
                $totalDebits = ($pagamentos->debits ?? 0) + ($saidasRecorrentes->debits ?? 0);

                $periodData->push([
                    'date' => $date,
                    'total' => $caixa->total ?? 0,
                    'discount' => $caixa->discount ?? 0,
                    'troco' => $caixa->troco ?? 0,
                    'credits' => $totalCredits,
                    'debits' => $totalDebits,
                    'revenue' => $totalCredits - $totalDebits,
                ]);
            }

            return view('financeiro.relatorios.relatorio_periodo', [
                'period' => $periodData,
            ]);
        }

        return view('financeiro.relatorios.relatorio_periodo', [
            'period' => collect(),
        ]);
    }

    private function hasCaixaPagamentoTable(): bool
    {
        return Schema::hasTable('caixa_pagamento');
    }
}
