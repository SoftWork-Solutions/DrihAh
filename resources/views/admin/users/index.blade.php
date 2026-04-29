@extends('layouts.main')

@section('title', 'Usuarios')

@section('content')
<section class="py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h1 class="mb-0">@include('layouts.cabecalho', ['titulo' => 'Usuarios', 'rota' => 'admin.index'])</h1>
        @can('criar-usuarios')
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">Novo Usuario</a>
        @endcan
    </div>

    <form method="get" action="{{ route('admin.users.index') }}" class="card card-body mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-6">
                <label class="form-label">Buscar</label>
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Nome ou e-mail">
            </div>
            <div class="col-md-4">
                <label class="form-label">Role</label>
                <select name="role" class="form-select">
                    <option value="">Todas</option>
                    @foreach($availableRoles as $roleName)
                        <option value="{{ $roleName }}" {{ ($role ?? '') === $roleName ? 'selected' : '' }}>{{ $roleName }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-outline-primary w-100" type="submit">Filtrar</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary w-100">Limpar</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>
                            <a href="{{ route('admin.users.index', array_merge(request()->query(), ['sort' => 'id', 'direction' => (($sort ?? 'name') === 'id' && ($direction ?? 'asc') === 'asc') ? 'desc' : 'asc'])) }}" class="text-decoration-none">ID</a>
                        </th>
                        <th>
                            <a href="{{ route('admin.users.index', array_merge(request()->query(), ['sort' => 'name', 'direction' => (($sort ?? 'name') === 'name' && ($direction ?? 'asc') === 'asc') ? 'desc' : 'asc'])) }}" class="text-decoration-none">Nome</a>
                        </th>
                        <th>
                            <a href="{{ route('admin.users.index', array_merge(request()->query(), ['sort' => 'email', 'direction' => (($sort ?? 'name') === 'email' && ($direction ?? 'asc') === 'asc') ? 'desc' : 'asc'])) }}" class="text-decoration-none">Email</a>
                        </th>
                        <th>
                            <a href="{{ route('admin.users.index', array_merge(request()->query(), ['sort' => 'roles_count', 'direction' => (($sort ?? 'name') === 'roles_count' && ($direction ?? 'asc') === 'asc') ? 'desc' : 'asc'])) }}" class="text-decoration-none">Roles</a>
                        </th>
                        <th class="text-end">Acoes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->roles->pluck('name')->implode(', ') ?: '-' }} <span class="text-muted">({{ $user->roles_count }})</span></td>
                            <td class="text-end">
                                @can('editar-usuarios')
                                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                                @endcan
                                @can('excluir-usuarios')
                                    <form action="{{ route('admin.users.destroy', $user->id) }}" method="post" class="d-inline form-delete-with-justificativa" data-entity-name="{{ $user->name }}">
                                        @csrf
                                        <input type="hidden" name="justificativa" value="">
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Excluir</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">Nenhum usuario encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $users->links() }}
    </div>
</section>

<script>
    (() => {
        document.querySelectorAll('.form-delete-with-justificativa').forEach((form) => {
            form.addEventListener('submit', (event) => {
                const nome = form.dataset.entityName || 'registro';
                const justificativa = window.prompt(`Informe a justificativa para excluir "${nome}":`);

                if (justificativa === null) {
                    event.preventDefault();
                    return;
                }

                if (justificativa.trim().length < 5) {
                    event.preventDefault();
                    window.alert('A justificativa deve ter ao menos 5 caracteres.');
                    return;
                }

                const input = form.querySelector('input[name="justificativa"]');
                if (input) {
                    input.value = justificativa.trim();
                }
            });
        });
    })();
</script>
@endsection
