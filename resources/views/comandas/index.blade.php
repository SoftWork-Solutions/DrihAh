@extends('layouts.main')

@section('title', 'Ordens de Serviço')

@section('content')

@php
    $sortAtual = $sort ?? request('sort', 'created_at');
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
    <form action="/comandas" method="GET">
        <h1>Busque uma ordem de serviço: {{ request()->get('search') }}</h1>
        <div class="input-group">
            <input type="text" name="search" id="search" class="form-control" placeholder="Buscar OS por id, nome ou telefone do cliente ou serviço..." value="{{ request()->get('search') }}">
            <button type="submit" class="btn btn-primary">Buscar</button>
        </div>
    </form>
</div>

<div class="container mt-5 pt-5">
    <h1 class="mb-4">@include('layouts.cabecalho', ['titulo' => 'Lista de Ordens de Serviço', 'rota' => 'home'])</h1>
    @can('criar-os')
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('comandas.create') }}" class="btn btn-primary">Criar Ordem de Serviço</a>
        </div>
    @endcan

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th><a href="{{ $sortUrl('id') }}" class="text-decoration-none text-dark">#{{ $sortIcon('id') }}</a></th>
                <th><a href="{{ $sortUrl('cliente') }}" class="text-decoration-none text-dark">Cliente{{ $sortIcon('cliente') }}</a></th>
                <th>Serviço</th>
                <th><a href="{{ $sortUrl('preco_final') }}" class="text-decoration-none text-dark">Preço Final{{ $sortIcon('preco_final') }}</a></th>
                <th><a href="{{ $sortUrl('sinal') }}" class="text-decoration-none text-dark">Sinal{{ $sortIcon('sinal') }}</a></th>
                <th><a href="{{ $sortUrl('tipo_pagamento') }}" class="text-decoration-none text-dark">Tipo de pagamento{{ $sortIcon('tipo_pagamento') }}</a>:</th>
                <th><a href="{{ $sortUrl('status') }}" class="text-decoration-none text-dark">Status{{ $sortIcon('status') }}</a></th>
                <th>Descrição</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>

            @if (count($comandas) == 0)
            <tr class="">
                <td colspan="20" class="text-center">Nenhuma OS encontrada.</td>
            </tr>
            @else

            @foreach($comandas as $comanda)
            <tr class="align-middle">
                <th id="comandaId{{ $comanda->id }}">{{ $comanda->id }}</th>
                <td>{{ $comanda->cliente->nome ?? '-' }}</td>
                <td>
                    @if ($comanda->itens && $comanda->itens->count())
                    @if ($comanda->itens->count() > 1)
                    {{ $comanda->itens->count() }} serviços
                    @else
                    {{ $comanda->itens->first()->nome_servico }}
                    @endif
                    @else
                    {{ $comanda->servico->nome ?? '-' }}
                    @endif
                </td>
                <td>{{ $comanda->preco_final !== null ? 'R$ ' . number_format((float) $comanda->preco_final, 2, ',', '.') : '-' }}</td>
                <td>{{ $comanda->sinal !== null ? 'R$ ' . number_format((float) $comanda->sinal, 2, ',', '.') : '-' }}</td>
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
                    @can('ver-os')
                        <a href="/pdf/{{ $comanda->id }}" class="btn btn-outline-primary">Exportar</a>
                    @endcan
                    @can('editar-os')
                        <a href="{{ route('comandas.edit', $comanda->id) }}" class="btn btn-outline-primary p-2">Editar</a>
                    @endcan
                    @can('excluir-os')
                        <form action="{{ route('comandas.destroy', $comanda->id) }}" method="post" class="d-inline form-delete-comanda" data-comanda-id="{{ $comanda->id }}">
                            @csrf
                            <input type="hidden" name="justificativa" value="">
                            <button class="btn btn-outline-danger p-2" type="submit">Excluir</button>
                        </form>
                    @endcan

                </td>
            </tr>

            <!-- Modal -->
            <div class="modal fade" id="detalhesModal-{{ $comanda->id }}" tabindex="-1" aria-labelledby="detalhesModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="detalhesModalLabel">Descrição da Ordem de Serviço: #{{ $comanda->id }}</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="p-3 mb-3 bg-info bg-opacity-10 border border-info rounded">
                                <p class="fw-bold">Ordem de Serviço #Id {{ $comanda->id }}</p>
                                <p class="fw-bold">Id do CLiente: {{ $comanda->cliente->id }} || Telefone do Cliente: {{ $comanda->cliente->telefone }}</p>
                                <p class="fw-bold">Nome do Cliente: {{ $comanda->cliente->nome }}</p>
                                <p class="fw-bold">Preço Final: {{ $comanda->preco_final !== null ? 'R$ ' . number_format((float) $comanda->preco_final, 2, ',', '.') : '-' }} || Sinal pago: {{ $comanda->sinal !== null ? 'R$ ' . number_format((float) $comanda->sinal, 2, ',', '.') : '-' }}</p>
                                <p class="fw-bold">Tipo de pagamento: {{ $comanda->tipo_pagamento }} || Status: {{ $comanda->status }}</p>
                                <p class="fw-bold mb-1">Serviços:</p>
                                @if ($comanda->itens && $comanda->itens->count())
                                <ul>
                                    @foreach ($comanda->itens as $item)
                                    <li>{{ $item->nome_servico }} x{{ $item->quantidade ?? 1 }} — {{ $item->valor }}</li>
                                    @endforeach
                                </ul>
                                <p class="fw-bold">Total de itens para produzir: {{ $comanda->itens->sum('quantidade') }}</p>
                                @else
                                <p>{{ $comanda->servico->nome ?? '-' }}</p>
                                @endif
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
                            <h1 class="modal-title fs-5" id="descricaoModalLabel">Descrição da ordem de serviço: #{{ $comanda->id }}</h1>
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
                            <button type="button" class="btn btn-secondary me-auto " data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>


            @endforeach
            @endif
        </tbody>
    </table>

    <div class="mt-3 d-flex justify-content-center">
        {{ $comandas->links() }}
    </div>
