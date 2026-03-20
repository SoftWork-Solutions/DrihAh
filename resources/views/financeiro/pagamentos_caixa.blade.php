@extends('layouts.main')

@section('title', 'Pagamento em Caixa')

@section('content')
<section class=" ">
    <h1 class=" ">Conteúdo do Site</h1>
    <div class=" "></div>

    <p class=" "><a href="{{ route('financeiro.fechamento_caixa') }}" class=" ">Fechar Caixa</a></p>
    <div class=" "></div>
    <p class=" ">Pagamento em Caixa</p>

    <form method="post" action="{{ route('financeiro.pagamentos_caixa.store') }}">
        @csrf
        <label class=" ">Cliente (opcional)</label>
        <select name="client_id" class=" ">
            <option value="">Nenhum</option>
            @foreach($clientes as $cliente)
                <option value="{{ $cliente->id }}">{{ $cliente->nome }}</option>
            @endforeach
        </select>

        <label class=" ">Total da Conta</label>
        <input type="text" name="total" required class=" ">

        <label class=" ">Desconto </label>
        <input type="text" name="discount" required class=" ">

        <label class=" ">Pagamento em Dinheiro</label><br>
        <input type="text" name="payment" required class=" ">

        <button class=" " name="btn_send">Efetuar Pagamento</button>
    </form>

    <div class=" "></div>
</section>
@endsection



