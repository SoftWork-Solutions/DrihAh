@extends('layouts.main')

@section('title', 'Editar Permissao')

@section('content')
<section class="py-4">
    <h1 class="mb-4">@include('layouts.cabecalho', ['titulo' => 'Editar Permissao', 'rota' => 'admin.permissions.index'])</h1>

    <form action="{{ route('admin.permissions.update', $permission->id) }}" method="post" class="card p-3">
        @csrf
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Nome</label>
                <input type="text" name="name" value="{{ old('name', $permission->name) }}" class="form-control" required>
            </div>
            <div class="col-12">
                <label class="form-label">Justificativa da alteracao</label>
                <textarea name="justificativa" class="form-control" rows="3" minlength="5" maxlength="1000" required>{{ old('justificativa') }}</textarea>
            </div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Salvar</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.permissions.index') }}">Cancelar</a>
            </div>
        </div>
    </form>
</section>
@endsection