</div>

<div class="modal fade" id="deleteComandaJustificativaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteComandaModalTitle">Confirmar exclusão da OS</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <label for="deleteComandaJustificativaField" class="form-label">Justificativa</label>
                <textarea id="deleteComandaJustificativaField" class="form-control" rows="4" maxlength="1000" required></textarea>
                <small id="deleteComandaJustificativaErro" class="text-danger d-none">Preencha a justificativa para continuar.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="confirmDeleteComandaWithJustificativa">Confirmar</button>
            </div>
        </div>
    </div>
</div>

<script>
    (() => {
        let pendingDeleteForm = null;
        const deleteModalEl = document.getElementById('deleteComandaJustificativaModal');
        const deleteModal = new bootstrap.Modal(deleteModalEl);
        const deleteTitle = document.getElementById('deleteComandaModalTitle');
        const deleteJustificativaField = document.getElementById('deleteComandaJustificativaField');
        const deleteJustificativaErro = document.getElementById('deleteComandaJustificativaErro');

        document.querySelectorAll('.form-delete-comanda').forEach((form) => {
            form.addEventListener('submit', (event) => {
                event.preventDefault();

                pendingDeleteForm = form;
                deleteJustificativaField.value = '';
                deleteJustificativaErro.classList.add('d-none');
                deleteTitle.textContent = `Confirmar exclusão da OS #${form.dataset.comandaId || ''}`;
                deleteModal.show();
            });
        });

        document.getElementById('confirmDeleteComandaWithJustificativa').addEventListener('click', () => {
            if (!pendingDeleteForm) {
                return;
            }

            const justificativa = (deleteJustificativaField.value || '').trim();

            if (!justificativa) {
                deleteJustificativaErro.classList.remove('d-none');
                return;
            }

            const input = pendingDeleteForm.querySelector('input[name="justificativa"]');
            if (input) {
                input.value = justificativa;
            }

            deleteModal.hide();
            pendingDeleteForm.submit();
        });

        deleteModalEl.addEventListener('hidden.bs.modal', () => {
            pendingDeleteForm = null;
            deleteJustificativaErro.classList.add('d-none');
        });
    })();
</script>
@endsection