@extends('layouts.financeiro')

@section('title', 'Abrir Caixa')

@section('content')
<section class="bgcolor-white section_main">
    <h1 class="fontzero">Conteúdo do Site</h1>
    <div class="espaco"></div>
    <p class="text-center font-text-hard-two font-weight-heavy">Quanto há de dinheiro para a abertura do caixa?</p>

    <form method="post" action="{{ route('financeiro.open_cash.store') }}">
        @csrf
        <input type="text" name="cash" required class="border-1px">
        <button class="link-bgcolor-green-dark-b color-white font-weight-heavy" name="btn_open">Abrir Caixa</button>
    </form>

    <div class="espaco-min"></div>
</section>
@endsection
