@extends('layouts.main')

@section('title', 'Saídas Recorrentes')

@section('content')
<section class=" ">
    <h1 class=" ">ConteÃºdo do Site</h1>
    <div class=" "></div>

    <p class=" "><a href="{{ route('financeiro.gerenciar_saidas_recorrentes') }}" class=" ">Gerenciar Saídas</a></p>
    <div class=" "></div>
    <p class=" ">Saídas Recorrentes</p>

    <form method="post" action="{{ route('financeiro.saidas_recorrentes.store') }}">
        @csrf
        <label class=" ">Descrição da Conta</label>
        <input type="text" name="description" required class=" ">

        <label class=" ">Valor da Conta </label>
        <input type="text" name="value" required class=" ">

        <label class=" ">Data de Vencimento</label><br>
        <input type="date" name="date" required class=" ">

        <label class=" ">Tipo de Pagamento</label>
        <select name="payment_method" class=" ">
            <option value="dinheiro">Dinheiro</option>
            <option value="credito">Crédito</option>
            <option value="debito">Débito</option>
            <option value="pix">PIX</option>
            <option value="transferencia">Transferência</option>
            <option value="outro">Outro</option>
        </select>

        <label class=" ">Observações</label>
        <textarea name="notes" rows="2" class=" "></textarea>

        <button class=" " name="btn_send">Cadastrar Conta</button>
    </form>
</section>
@endsection

