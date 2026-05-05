@extends('layouts.main')

@section('title', 'Roles')

@section('content')
<section class="py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h1 class="mb-0">@include('layouts.cabecalho', ['titulo' => 'Roles', 'rota' => 'admin.index'])</h1>
        @can('criar-roles')
            <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">Nova Role</a>
        @endcan
    </div>

    <form method="get" action="{{ route('admin.roles.index') }}" class="card card-body mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-7">
                <label class="form-label">Buscar</label>
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Nome da role">
            </div>
            <div class="col-md-3">
                <label class="form-label">Qtd. de permissoes</label>
                <input type="number" min="0" name="permissions_count" value="{{ $permissionsCount ?? '' }}" class="form-control" placeholder="Ex: 4">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-outline-primary w-100" type="submit">Filtrar</button>
                <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary w-100">Limpar</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>
                            <a href="{{ route('admin.roles.index', array_merge(request()->query(), ['sort' => 'id', 'direction' => (($sort ?? 'name') === 'id' && ($direction ?? 'asc') === 'asc') ? 'desc' : 'asc'])) }}" class="text-decoration-none">ID</a>
                        </th>
                        <th>
                            <a href="{{ route('admin.roles.index', array_merge(request()->query(), ['sort' => 'name', 'direction' => (($sort ?? 'name') === 'name' && ($direction ?? 'asc') === 'asc') ? 'desc' : 'asc'])) }}" class="text-decoration-none">Nome</a>
                        </th>
                        <th>
                            <a href="{{ route('admin.roles.index', array_merge(request()->query(), ['sort' => 'permissions_count', 'direction' => (($sort ?? 'name') === 'permissions_count' && ($direction ?? 'asc') === 'asc') ? 'desc' : 'asc'])) }}" class="text-decoration-none">Permissoes</a>
                        </th>
                        <th class="text-end">Acoes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($roles as $role)
                        <tr>
                            <td>{{ $role->id }}</td>
                            <td>{{ $role->name }}</td>
                            <td>{{ $role->permissions->pluck('name')->implode(', ') ?: '-' }} <span class="text-muted">({{ $role->permissions_count }})</span></td>
                            <td class="text-end">
                                @can('editar-roles')
                                    <button type="button" class="btn btn-sm btn-outline-secondary btn-role-edit" data-role-name="{{ $role->name }}" data-edit-url="{{ route('admin.roles.edit', $role->id) }}">Editar</button>
                                @endcan
                                @can('excluir-roles')
                                    <form action="{{ route('admin.roles.destroy', $role->id) }}" method="post" class="d-inline form-role-delete" data-role-name="{{ $role->name }}">
                                        @csrf
                                        <input type="hidden" name="justificativa" value="">
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Excluir</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-4">Nenhuma role encontrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $roles->links() }}
    </div>
</section>

<div class="modal fade" id="roleConfirmStep1" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmacao 1 de 3</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Voce esta prestes a alterar dados da role <strong id="roleActionNameStep1"></strong>. Deseja continuar?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="roleConfirmNext1">Continuar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="roleConfirmStep2" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmacao 2 de 3</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Esta acao pode impactar usuarios vinculados a esta role. Confirmar novamente?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="roleConfirmNext2">Continuar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="roleConfirmStep3" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmacao 3 de 3</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Ultima confirmacao. Prosseguir com esta alteracao de role?
                <div class="mt-3" id="roleDeleteJustificativaContainer" style="display: none;">
                    <label for="roleDeleteJustificativa" class="form-label">Justificativa da exclusao</label>
                    <textarea id="roleDeleteJustificativa" class="form-control" rows="3" minlength="5" maxlength="1000" placeholder="Obrigatoria para exclusao."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="roleConfirmFinish">Prosseguir</button>
            </div>
        </div>
    </div>
</div>

<script>
    (() => {
        let pendingAction = null;
        let pendingUrl = null;
        let pendingForm = null;
        let movingBetweenModals = false;

        const modal1 = new bootstrap.Modal(document.getElementById('roleConfirmStep1'));
        const modal2 = new bootstrap.Modal(document.getElementById('roleConfirmStep2'));
        const modal3 = new bootstrap.Modal(document.getElementById('roleConfirmStep3'));

        const roleActionNameStep1 = document.getElementById('roleActionNameStep1');
        const roleDeleteJustificativaContainer = document.getElementById('roleDeleteJustificativaContainer');
        const roleDeleteJustificativa = document.getElementById('roleDeleteJustificativa');

        function resetPending() {
            if (movingBetweenModals) {
                movingBetweenModals = false;
                return;
            }

            pendingAction = null;
            pendingUrl = null;
            pendingForm = null;
            roleDeleteJustificativa.value = '';
            roleDeleteJustificativaContainer.style.display = 'none';
        }

        document.querySelectorAll('.btn-role-edit').forEach((button) => {
            button.addEventListener('click', () => {
                pendingAction = 'edit';
                pendingUrl = button.dataset.editUrl;
                roleActionNameStep1.textContent = button.dataset.roleName || 'selecionada';
                modal1.show();
            });
        });

        document.querySelectorAll('.form-role-delete').forEach((form) => {
            form.addEventListener('submit', (event) => {
                event.preventDefault();
                pendingAction = 'delete';
                pendingForm = form;
                roleActionNameStep1.textContent = form.dataset.roleName || 'selecionada';
                roleDeleteJustificativaContainer.style.display = 'block';
                modal1.show();
            });
        });

        document.getElementById('roleConfirmNext1').addEventListener('click', () => {
            movingBetweenModals = true;
            modal1.hide();
            modal2.show();
        });

        document.getElementById('roleConfirmNext2').addEventListener('click', () => {
            movingBetweenModals = true;
            modal2.hide();
            modal3.show();
        });

        document.getElementById('roleConfirmFinish').addEventListener('click', () => {
            modal3.hide();

            if (pendingAction === 'edit' && pendingUrl) {
                window.location.href = pendingUrl;
                return;
            }

            if (pendingAction === 'delete' && pendingForm) {
                const valor = roleDeleteJustificativa.value.trim();
                if (valor.length < 5) {
                    window.alert('A justificativa da exclusao deve ter ao menos 5 caracteres.');
                    return;
                }

                const justificativaInput = pendingForm.querySelector('input[name="justificativa"]');
                if (justificativaInput) {
                    justificativaInput.value = valor;
                }

                pendingForm.submit();
                return;
            }

            resetPending();
        });

        document.getElementById('roleConfirmStep1').addEventListener('hidden.bs.modal', resetPending);
        document.getElementById('roleConfirmStep2').addEventListener('hidden.bs.modal', resetPending);
        document.getElementById('roleConfirmStep3').addEventListener('hidden.bs.modal', resetPending);
    })();
</script>
@endsection
