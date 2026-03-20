@extends('layouts.main')

@section('title', 'Abrir Caixa')

@section('content')
<section class=" ">
    <h1 class=" ">Conteúdo do Site</h1>
    <div class=" "></div>
    <p class=" ">Quanto há de dinheiro para a abertura do caixa?</p>

    <form method="post" action="{{ route('financeiro.abertura_caixa.store') }}">
        @csrf
        <input type="text" name="cash" required class=" ">
        <button class=" " name="btn_open">Abrir Caixa</button>
    </form>

    <div class=" "></div>
</section>
@endsection



