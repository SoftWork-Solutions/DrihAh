@extends('layouts.main')

@section('title', 'Contas a Pagar')

@section('content')
<section class=" ">
    <h1 class=" ">Conteúdo do Site</h1>
    <div class=" "></div>

    <p class=" "><a href="{{ route('financeiro.pay_gerent') }}" class=" ">Gerenciar Contas</a></p>
    <div class=" "></div>
    <p class=" ">Contas a Pagar</p>

    <form method="post" action="{{ route('financeiro.bills_to_pay.store') }}">
        @csrf
        <label class=" ">Cliente</label>
        <select name="client_id" required class=" ">
            <option value="">Selecione um cliente</option>
            @foreach($clientes as $cliente)
                <option value="{{ $cliente->id }}">{{ $cliente->nome }}</option>
            @endforeach
        </select>

        <label class=" ">Descrição da Conta</label>
        <input type="text" name="description" required class=" ">

        <label class=" ">Valor da Conta </label>
        <input type="text" name="value" required class=" ">

        <label class=" ">Data de Vencimento</label><br>
        <input type="date" name="date" required class=" ">

        <button class=" " name="btn_send">Cadastrar Conta</button>
    </form>
</section>
@endsection
