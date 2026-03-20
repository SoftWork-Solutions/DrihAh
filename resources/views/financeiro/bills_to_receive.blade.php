@extends('layouts.main')

@section('title', 'Contas a Receber')

@section('content')
<section class=" ">
    <h1 class=" ">ConteÃºdo do Site</h1>
    <div class=" "></div>

    <p class=" "><a href="{{ route('financeiro.gerenciar_recebimentos') }}" class=" ">Gerenciar Contas</a></p>
    <div class=" "></div>
    <p class=" ">Contas a Receber</p>

    <form method="post" action="{{ route('financeiro.contas_receber.store') }}">
        @csrf
        <label class=" ">DescriÃ§Ã£o da Conta</label>
        <input type="text" name="description" required class=" ">

        <label class=" ">Valor da Conta </label>
        <input type="text" name="value" required class=" ">

        <label class=" ">Data de Vencimento</label><br>
        <input type="date" name="date" required class=" ">

        <label class=" ">Tipo de Recebimento</label>
        <select name="payment_method" class=" ">
            <option value="dinheiro">Dinheiro</option>
            <option value="credito">CrÃ©dito</option>
            <option value="debito">DÃ©bito</option>
            <option value="pix">PIX</option>
            <option value="transferencia">TransferÃªncia</option>
            <option value="outro">Outro</option>
        </select>

        <label class=" ">ObservaÃ§Ãµes</label>
        <textarea name="notes" rows="2" class=" "></textarea>

        <button class=" " name="btn_send">Cadastrar Conta</button>
    </form>

    <div class=" "></div>
</section>
@endsection

