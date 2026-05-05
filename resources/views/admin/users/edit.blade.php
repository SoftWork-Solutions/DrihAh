@extends('layouts.main')

@section('title', 'Editar Usuario')

@section('content')
<section class="py-4">
    <h1 class="mb-4">@include('layouts.cabecalho', ['titulo' => 'Editar Usuario', 'rota' => 'admin.users.index'])</h1>

    <form action="{{ route('admin.users.update', $user->id) }}" method="post" class="card p-3" id="userEditForm">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Nome</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Nova Senha (opcional)</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Confirmacao da Nova Senha</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label">Roles</label>
                <select name="roles[]" id="rolesSelect" class="form-select" multiple data-original-roles="{{ $user->roles->pluck('name')->sort()->implode(',') }}" {{ auth()->id() === $user->id ? 'disabled' : '' }}>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>{{ $role->name }}</option>
                    @endforeach
                </select>
                @if(auth()->id() === $user->id)
                    <small class="text-muted">Voce nao pode alterar seus proprios papeis por esta tela.</small>
                @endif
            </div>
            <div class="col-12">
                <label class="form-label">Justificativa da alteracao</label>
                <textarea name="justificativa" class="form-control" rows="3" minlength="5" maxlength="1000" required>{{ old('justificativa') }}</textarea>
                <small class="text-muted">Obrigatoria para alteracoes de usuario.</small>
            </div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Salvar</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.users.index') }}">Cancelar</a>
            </div>
        </div>
    </form>
</section>

<div class="modal fade" id="userRoleConfirmStep1" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmacao 1 de 3</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Voce esta alterando as roles deste usuario. Deseja continuar?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="userRoleNext1">Continuar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="userRoleConfirmStep2" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmacao 2 de 3</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Essa alteracao pode impactar permissoes de acesso do usuario. Confirmar novamente?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="userRoleNext2">Continuar</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="userRoleConfirmStep3" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmacao 3 de 3</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Ultima confirmacao. Deseja salvar as alteracoes de role?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="userRoleFinish">Prosseguir</button>
            </div>
        </div>
    </div>
</div>

<script>
    (() => {
        const form = document.getElementById('userEditForm');
        const rolesSelect = document.getElementById('rolesSelect');

        if (!form || !rolesSelect || rolesSelect.disabled) {
            return;
        }

        let canSubmitAfterConfirmation = false;
        let movingBetweenModals = false;

        const modal1El = document.getElementById('userRoleConfirmStep1');
        const modal2El = document.getElementById('userRoleConfirmStep2');
        const modal3El = document.getElementById('userRoleConfirmStep3');

        const modal1 = new bootstrap.Modal(modal1El);
        const modal2 = new bootstrap.Modal(modal2El);
        const modal3 = new bootstrap.Modal(modal3El);

        function selectedRoles() {
            return Array.from(rolesSelect.selectedOptions)
                .map((option) => option.value)
                .sort()
                .join(',');
        }

        function hasRoleChanges() {
            return selectedRoles() !== (rolesSelect.dataset.originalRoles || '');
        }

        function resetFlags() {
            if (movingBetweenModals) {
                movingBetweenModals = false;
                return;
            }

            canSubmitAfterConfirmation = false;
        }

        form.addEventListener('submit', (event) => {
            if (canSubmitAfterConfirmation) {
                return;
            }

            if (!hasRoleChanges()) {
                return;
            }

            event.preventDefault();
            modal1.show();
        });

        document.getElementById('userRoleNext1').addEventListener('click', () => {
            movingBetweenModals = true;
            modal1.hide();
            modal2.show();
        });

        document.getElementById('userRoleNext2').addEventListener('click', () => {
            movingBetweenModals = true;
            modal2.hide();
            modal3.show();
        });

        document.getElementById('userRoleFinish').addEventListener('click', () => {
            canSubmitAfterConfirmation = true;
            modal3.hide();
            form.submit();
        });

        modal1El.addEventListener('hidden.bs.modal', resetFlags);
        modal2El.addEventListener('hidden.bs.modal', resetFlags);
        modal3El.addEventListener('hidden.bs.modal', resetFlags);
    })();
</script>
@endsection
