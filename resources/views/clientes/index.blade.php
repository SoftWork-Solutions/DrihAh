@extends('layouts.main')

@section('title', 'Clientes')

@section('content')

@php
$formatarTelefone = function ($telefone) {
    $digitos = preg_replace('/\D+/', '', (string) $telefone);

    if (strlen($digitos) === 11) {
        return preg_replace('/(\d{2})(\d{5})(\d{4})/', '($1) $2-$3', $digitos);
    }

    if (strlen($digitos) === 10) {
        return preg_replace('/(\d{2})(\d{4})(\d{4})/', '($1) $2-$3', $digitos);
    }

    return $telefone;
};

$sortAtual = $sort ?? request('sort', 'id');
$directionAtual = $direction ?? request('direction', 'desc');

$sortUrl = function (string $coluna) use ($sortAtual, $directionAtual) {
    $novaDirection = ($sortAtual === $coluna && $directionAtual === 'asc') ? 'desc' : 'asc';
    return request()->fullUrlWithQuery(['sort' => $coluna, 'direction' => $novaDirection, 'page' => 1]);
};

$sortIcon = function (string $coluna) use ($sortAtual, $directionAtual) {
    if ($sortAtual !== $coluna) {
        return '';
    }

    return $directionAtual === 'asc' ? ' ↑' : ' ↓';
};
@endphp

<div id="search-container" class="col-md-12 mb-4 mt-5 pt-5">
    <form action="/clientes" method="GET">
        <h1>Busque um Cliente: {{ request()->get('search') }}</h1>
        <div class="input-group">
            <input type="text" name="search" id="search" class="form-control form-control-lg " placeholder="Buscar OS por id, nome do cliente ou telefone..." value="{{ request()->get('search') }}">
            <button type="submit" class="btn btn-primary fs-5">Buscar</button>
        </div>
    </form>
</div>

<div class="container mt-5 pt-5">
    <h1 class="mb-4"> @include('layouts.cabecalho', ['titulo' => 'Lista de Clientes', 'rota' => 'home'])</h1>
    @can('criar-clientes')
        <div class="d-flex justify-content-end">
            <a href="/clientes/create" style="text-decoration: none;">
                <button type="button" class="btn btn-outline-primary p-2"> Novo Cliente</button>
            </a>
        </div>
    @endcan

    <table class="table table-striped table-hover">

        <thead>
            <tr>
                <th><a href="{{ $sortUrl('id') }}" class="text-decoration-none text-dark">ID{{ $sortIcon('id') }}</a></th>
                <th class="w-25 "><a href="{{ $sortUrl('nome') }}" class="text-decoration-none text-dark">Nome{{ $sortIcon('nome') }}</a></th>
                <th class="w-25 "><a href="{{ $sortUrl('telefone') }}" class="text-decoration-none text-dark">Telefone{{ $sortIcon('telefone') }}</a></th>
                <th class=""><a href="{{ $sortUrl('descricao') }}" class="text-decoration-none text-dark">Descrição{{ $sortIcon('descricao') }}</a></th>
                <th class="w-25 ms-3 ">Ações</th>
            </tr>
        </thead>

        <tbody>

            @if (count($clientes) == 0)
            <tr class="">
                <td colspan="20" class="text-center">Nenhum cliente encontrado.</td>
            </tr>
            @else

            @foreach ($clientes as $cliente)
            <tr>
                <td class="align-middle ">{{ $cliente->id }}</td>
                <td class="align-middle ">{{ $cliente->nome }}</td>
                <td class="align-middle ">{{ $formatarTelefone($cliente->telefone) }}</td>
                <td class="align-middle text-break ">{{ $cliente->descricao }}</td>
                <td class="align-middle ">

                    @can('ver-os')
                        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#comandasModal-{{ $cliente->id }}">
                            Exibir OS
                        </button>
                    @endcan

                    @can('editar-clientes')
                        <a href="/clientes/{{ $cliente->id }}/edit" class="btn btn-outline-primary p-2">Editar</a>
                    @endcan

                    @can('excluir-clientes')
                        <form action="{{ route('clientes.destroy', $cliente->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir esse cliente?');">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger p-2">Excluir</button>
                        </form>
                    @endcan

                </td>
            </tr>
            @endforeach

            @endif

        </tbody>
    </table>

@can('ver-os')
    @foreach ($clientes as $cliente)
    <div class="modal fade" id="comandasModal-{{ $cliente->id }}" tabindex="-1" aria-labelledby="comandasModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="comandasModalLabel">Lista de OS do Cliente {{ $cliente->nome }} #Id {{ $cliente->id }}</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body ">
                    @foreach ($comandas as $comanda)
                    @if ($comanda->cliente->id != $cliente->id)
                    @continue
                    @else
                    <div class="p-3 mb-3 bg-info bg-opacity-10 border border-info rounded">
                        <p class="fw-bold">OS #{{ $comanda->id }} || Serviço prestado: {{ $comanda->servico->nome }}</p>
                        <p class="fw-bold">Id do CLiente: {{ $comanda->cliente->id }} || Telefone do Cliente: {{ $formatarTelefone($comanda->cliente->telefone) }}</p>
                        <p class="fw-bold">Nome do Cliente: {{ $comanda->cliente->nome }}</p>
                        <p class="fw-bold">Preço Final: {{ $comanda->preco_final !== null ? 'R$ ' . number_format((float) $comanda->preco_final, 2, ',', '.') : '-' }} || Sinal pago: {{ $comanda->sinal !== null ? 'R$ ' . number_format((float) $comanda->sinal, 2, ',', '.') : '-' }}</p>
                        <p class="fw-bold">Tipo de pagamento: {{ $comanda->tipo_pagamento }} || Status:
                            @switch($comanda->status)
                            @case('1')
                            <span class="badge bg-warning p-2 fs-6">Pendente</span>
                            @break
                            @case('2')
                            <span class="badge bg-success p-2 fs-6">Finalizado</span>
                            @break
                            @case('3')
                            <span class="badge bg-info p-2 fs-6">Entregue</span>
                            @break
                            @case('4')
                            <span class="badge bg-danger p-2 fs-6">Cancelado</span>
                            @break
                            @default
                            <span class="badge bg-secondary p-2 fs-6">Desconhecido</span>
                            @endswitch
                        </p>
                        <p class="fw-bold">Observações: </p>
                        <textarea name="obs" id="obs" style="width: 100%; resize: none;" rows="5" class="text-center" readonly placeholder="--">{{ $comanda->descricao }}</textarea>
                        <div class="d-flex justify-content-end">
                            <a href="comandas?search={{ $comanda->id }}" class="btn btn-primary align-self-end mt-auto">Visualizar OS #{{ $comanda->id }}</a>

                        </div>
                    </div>
                    @endif

                    @endforeach
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endforeach
@endcan

    <div class="mt-3 d-flex justify-content-center">
        {{ $clientes->links() }}
    </div>
</div>
@endsection