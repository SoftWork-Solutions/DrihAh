<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\AberturaCaixa;
use App\Models\CaixaPagamento;
use App\Models\Cliente;
use App\Models\ContaPagar;
use App\Models\ContaReceber;
use App\Models\Pagamento;
use App\Models\Recebimento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FinanceiroController extends Controller
{
    public function index()
    {
        $saldo = AberturaCaixa::latest('created_at')->first()?->saldo ?? 0;

        $totalPagar = ContaPagar::where('status', 0)->sum('valor');
        $totalReceber = ContaReceber::where('status', 0)->sum('valor');

        return view('financeiro.index', compact('saldo', 'totalPagar', 'totalReceber'));
    }

    public function openCash()
    {
        $last = AberturaCaixa::latest('created_at')->first();

        return view('financeiro.open_cash', [
            'last' => $last,
        ]);
    }

    public function storeOpenCash(Request $request)
    {
        $request->validate([
            'cash' => 'required|numeric',
        ]);

        AberturaCaixa::create([
            'saldo' => $request->input('cash'),
            'nome' => Auth::user()?->name ?? 'Usuário',
        ]);

        return redirect()->route('financeiro.open_cash')->with('msg', 'Caixa aberto com R$ ' . number_format($request->input('cash'), 2, ',', '.'));
    }

    public function billsToPay()
    {
        $bills = ContaPagar::with('cliente')->orderBy('data_vencimento')->get();
        $clientes = Cliente::orderBy('nome')->get();

        return view('financeiro.bills_to_pay', compact('bills', 'clientes'));
    }

    public function storeBillsToPay(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clientes,id',
            'description' => 'required|string',
            'value' => 'required|numeric',
            'date' => 'required|date',
        ]);

        ContaPagar::create([
            'cliente_id' => $request->input('client_id'),
            'descricao' => $request->input('description'),
            'valor' => $request->input('value'),
            'quantidade_parcelas' => 1,
            'status' => 0,
            'data_vencimento' => $request->input('date'),
        ]);

        return redirect()->route('financeiro.bills_to_pay')->with('msg', 'Conta a pagar cadastrada.');
    }

    public function payGerent()
    {
        $bills = ContaPagar::with('cliente')->orderBy('data_vencimento')->get();

        return view('financeiro.pay_gerent', compact('bills'));
    }

    public function markPaid(int $id)
    {
        $bill = ContaPagar::findOrFail($id);
        $bill->update(['status' => 1]);

        return redirect()->route('financeiro.pay_gerent')->with('msg', 'Conta marcada como paga.');
    }

    public function editBillToPay(int $id)
    {
        $bill = ContaPagar::findOrFail($id);
        $clientes = Cliente::orderBy('nome')->get();

        return view('financeiro.edit_bill_to_pay', compact('bill', 'clientes'));
    }

    public function updateBillToPay(Request $request, int $id)
    {
        $request->validate([
            'client_id' => 'required|exists:clientes,id',
            'description' => 'required|string',
            'value' => 'required|numeric',
            'date' => 'required|date',
        ]);

        $bill = ContaPagar::findOrFail($id);
        $bill->update([
            'cliente_id' => $request->input('client_id'),
            'descricao' => $request->input('description'),
            'valor' => $request->input('value'),
            'data_vencimento' => $request->input('date'),
        ]);

        return redirect()->route('financeiro.pay_gerent')->with('msg', 'Conta a pagar atualizada.');
    }

    public function billsToReceive()
    {
        $bills = ContaReceber::with('cliente')->orderBy('data_vencimento')->get();
        $clientes = Cliente::orderBy('nome')->get();

        return view('financeiro.bills_to_receive', compact('bills', 'clientes'));
    }

    public function storeBillsToReceive(Request $request)
    {
        $request->validate([
            'client_id' => 'required|exists:clientes,id',
            'description' => 'required|string',
            'value' => 'required|numeric',
            'date' => 'required|date',
        ]);

        ContaReceber::create([
            'cliente_id' => $request->input('client_id'),
            'descricao' => $request->input('description'),
            'valor' => $request->input('value'),
            'quantidade_parcelas' => 1,
            'status' => 0,
            'data_vencimento' => $request->input('date'),
        ]);

        return redirect()->route('financeiro.bills_to_receive')->with('msg', 'Conta a receber cadastrada.');
    }

    public function receiveGerent()
    {
        $bills = ContaReceber::with('cliente')->orderBy('data_vencimento')->get();

        return view('financeiro.receive_gerent', compact('bills'));
    }

    public function markReceived(int $id)
    {
        $bill = ContaReceber::findOrFail($id);
        $bill->update(['status' => 1]);

        return redirect()->route('financeiro.receive_gerent')->with('msg', 'Conta marcada como recebida.');
    }

    public function editBillToReceive(int $id)
    {
        $bill = ContaReceber::findOrFail($id);
        $clientes = Cliente::orderBy('nome')->get();

        return view('financeiro.edit_bill_to_receive', compact('bill', 'clientes'));
    }

    public function updateBillToReceive(Request $request, int $id)
    {
        $request->validate([
            'client_id' => 'required|exists:clientes,id',
            'description' => 'required|string',
            'value' => 'required|numeric',
            'date' => 'required|date',
        ]);

        $bill = ContaReceber::findOrFail($id);
        $bill->update([
            'cliente_id' => $request->input('client_id'),
            'descricao' => $request->input('description'),
            'valor' => $request->input('value'),
            'data_vencimento' => $request->input('date'),
        ]);

        return redirect()->route('financeiro.receive_gerent')->with('msg', 'Conta a receber atualizada.');
    }

    public function paymentsCash()
    {
        $payments = CaixaPagamento::with('cliente')->orderByDesc('created_at')->get();
        $clientes = Cliente::orderBy('nome')->get();

        return view('financeiro.payments_cash', compact('payments', 'clientes'));
    }

    public function storePaymentsCash(Request $request)
    {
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

        return redirect()->route('financeiro.payments_cash')->with('msg', 'Pagamento registrado.');
    }

    public function makePayment()
    {
        $clientes = Cliente::orderBy('nome')->get();

        return view('financeiro.make_payment', compact('clientes'));
    }

    public function storeMakePayment(Request $request)
    {
        $request->validate([
            'client_id' => 'nullable|exists:clientes,id',
            'description' => 'required|string|max:255',
            'value' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'payment_method' => 'required|in:dinheiro,credito,debito,pix,transferencia,outro',
            'notes' => 'nullable|string|max:1000',
        ]);

        Pagamento::create([
            'cliente_id' => $request->input('client_id') ?: null,
            'descricao' => $request->input('description'),
            'valor' => $request->input('value'),
            'data_pagamento' => $request->input('date'),
            'tipo_pagamento' => $request->input('payment_method'),
            'observacoes' => $request->input('notes'),
        ]);

        return redirect()->route('financeiro.make_payment')->with('msg', 'Pagamento único registrado com sucesso!');
    }

    public function receivePayment()
    {
        $clientes = Cliente::orderBy('nome')->get();

        return view('financeiro.receive_payment', compact('clientes'));
    }

    public function storeReceivePayment(Request $request)
    {
        $request->validate([
            'client_id' => 'nullable|exists:clientes,id',
            'description' => 'required|string|max:255',
            'value' => 'required|numeric|min:0.01',
            'date' => 'required|date',
            'payment_method' => 'required|in:dinheiro,credito,debito,pix,transferencia,outro',
            'notes' => 'nullable|string|max:1000',
        ]);

        Recebimento::create([
            'cliente_id' => $request->input('client_id') ?: null,
            'descricao' => $request->input('description'),
            'valor' => $request->input('value'),
            'data_recebimento' => $request->input('date'),
            'tipo_recebimento' => $request->input('payment_method'),
            'observacoes' => $request->input('notes'),
        ]);

        return redirect()->route('financeiro.receive_payment')->with('msg', 'Recebimento único registrado com sucesso!');
    }

    public function reports()
    {
        return view('financeiro.reports');
    }

    public function reportDay()
    {
        $today = now()->toDateString();

        $caixaTotals = CaixaPagamento::whereDate('created_at', $today)
            ->selectRaw('SUM(total) as total, SUM(desconto) as discount, SUM(troco) as troco')
            ->first();

        $pagamentosTotals = Pagamento::whereDate('data_pagamento', $today)
            ->selectRaw('SUM(valor) as total')
            ->first();

        $recebimentosTotals = Recebimento::whereDate('data_recebimento', $today)
            ->selectRaw('SUM(valor) as total')
            ->first();

        return view('financeiro.report_day', [
            'total' => $caixaTotals->total ?? 0,
            'discount' => $caixaTotals->discount ?? 0,
            'troco' => $caixaTotals->troco ?? 0,
            'credits' => $recebimentosTotals->total ?? 0,
            'debits' => $pagamentosTotals->total ?? 0,
            'revenue' => ($recebimentosTotals->total ?? 0) - ($pagamentosTotals->total ?? 0),
        ]);
    }

    public function reportWeek()
    {
        $diasSemana = ['domingo', 'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sábado'];
        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();

        $data = [];
        for ($day = $weekStart->copy(); $day->lte($weekEnd); $day->addDay()) {
            $caixaTotals = CaixaPagamento::whereDate('created_at', $day)
                ->selectRaw('SUM(total) as total, SUM(desconto) as discount, SUM(troco) as troco')
                ->first();

            $pagamentosTotals = Pagamento::whereDate('data_pagamento', $day)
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

        return view('financeiro.report_week', [
            'week' => $data,
        ]);
    }

    public function reportMonth()
    {
        $start = now()->startOfMonth();
        $end = now()->endOfMonth();

        $data = [];
        for ($date = $start->copy(); $date->lte($end); $date->addWeek()) {
            $weekEnd = $date->copy()->endOfWeek();

            $caixaTotals = CaixaPagamento::whereBetween('created_at', [$date, $weekEnd])
                ->selectRaw('SUM(total) as total, SUM(desconto) as discount, SUM(troco) as troco')
                ->first();

            $pagamentosTotals = Pagamento::whereBetween('data_pagamento', [$date, $weekEnd])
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

        return view('financeiro.report_month', [
            'weeks' => $data,
        ]);
    }

    public function reportYear()
    {
        $meses = ['janeiro', 'fevereiro', 'março', 'abril', 'maio', 'junho', 'julho', 'agosto', 'setembro', 'outubro', 'novembro', 'dezembro'];
        $data = [];
        for ($m = 1; $m <= 12; $m++) {
            $start = now()->startOfYear()->month($m);
            $end = $start->copy()->endOfMonth();

            $caixaTotals = CaixaPagamento::whereBetween('created_at', [$start, $end])
                ->selectRaw('SUM(total) as total, SUM(desconto) as discount, SUM(troco) as troco')
                ->first();

            $pagamentosTotals = Pagamento::whereBetween('data_pagamento', [$start, $end])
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

        return view('financeiro.report_year', [
            'months' => $data,
        ]);
    }

    public function reportPeriodic(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'start_date' => 'required|date',
                'end_date' => 'required|date',
            ]);

            $start = $request->input('start_date');
            $end = $request->input('end_date');

            $caixaData = CaixaPagamento::whereBetween('created_at', [$start, $end])
                ->selectRaw('DATE(created_at) as date, SUM(total) as total, SUM(desconto) as discount, SUM(troco) as troco')
                ->groupBy('date')
                ->orderBy('date')
                ->get()
                ->keyBy('date');

            $pagamentosData = Pagamento::whereBetween('data_pagamento', [$start, $end])
                ->selectRaw('DATE(data_pagamento) as date, SUM(valor) as debits')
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

            return view('financeiro.report_periodic', [
                'period' => $periodData,
            ]);
        }

        return view('financeiro.report_periodic', [
            'period' => collect(),
        ]);
    }
}
