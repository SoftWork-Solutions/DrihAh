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
        <a href="{{ route('financeiro.abertura_caixa') }}" class=" ">Abrir Caixa</a>
        <a href="{{ route('financeiro.contas_pagar') }}" class=" ">Contas a Pagar</a>
        <a href="{{ route('financeiro.contas_receber') }}" class=" ">Contas a Receber</a>
        <a href="{{ route('financeiro.pagamento_avulso') }}" class=" ">Efetuar Pagamento</a>
        <a href="{{ route('financeiro.recebimento_avulso') }}" class=" ">Receber Pagamento</a>
        <a href="{{ route('financeiro.relatorios') }}" class=" ">Relatórios</a>
    </div>

    <div class=" "></div>
</section>
@endsection


