@extends('layouts.main')

@section('title', 'Historicos')

@section('content')
<section class="py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h1 class="mb-0">@include('layouts.cabecalho', ['titulo' => 'Historicos', 'rota' => 'admin.index'])</h1>
    </div>

    <form method="get" action="{{ route('admin.historicos.index') }}" class="card card-body mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Buscar</label>
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Descricao, usuario ou justificativa">
            </div>
            <div class="col-md-2">
                <label class="form-label">Acao</label>
                <select name="tipo_acao" class="form-select">
                    <option value="">Todas</option>
                    @foreach($tiposAcao as $tipo)
                        <option value="{{ $tipo }}" {{ ($tipoAcao ?? '') === $tipo ? 'selected' : '' }}>{{ strtoupper($tipo) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tabela</label>
                <select name="nome_tabela" class="form-select">
                    <option value="">Todas</option>
                    @foreach($tabelas as $tabela)
                        <option value="{{ $tabela }}" {{ ($nomeTabela ?? '') === $tabela ? 'selected' : '' }}>{{ $tabela }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-1">
                <label class="form-label">User ID</label>
                <input type="number" min="1" name="user_id" value="{{ $userId ?? '' }}" class="form-control">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-outline-primary w-100" type="submit">Filtrar</button>
                <a href="{{ route('admin.historicos.index') }}" class="btn btn-outline-secondary w-100">Limpar</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Tabela</th>
                        <th>Acao</th>
                        <th>Descricao</th>
                        <th>Usuario</th>
                        <th>Justificativa</th>
                        <th>JSON</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($historicos as $historico)
                        <tr>
                            <td>{{ optional($historico->data_acao)->format('d/m/Y H:i:s') }}</td>
                            <td>{{ $historico->nome_tabela }}</td>
                            <td><span class="badge text-bg-secondary">{{ strtoupper($historico->tipo_acao) }}</span></td>
                            <td>{{ $historico->descricao }}</td>
                            <td>{{ $historico->user_nome }} (ID {{ $historico->user_id }})</td>
                            <td>{{ $historico->justificativa ?: '-' }}</td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary btn-json-view"
                                        data-mode="registro"
                                        data-id="{{ $historico->id }}"
                                    >Atual</button>

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-secondary btn-json-view"
                                        data-mode="anterior"
                                        data-id="{{ $historico->id }}"
                                    >Anterior</button>

                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-dark btn-json-view"
                                        data-mode="changes"
                                        data-id="{{ $historico->id }}"
                                    >Mudancas</button>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">Nenhum historico encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $historicos->links() }}
    </div>
</section>

<div class="modal fade" id="historicoJsonModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="historicoJsonModalTitle">Detalhes do JSON</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle" id="historicoJsonTable">
                        <thead id="historicoJsonTableHead"></thead>
                        <tbody id="historicoJsonTableBody"></tbody>
                    </table>
                </div>
                <p class="text-muted mb-0 d-none" id="historicoJsonEmptyMessage">Sem dados para exibir.</p>
                <div class="mt-3 d-none" id="historicoShowLinkWrapper">
                    <a href="#" class="btn btn-sm btn-outline-info" id="historicoShowLink" target="_blank" rel="noopener">Abrir alvo da alteracao</a>
                </div>
            </div>
        </div>
    </div>
</div>

@php
    $historicosJsonMap = $historicos->getCollection()->mapWithKeys(function ($historico) {
        $registro = json_decode((string) ($historico->registro ?? ''), true);
        $anterior = json_decode((string) ($historico->anterior ?? ''), true);
        $targetId = $registro['id'] ?? $anterior['id'] ?? null;
        $showUrl = null;

        if (in_array($historico->tipo_acao, ['create', 'update'], true) && $targetId !== null) {
            if ($historico->nome_tabela === 'clientes') {
                $showUrl = route('clientes.show', ['id' => $targetId]);
            }

            if ($historico->nome_tabela === 'servicos') {
                $showUrl = route('servicos.show', ['id' => $targetId]);
            }

            if ($historico->nome_tabela === 'recebimentos_recorrentes') {
                $showUrl = route('financeiro.recebimentos_recorrentes.show', ['recebimentos_recorrente' => $targetId]);
            }

            if ($historico->nome_tabela === 'saidas_recorrentes') {
                $showUrl = route('financeiro.saidas_recorrentes.show', ['saidas_recorrente' => $targetId]);
            }
        }

        return [
            (string) $historico->id => [
                'registro' => $registro,
                'anterior' => $anterior,
                'tipo_acao' => $historico->tipo_acao,
                'nome_tabela' => $historico->nome_tabela,
                'show_url' => $showUrl,
            ],
        ];
    })->toArray();
@endphp

<script id="historicos-json-map" type="application/json">@json($historicosJsonMap)</script>

<script>
    (() => {
        const historicosJsonMap = JSON.parse(document.getElementById('historicos-json-map').textContent || '{}');
        const modalElement = document.getElementById('historicoJsonModal');
        const modal = new bootstrap.Modal(modalElement);
        const title = document.getElementById('historicoJsonModalTitle');
        const tableHead = document.getElementById('historicoJsonTableHead');
        const tableBody = document.getElementById('historicoJsonTableBody');
        const emptyMessage = document.getElementById('historicoJsonEmptyMessage');
        const table = document.getElementById('historicoJsonTable');
        const showLinkWrapper = document.getElementById('historicoShowLinkWrapper');
        const showLink = document.getElementById('historicoShowLink');
        let lastTriggerButton = null;

        function updateShowLink(rowData, mode) {
            const tipoAcao = rowData.tipo_acao;
            const showUrl = rowData.show_url;
            const shouldShow = mode === 'changes' && (tipoAcao === 'create' || tipoAcao === 'update') && !!showUrl;

            if (shouldShow) {
                showLink.href = showUrl;
                showLinkWrapper.classList.remove('d-none');
                return;
            }

            showLink.href = '#';
            showLinkWrapper.classList.add('d-none');
        }

        function toFlatMap(source, prefix = '', target = {}) {
            if (source === null || source === undefined) {
                return target;
            }

            if (Array.isArray(source)) {
                if (source.length === 0) {
                    target[prefix || '(root)'] = '[]';
                    return target;
                }

                source.forEach((item, index) => {
                    const key = prefix ? `${prefix}[${index}]` : `[${index}]`;
                    toFlatMap(item, key, target);
                });

                return target;
            }

            if (typeof source === 'object') {
                const entries = Object.entries(source);

                if (entries.length === 0) {
                    target[prefix || '(root)'] = '{}';
                    return target;
                }

                entries.forEach(([key, value]) => {
                    const nextKey = prefix ? `${prefix}.${key}` : key;
                    toFlatMap(value, nextKey, target);
                });

                return target;
            }

            target[prefix || '(root)'] = String(source);
            return target;
        }

        function renderEmptyState(message) {
            tableHead.innerHTML = '';
            tableBody.innerHTML = '';
            emptyMessage.textContent = message;
            emptyMessage.classList.remove('d-none');
            table.classList.add('d-none');
        }

        function renderSingleJson(record, label) {
            if (!record) {
                renderEmptyState('Sem dados para exibir.');
                return;
            }

            const flat = toFlatMap(record);
            const keys = Object.keys(flat).sort();

            if (keys.length === 0) {
                renderEmptyState('Sem atributos para exibir.');
                return;
            }

            tableHead.innerHTML = `
                <tr>
                    <th style="width: 45%;">Atributo</th>
                    <th>${label}</th>
                </tr>
            `;

            tableBody.innerHTML = keys.map((key) => `
                <tr>
                    <td><code>${key}</code></td>
                    <td>${flat[key]}</td>
                </tr>
            `).join('');

            emptyMessage.classList.add('d-none');
            table.classList.remove('d-none');
        }

        function renderChanges(beforeRecord, afterRecord) {
            const before = toFlatMap(beforeRecord || {});
            const after = toFlatMap(afterRecord || {});
            const keys = Array.from(new Set([...Object.keys(before), ...Object.keys(after)])).sort();

            if (keys.length === 0) {
                renderEmptyState('Sem dados para comparar.');
                return;
            }

            const changedKeys = keys.filter((key) => {
                const oldValue = Object.prototype.hasOwnProperty.call(before, key) ? before[key] : '-';
                const newValue = Object.prototype.hasOwnProperty.call(after, key) ? after[key] : '-';
                return oldValue !== newValue;
            });

            if (changedKeys.length === 0) {
                renderEmptyState('Nenhuma mudanca detectada entre os registros.');
                return;
            }

            tableHead.innerHTML = `
                <tr>
                    <th style="width: 35%;">Atributo</th>
                    <th style="width: 25%;">Anterior</th>
                    <th style="width: 25%;">Atual</th>
                </tr>
            `;

            tableBody.innerHTML = changedKeys.map((key) => {
                const oldValue = Object.prototype.hasOwnProperty.call(before, key) ? before[key] : '-';
                const newValue = Object.prototype.hasOwnProperty.call(after, key) ? after[key] : '-';

                return `
                    <tr>
                        <td><code>${key}</code></td>
                        <td>${oldValue}</td>
                        <td>${newValue}</td>
                    </tr>
                `;
            }).join('');

            emptyMessage.classList.add('d-none');
            table.classList.remove('d-none');
        }

        document.querySelectorAll('.btn-json-view').forEach((button) => {
            button.addEventListener('click', () => {
                const mode = button.dataset.mode;
                const rowId = button.dataset.id;
                const rowData = historicosJsonMap[String(rowId)] || {};
                const registro = rowData.registro ?? null;
                const anterior = rowData.anterior ?? null;
                lastTriggerButton = button;
                updateShowLink(rowData, mode);

                if (mode === 'registro') {
                    title.textContent = `Historico #${rowId} - JSON Atual`;
                    renderSingleJson(registro, 'Valor Atual');
                } else if (mode === 'anterior') {
                    title.textContent = `Historico #${rowId} - JSON Anterior`;
                    renderSingleJson(anterior, 'Valor Anterior');
                } else {
                    title.textContent = `Historico #${rowId} - Mudancas`;
                    renderChanges(anterior, registro);
                }

                modal.show();
            });
        });

        modalElement.addEventListener('hide.bs.modal', () => {
            const activeElement = document.activeElement;
            if (activeElement && modalElement.contains(activeElement)) {
                activeElement.blur();
            }
        });

        modalElement.addEventListener('hidden.bs.modal', () => {
            if (lastTriggerButton) {
                lastTriggerButton.focus();
            }

            showLinkWrapper.classList.add('d-none');
            showLink.href = '#';
        });
    })();
</script>
@endsection
