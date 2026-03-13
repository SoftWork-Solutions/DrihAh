@extends('layouts.main')

@section('title', 'Financeiro')

@section('content')
<section class="bgcolor-white section_main">
    <h1 class="fontzero">Painel Financeiro</h1>
    <div class="espaco"></div>

    <div class="divisor3 bgcolor-green-dark">
        <div class="espaco"></div>
        <p class="text-center font-text-light-extra font-weight-heavy">Saldo Atual</p>
        <p class="text-center font-text-light-extra font-weight-normal">R$ {{ number_format($saldo ?? 0, 2, ',', '.') }}</p>
        <div class="espaco"></div>
    </div>

    <div class="divisor3 bgcolor-red-dark">
        <div class="espaco"></div>
        <p class="text-center font-text-light-extra font-weight-heavy">Total a Pagar</p>
        <p class="text-center font-text-light-extra font-weight-normal">R$ {{ number_format($totalPagar ?? 0, 2, ',', '.') }}</p>
        <div class="espaco"></div>
    </div>

    <div class="divisor3 bgcolor-blue-dark">
        <div class="espaco"></div>
        <p class="text-center font-text-light-extra font-weight-heavy">Total a Receber</p>
        <p class="text-center font-text-light-extra font-weight-normal">R$ {{ number_format($totalReceber ?? 0, 2, ',', '.') }}</p>
        <div class="espaco"></div>
    </div>

    <div class="espaco-normal"></div>

    <div class="text-center">
        <a href="{{ route('financeiro.open_cash') }}" class="link-bgcolor-green-dark-b color-white font-weight-heavy">Abrir Caixa</a>
        <a href="{{ route('financeiro.bills_to_pay') }}" class="link-bgcolor-red-dark-b color-white font-weight-heavy">Contas a Pagar</a>
        <a href="{{ route('financeiro.bills_to_receive') }}" class="link-bgcolor-green-dark color-white font-weight-heavy">Contas a Receber</a>
        <a href="{{ route('financeiro.pay_gerent') }}" class="link-bgcolor-blue-dark color-white font-weight-heavy">Pagamentos Enviados</a>
        <a href="{{ route('financeiro.receive_gerent') }}" class="link-bgcolor-blue-dark color-white font-weight-heavy">Pagamentos Recebidos</a>
        <a href="{{ route('financeiro.reports') }}" class="link-bgcolor-yellow-dark color-white font-weight-heavy">Relatórios</a>
    </div>

    <div class="espaco-min"></div>
</section>
@endsection