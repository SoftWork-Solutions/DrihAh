@extends('layouts.main')

@section('title', 'Contas a Receber')

@section('content')
<section class="bgcolor-white section_main">
    <h1 class="fontzero">Conteúdo do Site</h1>
    <div class="espaco"></div>

    <p class="text-left font-text-light font-weight-heavy text-margin"><a href="{{ route('financeiro.receive_gerent') }}" class="link-bgcolor-red-dark-b color-white close">Gerenciar Contas</a></p>
    <div class="espaco-min"></div>
    <p class="text-center font-text-hard-two font-weight-heavy">Contas a Receber</p>

    <form method="post" action="{{ route('financeiro.bills_to_receive.store') }}">
        @csrf
        <label class="font-weight-heavy font-text-light-extra">Cliente</label>
        <select name="client_id" required class="border-1px font-text-light">
            <option value="">Selecione um cliente</option>
            @foreach($clientes as $cliente)
                <option value="{{ $cliente->id }}">{{ $cliente->nome }}</option>
            @endforeach
        </select>

        <label class="font-weight-heavy font-text-light-extra">Descrição da Conta</label>
        <input type="text" name="description" required class="border-1px font-text-light">

        <label class="font-weight-heavy font-text-light-extra">Valor da Conta </label>
        <input type="text" name="value" required class="border-1px font-text-light">

        <label class="font-weight-heavy font-text-light-extra">Data de Vencimento</label><br>
        <input type="date" name="date" required class="border-1px font-text-light">

        <button class="link-bgcolor-green-dark-b color-white font-weight-heavy" name="btn_send">Cadastrar Conta</button>
    </form>

    <div class="espaco-min"></div>
</section>
@endsection
