@extends('layouts.main')

@section('title', 'Editar Role')

@section('content')
<section class="py-4">
    <h1 class="mb-4">@include('layouts.cabecalho', ['titulo' => 'Editar Role', 'rota' => 'admin.roles.index'])</h1>

    <form action="{{ route('admin.roles.update', $role->id) }}" method="post" class="card p-3">
        @csrf
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Nome</label>
                <input type="text" name="name" value="{{ old('name', $role->name) }}" class="form-control" required>
            </div>
            <div class="col-12">
                <label class="form-label">Permissoes</label>
                <div class="border rounded p-3" style="max-height: 260px; overflow-y: auto;">
                    <div class="row g-2">
                        @foreach($permissions as $permission)
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        name="permissions[]"
                                        id="permission_edit_{{ $permission->id }}"
                                        value="{{ $permission->name }}"
                                        {{ in_array($permission->name, old('permissions', $role->permissions->pluck('name')->toArray()), true) ? 'checked' : '' }}
                                    >
                                    <label class="form-check-label" for="permission_edit_{{ $permission->id }}">
                                        {{ $permission->name }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="col-12">
                <label class="form-label">Justificativa da alteracao</label>
                <textarea name="justificativa" class="form-control" rows="3" minlength="5" maxlength="1000" required>{{ old('justificativa') }}</textarea>
            </div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Salvar</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.roles.index') }}">Cancelar</a>
            </div>
        </div>
    </form>
</section>
@endsection
