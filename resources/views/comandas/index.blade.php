@extends('layouts.main')

@section('title', 'Comandas')

@section('content')
<div class="container mt-5 pt-5">
    <h1 class="mb-4">@include('layouts.cabecalho', ['titulo' => 'Lista de Comandas', 'rota' => 'home'])</h1>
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
                <th>Tipo de pagamento:</th>
                <th>Status</th>
                <th>Descrição</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @foreach($comandas as $comanda)
            <tr class="align-middle">
                <th>{{ $comanda->id }}</td>
                <td>{{ $comanda->cliente->nome ?? '-' }}</td>
                <td>{{ $comanda->servico->nome ?? '-' }}</td>
                <td>{{ $comanda->preco_final ?? '-' }}</td>
                <td>{{ $comanda->sinal ?? '-' }}</td>
                <td>{{ $comanda->tipo_pagamento ?? '-' }}</td>
                <td>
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
                </td>
                <td>
                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#descricaoModal-{{ $comanda->id }}">
                        Ver Descrição
                    </button>
                </td>
                <td>
                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#detalhesModal-{{ $comanda->id }}">
                        Detalhes
                    </button>
                    <button type="button" onclick="window.location.href='{{ route('comandas.edit', $comanda->id) }}'" class="btn btn-outline-primary p-2">Editar</button>

                    <button type="button"
                        onclick="if (confirm('Tem certeza que deseja excluir essa Comanda?')) { window.location.href='/comandas/{{ $comanda->id }}/destroy'; }"
                        class="btn btn-outline-danger p-2">Excluir
                    </button>
                </td>
            </tr>

            <!-- Modal -->
            <div class="modal fade" id="detalhesModal-{{ $comanda->id }}" tabindex="-1" aria-labelledby="detalhesModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="detalhesModalLabel">Descrição da Comanda: #{{ $comanda->id }}</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="p-3 mb-3 bg-info bg-opacity-10 border border-info rounded">
                                <p class="fw-bold">Comanda #Id {{ $comanda->id }} || Serviço prestado: {{ $comanda->servico->nome }}</p>
                                <p class="fw-bold">Id do CLiente: {{ $comanda->cliente->id }} || Telefone do Cliente: {{ $comanda->cliente->telefone }}</p>
                                <p class="fw-bold">Nome do Cliente: {{ $comanda->cliente->nome }}</p>
                                <p class="fw-bold">Preço Final: {{ $comanda->preco_final }} || Sinal pago: {{ $comanda->sinal }}</p>
                                <p class="fw-bold">Tipo de pagamento: {{ $comanda->tipo_pagamento }} || Status: {{ $comanda->status }}</p>
                                <p class="fw-bold">Observações: </p>
                                <textarea name="obs" id="obs" style="width: 100%; resize: none;" rows="5" class="text-center rounded" readonly placeholder="--">{{ $comanda->descricao }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="descricaoModal-{{ $comanda->id }}" tabindex="-1" aria-labelledby="descricaoModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="descricaoModalLabel">Descrição da Comanda: #{{ $comanda->id }}</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            @if ($comanda->descricao)
                            <p>{{ $comanda->descricao }}</p>
                            @else
                            <p>Descrição não existe.</p>
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>


            @endforeach
        </tbody>
    </table>
</div>
@endsection
