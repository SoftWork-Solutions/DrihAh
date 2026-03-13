<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FinanceiroController extends Controller
{
    public function index()
    {
        return view('financeiro.index');
    }

    public function openCash()
    {
        return view('financeiro.open_cash');
    }

    public function storeOpenCash(Request $request)
    {
        $request->validate(["cash" => "required"]);

        return redirect()->route('financeiro.open_cash')->with('msg', 'Caixa aberto com R$ ' . $request->input('cash'));
    }

    public function billsToPay()
    {
        return view('financeiro.bills_to_pay');
    }

    public function storeBillsToPay(Request $request)
    {
        $request->validate(["description" => "required", "value" => "required", "date" => "required"]);

        return redirect()->route('financeiro.bills_to_pay')->with('msg', 'Conta a pagar cadastrada.');
    }

    public function payGerent()
    {
        return view('financeiro.pay_gerent', [
            'bills' => [],
        ]);
    }

    public function billsToReceive()
    {
        return view('financeiro.bills_to_receive');
    }

    public function storeBillsToReceive(Request $request)
    {
        $request->validate(["description" => "required", "value" => "required", "date" => "required"]);

        return redirect()->route('financeiro.bills_to_receive')->with('msg', 'Conta a receber cadastrada.');
    }

    public function receiveGerent()
    {
        return view('financeiro.receive_gerent', [
            'bills' => [],
        ]);
    }

    public function paymentsCash()
    {
        return view('financeiro.payments_cash');
    }

    public function storePaymentsCash(Request $request)
    {
        $request->validate(["total" => "required", "discount" => "required", "payment" => "required"]);

        return redirect()->route('financeiro.payments_cash')->with('msg', 'Pagamento registrado.');
    }

    public function reports()
    {
        return view('financeiro.reports');
    }

    public function reportDay()
    {
        return view('financeiro.report_day');
    }

    public function reportWeek()
    {
        return view('financeiro.report_week', [
            'week' => [],
        ]);
    }

    public function reportMonth()
    {
        return view('financeiro.report_month', [
            'weeks' => [],
        ]);
    }

    public function reportYear()
    {
        return view('financeiro.report_year', [
            'months' => [],
        ]);
    }

    public function reportPeriodic(Request $request)
    {
        if ($request->isMethod('post')) {
            $request->validate([
                'start_date' => 'required|date',
                'end_date' => 'required|date',
            ]);

            return view('financeiro.report_periodic', [
                'period' => [],
            ]);
        }

        return view('financeiro.report_periodic', [
            'period' => [],
        ]);
    }
}
