@extends('layouts.main')

@section('title', 'Comandas')

@section('content')
<div class="container mt-5 pt-5">
    <h1 class="mb-4">@include('layouts.cabecalho', ['titulo' => 'Lista de Comandas', 'rota' => 'comandas'])</h1>
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('comandas.create') }}" class="btn btn-primary">Criar Comanda</a>
    </div>

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Cliente</th>
                <th>Serviço</th>
                <th>Preço Final</th>
                <th>Sinal</th>
                <th>Pagamento feito por:</th>
                <th>Status</th>
                <th>Descrição</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($comandas as $comanda)
            <tr>
                <td>{{ $comanda->id }}</td>
                <td>{{ $comanda->cliente->nome ?? '-' }}</td>
                <td>{{ $comanda->servico->nome ?? '-' }}</td>
                <td>{{ $comanda->preco_final ?? '-' }}</td>
                <td>{{ $comanda->sinal ?? '-' }}</td>
                <td>{{ $comanda->tipo_pagamento ?? '-' }}</td>
                <td>{{ $comanda->descricao ?? '-' }}</td>
                <td>{{ $comanda->status }}</td>
                <td>
                    <button type="button" onclick="window.location.href='/comandas/{{ $comanda->id }}/edit'" class="btn btn-outline-primary p-2">Editar</button>

                    <button type="button"
                        onclick="if (confirm('Tem certeza que deseja excluir essa Comanda?')) { window.location.href='/comandas/{{ $comanda->id }}/delete'; }"
                        class="btn btn-outline-danger p-2">Excluir
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection