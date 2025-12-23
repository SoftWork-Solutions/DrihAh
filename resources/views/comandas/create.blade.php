
@extends('layouts.main')

@section('title', 'Criar Comanda')

@section('content')
@include('layouts.erros')
<div class="container mt-5 pt-5">
    <h1 class="mb-4">@include('layouts.cabecalho', ['titulo' => 'Criar Comanda', 'rota' => 'comandas'])</h1>

    <form action="{{ route('comandas.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Cliente</label>
            <select name="cliente_id" class="form-select">
                @foreach($clientes as $cliente)
                    <option value="{{ $cliente->id }}">{{ $cliente->nome }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Serviço</label>
            <select name="servico_id" class="form-select">
                @foreach($servicos as $servico)
                    <option value="{{ $servico->id }}">{{ $servico->nome }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Descrição</label>
            <textarea name="descricao" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Preço Final</label>
            <input type="text" name="preco_final" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Sinal</label>
            <input type="text" name="sinal" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Tipo Pagamento</label>
            <input type="text" name="tipo_pagamento" class="form-control">
        </div>

        <button class="btn btn-primary">Salvar</button>
    </form>
</div>

@endsection
