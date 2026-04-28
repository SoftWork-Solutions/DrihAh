@extends('layouts.main')

@section('title', 'Administracao')

@section('content')
<section class="py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h1 class="mb-0">@include('layouts.cabecalho', ['titulo' => 'Administracao', 'rota' => 'home'])</h1>
    </div>

    <div class="row g-3">
        @can('ver-usuarios')
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Usuarios</h5>
                        <p class="text-muted">Gerencie contas e papeis dos usuarios.</p>
                        <a class="btn btn-outline-primary mt-auto" href="{{ route('admin.users.index') }}">Acessar</a>
                    </div>
                </div>
            </div>
        @endcan
        @can('ver-roles')
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Roles</h5>
                        <p class="text-muted">Defina grupos de acesso e vincule permissoes.</p>
                        <a class="btn btn-outline-primary mt-auto" href="{{ route('admin.roles.index') }}">Acessar</a>
                    </div>
                </div>
            </div>
        @endcan
        @if(auth()->user()?->hasRole('super-admin'))
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Permissoes</h5>
                        <p class="text-muted">Cadastre e mantenha permissoes do sistema.</p>
                        <a class="btn btn-outline-primary mt-auto" href="{{ route('admin.permissions.index') }}">Acessar</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">Postmark</h5>
                        <p class="text-muted">Valide configuracao e envie email de teste pelo Postmark.</p>
                        <a class="btn btn-outline-primary mt-auto" href="{{ route('admin.postmark.index') }}">Acessar</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
