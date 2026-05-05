@extends('layouts.main')

@section('title', 'Home')
@section('content')


@php
$user = Auth::user();
@endphp
<div class="d-flex flex-column align-items-center">

    <h1>Bem vindo(a) à home,

        @auth
        {{$user->name}}
        @endauth
    </h1>

    @guest
    <p>você não está logado</p>
    @endguest

    @can('ver-os')
    <div class="container py-3">
        <div class="row align-items-center g-2">

            <span class="badge bg-warning p-2 fs-5">Pendentes</span>

            <div class="col">
                @php $pendentes = $comandas->where('status', 1); @endphp
                <div class="position-relative">
                    <button class="btn btn-outline-secondary scroll-btn position-absolute top-50 start-0 translate-middle-y z-1 rounded-circle shadow"
                            style="width:2.5rem;height:2.5rem;padding:0;"
                            onclick="scrollCarousel('scrollerPendentes', -320)" aria-label="Anterior">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <div id="scrollerPendentes" class="horizontal-scroll d-flex gap-3 overflow-auto px-5" style="scroll-behavior:smooth;">
                        @if ($pendentes->isEmpty())
                        <div class="card border border-black flex-shrink-0" style="width: 18rem; height: 18rem;">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">
                                    Não há ordens de serviço do tipo
                                </h5>
                                <span class="badge bg-warning p-2 fs-6">Pendente</span>
                                <p class="card-text">
                                    Por enquanto não há ordens de serviço pendentes.
                                </p>
                                @can('criar-os')
                                    <a href="{{ route('comandas.create') }}" class="btn btn-primary align-self-end mt-auto">Criar OS</a>
                                @endcan
                            </div>
                        </div>
                        @else
                        @foreach ($pendentes as $comanda)
                        <div class="card border border-black flex-shrink-0" style="width: 18rem; height: auto; min-height: 18rem;">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">
                                    OS #{{ $comanda->id }}
                                </h5>
                                <h5 class="card-title">
                                    Cliente: {{ $comanda->cliente->nome }}
                                </h5>
                                <span class="badge bg-warning p-2 fs-6">Pendente</span>
                                <p class="card-text">Telefone: {{ $comanda->cliente->telefone }}</p>
                                <p class="card-text">Criação do Pedido: {{ $comanda->created_at->format('d/m/Y') }}</p>
                                <p class="card-text">
                                    {{ $comanda->descricao ?? 'Não há descrição para essa OS.' }}
                                </p>
                                <a href="comandas?search={{ $comanda->id }}" class="btn btn-primary align-self-end mt-auto">Visualizar OS #{{ $comanda->id }}</a>
                            </div>
                        </div>
                        @endforeach
                        @endif
                    </div>
                    <button class="btn btn-outline-secondary scroll-btn position-absolute top-50 end-0 translate-middle-y z-1 rounded-circle shadow"
                            style="width:2.5rem;height:2.5rem;padding:0;"
                            onclick="scrollCarousel('scrollerPendentes', 320)" aria-label="Próximo">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>

        </div>
    </div>

    <div class="container py-3">
        <div class="row align-items-center g-2">

            <span class="badge bg-success p-2 fs-5">Finalizado</span>
            <div class="col">
                @php $finalizadas = $comandas->where('status', 2); @endphp
                <div class="position-relative">
                    <button class="btn btn-outline-secondary scroll-btn position-absolute top-50 start-0 translate-middle-y z-1 rounded-circle shadow"
                            style="width:2.5rem;height:2.5rem;padding:0;"
                            onclick="scrollCarousel('scrollerFinalizadas', -320)" aria-label="Anterior">
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <div id="scrollerFinalizadas" class="horizontal-scroll d-flex gap-3 overflow-auto px-5" style="scroll-behavior:smooth;">
                        @if ($finalizadas->isEmpty())
                        <div class="card border border-black flex-shrink-0" style="width: 18rem; height: 18rem;">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">
                                    Não há ordens de serviço do tipo
                                </h5>
                                <span class="badge bg-success p-2 fs-6">Finalizado</span>
                                <p class="card-text">
                                    Por enquanto não há ordens de serviço finalizadas.
                                </p>
                                @can('criar-os')
                                    <a href="{{ route('comandas.create') }}" class="btn btn-primary align-self-end mt-auto">Criar OS</a>
                                @endcan
                            </div>
                        </div>
                        @else
                        @foreach ($finalizadas as $comanda)
                        <div class="card border border-black flex-shrink-0" style="width: 18rem; height: auto; min-height: 18rem;">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">
                                    OS #{{ $comanda->id }}
                                </h5>
                                <h5 class="card-title">
                                    Cliente: {{ $comanda->cliente->nome }}
                                </h5>
                                <span class="badge bg-success p-2 fs-6">Finalizado</span>
                                <p class="card-text">Telefone: {{ $comanda->cliente->telefone }}</p>
                                <p class="card-text">Criação do Pedido: {{ $comanda->created_at->format('d/m/Y') }}</p>
                                <p class="card-text">
                                    {{ $comanda->descricao ?? 'Não há descrição para essa OS.' }}
                                </p>
                                <a href="comandas?search={{ $comanda->id }}" class="btn btn-primary align-self-end mt-auto">Visualizar OS #{{ $comanda->id }}</a>
                            </div>
                        </div>
                        @endforeach
                        @endif
                    </div>
                    <button class="btn btn-outline-secondary scroll-btn position-absolute top-50 end-0 translate-middle-y z-1 rounded-circle shadow"
                            style="width:2.5rem;height:2.5rem;padding:0;"
                            onclick="scrollCarousel('scrollerFinalizadas', 320)" aria-label="Próximo">
                        <i class="fas fa-chevron-right"></i>
                    </button>
                </div>
            </div>

        </div>
    </div>

    <script>
        function scrollCarousel(id, amount) {
            const el = document.getElementById(id);
            if (el) el.scrollBy({ left: amount, behavior: 'smooth' });
        }
    </script>
    <p >
        Caso não tenha localizado a OS desejada acima, verifique se ela já foi entregue ou se foi cancelada.
    </p>
        <div class="d-flex justify-content-between w-50">
            <a href="{{ route('comandas.entregues') }}" class="btn btn-info mb-3 align-self-start w-auto fs-5 text-white">Ver OS Entregues</a>
            <a href="{{ route('comandas.canceladas') }}" class="btn btn-danger mb-3 align-self-end w-auto fs-5">Ver OS Canceladas</a>

        </div>
    @endcan
@endsection