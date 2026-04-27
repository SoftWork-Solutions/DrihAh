@extends('layouts.main')

@section('title', 'Permissoes')

@section('content')
<section class="py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <h1 class="mb-0">@include('layouts.cabecalho', ['titulo' => 'Permissoes', 'rota' => 'admin.index'])</h1>
        <a href="{{ route('admin.permissions.create') }}" class="btn btn-primary">Nova Permissao</a>
    </div>

    <form method="get" action="{{ route('admin.permissions.index') }}" class="card card-body mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-10">
                <label class="form-label">Buscar</label>
                <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control" placeholder="Nome da permissao">
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-outline-primary w-100" type="submit">Filtrar</button>
                <a href="{{ route('admin.permissions.index') }}" class="btn btn-outline-secondary w-100">Limpar</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>
                            <a href="{{ route('admin.permissions.index', array_merge(request()->query(), ['sort' => 'id', 'direction' => (($sort ?? 'name') === 'id' && ($direction ?? 'asc') === 'asc') ? 'desc' : 'asc'])) }}" class="text-decoration-none">ID</a>
                        </th>
                        <th>
                            <a href="{{ route('admin.permissions.index', array_merge(request()->query(), ['sort' => 'name', 'direction' => (($sort ?? 'name') === 'name' && ($direction ?? 'asc') === 'asc') ? 'desc' : 'asc'])) }}" class="text-decoration-none">Nome</a>
                        </th>
                        <th class="text-end">Acoes</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($permissions as $permission)
                        <tr>
                            <td>{{ $permission->id }}</td>
                            <td>{{ $permission->name }}</td>
                            <td class="text-end">
                                <a href="{{ route('admin.permissions.edit', $permission->id) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                                <form action="{{ route('admin.permissions.destroy', $permission->id) }}" method="post" class="d-inline form-delete-with-justificativa" data-entity-name="{{ $permission->name }}">
                                    @csrf
                                    <input type="hidden" name="justificativa" value="">
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center py-4">Nenhuma permissao encontrada.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $permissions->links() }}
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
