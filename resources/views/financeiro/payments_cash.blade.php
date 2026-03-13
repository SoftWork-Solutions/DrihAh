@extends('layouts.main')

@section('title', 'Pagamento em Caixa')

@section('content')
<section class="bgcolor-white section_main">
    <h1 class="fontzero">Conteúdo do Site</h1>
    <div class="espaco"></div>

    <p class="text-left font-text-light font-weight-heavy text-margin"><a href="{{ route('financeiro.close_cash') }}" class="link-bgcolor-red-dark-b color-white close">Fechar Caixa</a></p>
    <div class="espaco-min"></div>
    <p class="text-center font-text-hard-two font-weight-heavy">Pagamento em Caixa</p>

    <form method="post" action="{{ route('financeiro.payments_cash.store') }}">
        @csrf
        <label class="font-weight-heavy font-text-light-extra">Cliente (opcional)</label>
        <select name="client_id" class="border-1px font-text-light">
            <option value="">Nenhum</option>
            @foreach($clientes as $cliente)
                <option value="{{ $cliente->id }}">{{ $cliente->nome }}</option>
            @endforeach
        </select>

        <label class="font-weight-heavy font-text-light-extra">Total da Conta</label>
        <input type="text" name="total" required class="border-1px font-text-light">

        <label class="font-weight-heavy font-text-light-extra">Desconto </label>
        <input type="text" name="discount" required class="border-1px font-text-light">

        <label class="font-weight-heavy font-text-light-extra">Pagamento em Dinheiro</label><br>
        <input type="text" name="payment" required class="border-1px font-text-light">

        <button class="link-bgcolor-green-dark-b color-white font-weight-heavy" name="btn_send">Efetuar Pagamento</button>
    </form>

    <div class="espaco-min"></div>
</section>
@endsection
