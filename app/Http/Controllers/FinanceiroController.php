<?php

namespace App\Http\Controllers;

use App\Models\AberturaCaixa;
use App\Models\CaixaPagamento;
use App\Models\Cliente;
use App\Models\ContaPagar;
use App\Models\ContaReceber;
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

    public function reports()
    {
        return view('financeiro.reports');
    }

    public function reportDay()
    {
        $today = now()->toDateString();

        $totals = CaixaPagamento::whereDate('created_at', $today)
            ->selectRaw('SUM(total) as total, SUM(desconto) as discount, SUM(troco) as troco')
            ->first();

        return view('financeiro.report_day', [
            'total' => $totals->total ?? 0,
            'discount' => $totals->discount ?? 0,
            'troco' => $totals->troco ?? 0,
            'credits' => 0,
            'debits' => 0,
            'revenue' => 0,
        ]);
    }

    public function reportWeek()
    {
        $weekStart = now()->startOfWeek();
        $weekEnd = now()->endOfWeek();

        $data = [];
        for ($day = $weekStart->copy(); $day->lte($weekEnd); $day->addDay()) {
            $totals = CaixaPagamento::whereDate('created_at', $day)
                ->selectRaw('SUM(total) as total, SUM(desconto) as discount, SUM(troco) as troco')
                ->first();

            $data[] = [
                'label' => $day->format('l'),
                'total' => $totals->total ?? 0,
                'discount' => $totals->discount ?? 0,
                'troco' => $totals->troco ?? 0,
                'credits' => 0,
                'debits' => 0,
                'revenue' => 0,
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
            $totals = CaixaPagamento::whereBetween('created_at', [$date, $date->copy()->endOfWeek()])
                ->selectRaw('SUM(total) as total, SUM(desconto) as discount, SUM(troco) as troco')
                ->first();

            $data[] = [
                'label' => $date->format('W').'ª Semana',
                'total' => $totals->total ?? 0,
                'discount' => $totals->discount ?? 0,
                'troco' => $totals->troco ?? 0,
                'credits' => 0,
                'debits' => 0,
                'revenue' => 0,
            ];
        }

        return view('financeiro.report_month', [
            'weeks' => $data,
        ]);
    }

    public function reportYear()
    {
        $data = [];
        for ($m = 1; $m <= 12; $m++) {
            $start = now()->startOfYear()->month($m);
            $end = $start->copy()->endOfMonth();

            $totals = CaixaPagamento::whereBetween('created_at', [$start, $end])
                ->selectRaw('SUM(total) as total, SUM(desconto) as discount, SUM(troco) as troco')
                ->first();

            $data[] = [
                'label' => $start->format('F'),
                'total' => $totals->total ?? 0,
                'discount' => $totals->discount ?? 0,
                'troco' => $totals->troco ?? 0,
                'credits' => 0,
                'debits' => 0,
                'revenue' => 0,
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

            $periodData = CaixaPagamento::whereBetween('created_at', [$start, $end])
                ->selectRaw('DATE(created_at) as date, SUM(total) as total, SUM(desconto) as discount, SUM(troco) as troco')
                ->groupBy('date')
                ->orderBy('date')
                ->get();

            return view('financeiro.report_periodic', [
                'period' => $periodData,
            ]);
        }

        return view('financeiro.report_periodic', [
            'period' => collect(),
        ]);
    }
}
