@extends('layouts.main')

@section('title', 'Usuário Não Autorizado')

@section('content')
<section class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-danger shadow-sm">
                <div class="card-body p-5 text-center">
                    <h1 class="display-6 text-danger mb-3">Usuário não autorizado</h1>
                    <p class="lead mb-3">Este usuário não deveria estar no sistema, pois não está autorizado a utilizá-lo.</p>
                    <p class="text-muted mb-4">Solicite ao administrador a atribuição das permissões necessárias ou o bloqueio da conta.</p>

                    <form action="/logout" method="POST" class="d-inline-block">
                        @csrf
                        <button type="submit" class="btn btn-danger">Sair do sistema</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection