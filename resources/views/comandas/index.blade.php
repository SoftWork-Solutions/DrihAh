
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
                <th>Descrição</th>
                <th>Preço Final</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($comandas as $comanda)
            <tr>
                <td>{{ $comanda->id }}</td>
                <td>{{ $comanda->cliente->nome ?? '-' }}</td>
                <td>{{ $comanda->servico->nome ?? '-' }}</td>
                <td>{{ $comanda->descricao ?? '-' }}</td>
                <td>{{ $comanda->preco_final ?? '-' }}</td>
                <td>{{ $comanda->status }}</td>
                <td>
                    <a href="{{ route('comandas.edit', $comanda) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form action="{{ route('comandas.destroy', $comanda) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Remover comanda?');">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Excluir</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
