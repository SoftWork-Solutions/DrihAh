@extends('layouts.main')

@section('title', 'Financeiro')

@section('content')
<section class=" ">
    <h1 class=" ">Painel Financeiro</h1>
    <div class=" "></div>

    <div class=" ">
        <div class=" "></div>
        <p class=" ">Saldo Atual</p>
        <p class=" ">R$ {{ number_format($saldo ?? 0, 2, ',', '.') }}</p>
        <div class=" "></div>
    </div>

    <div class=" ">
        <div class=" "></div>
        <p class=" ">Total a Pagar</p>
        <p class=" ">R$ {{ number_format($totalPagar ?? 0, 2, ',', '.') }}</p>
        <div class=" "></div>
    </div>

    <div class=" ">
        <div class=" "></div>
        <p class=" ">Total a Receber</p>
        <p class=" ">R$ {{ number_format($totalReceber ?? 0, 2, ',', '.') }}</p>
        <div class=" "></div>
    </div>

    <div class=" "></div>

    <div class=" ">
        <a href="{{ route('financeiro.open_cash') }}" class=" ">Abrir Caixa</a>
        <a href="{{ route('financeiro.bills_to_pay') }}" class=" ">Contas a Pagar</a>
        <a href="{{ route('financeiro.bills_to_receive') }}" class=" ">Contas a Receber</a>
        <a href="{{ route('financeiro.pay_gerent') }}" class=" ">Pagamentos Enviados</a>
        <a href="{{ route('financeiro.receive_gerent') }}" class=" ">Pagamentos Recebidos</a>
        <a href="{{ route('financeiro.reports') }}" class=" ">Relatórios</a>
    </div>

    <div class=" "></div>
</section>
@endsection