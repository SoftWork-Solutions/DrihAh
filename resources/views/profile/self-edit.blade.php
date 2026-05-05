@extends('layouts.main')

@section('title', 'Meu Perfil')

@section('content')
<section class="py-4">
    <h1 class="mb-4">@include('layouts.cabecalho', ['titulo' => 'Meu Perfil', 'rota' => 'home'])</h1>

    <form action="{{ route('perfil.update') }}" method="post" class="card p-3" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Foto de Perfil</label>
                <input type="file" name="photo" class="form-control" accept=".jpg,.jpeg,.png">
                <small class="text-muted">Formatos aceitos: JPG, JPEG ou PNG (maximo 1MB).</small>
            </div>
            <div class="col-md-6 d-flex align-items-end">
                <img src="{{ $user->profile_photo_url }}" alt="Foto atual" class="rounded" width="200" height="150">
            </div>
            <div class="col-12">
                @if($user->profile_photo_path)
                    <form action="{{ route('perfil.photo.destroy') }}" method="post" class="d-inline">
                        @csrf
                        <button class="btn btn-outline-danger" type="submit">Remover Foto Atual</button>
                    </form>
                @endif
            </div>
            <div class="col-md-6">
                <label class="form-label">Nome</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
            </div>
            <div class="col-md-6 d-flex align-items-end">
                <small class="text-muted">Email e senha sao gerenciados apenas por administrador ou super-admin.</small>
            </div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Salvar</button>
                <a class="btn btn-outline-secondary" href="{{ route('home') }}">Voltar</a>
            </div>
        </div>
    </form>
</section>
@endsection
