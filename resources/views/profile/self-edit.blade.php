@extends('layouts.main')

@section('title', 'Meu Perfil')

@section('content')
<section class="py-4">
    <h1 class="mb-4">@include('layouts.cabecalho', ['titulo' => 'Meu Perfil', 'rota' => 'home'])</h1>

    <form action="{{ route('perfil.update') }}" method="post" class="card p-3">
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
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Salvar</button>
                <a class="btn btn-outline-secondary" href="{{ route('home') }}">Voltar</a>
            </div>
        </div>
    </form>
</section>
@endsection
