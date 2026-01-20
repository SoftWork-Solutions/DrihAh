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

    <div class="container py-3">
        <div class="row align-items-center g-2">

            <span class="badge bg-warning p-2 fs-5">Pendentes</span>

            <div class="col">
                <div id="comandasScroller" class="horizontal-scroll d-flex gap-3 overflow-auto px-2">
                    @foreach ($comandas as $comanda)
                    @if ($comanda->status == 1)
                    <div class="card border border-black flex-shrink-0" style="width: 18rem; height: auto; min-height: 18rem;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                Comanda id: {{ $comanda->id }}
                            </h5>
                            <h5 class="card-title">
                                Cliente: {{ $comanda->cliente->nome }}
                            </h5>
                            <span class="badge bg-warning p-2 fs-6">Pendente</span>
                              <p class="card-text">Telefone: {{ $comanda->cliente->telefone }}</p>
                            <p class="card-text">Criação do Pedido: {{ $comanda->created_at->format('d/m/Y') }}</p>
                            <p class="card-text">
                                {{ $comanda->descricao ?? 'Não há descrição para essa comanda.' }}
                            </p>
                            <a href="comandas?search={{ $comanda->id }}" class="btn btn-primary align-self-end mt-auto">Visualizar comanda id: {{ $comanda->id }}</a>
                        </div>
                    </div>
                    @endif


                    @if($loop->last && !$comandas->where('status', 1)->count())
                    <div class="card border border-black flex-shrink-0" style="width: 18rem; height: 18rem;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                Não há comandas do tipo
                            </h5>
                            <span class="badge bg-warning p-2 fs-6">Pendente</span>
                            <p class="card-text">
                                Por enquanto não há comandas finalizadas.
                            </p>
                            <a href="{{ route('comandas.create') }}" class="btn btn-primary align-self-end mt-auto">Criar Comanda</a>
                        </div>
                    </div>

                    @endif
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    <div class="container py-3">
        <div class="row align-items-center g-2">

            <span class="badge bg-success p-2 fs-5">Finalizado</span>
            <div class="col">
                <div id="comandasScroller" class="horizontal-scroll d-flex gap-3 overflow-auto px-2">
                    @foreach ($comandas as $comanda)
                    @if ($comanda->status == 2)
                    <div class="card border border-black flex-shrink-0" style="width: 18rem; height: auto; min-height: 18rem;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                Comanda id: {{ $comanda->id }}
                            </h5>
                            <h5 class="card-title">
                                Cliente: {{ $comanda->cliente->nome }}
                            </h5>
                            <span class="badge bg-success p-2 fs-6">Finalizado</span>
                            <p class="card-text">Telefone: {{ $comanda->cliente->telefone }}</p>
                            <p class="card-text">Criação do Pedido: {{ $comanda->created_at->format('d/m/Y') }}</p>
                            <p class="card-text">
                                {{ $comanda->descricao ?? 'Não há descrição para essa comanda.' }}
                            </p>
                            <a href="comandas?search={{ $comanda->id }}" class="btn btn-primary align-self-end mt-auto">Visualizar comanda id: {{ $comanda->id }}</a>
                        </div>
                    </div>

                    @endif

                    @if($loop->last && !$comandas->where('status', 2)->count())
                    <div class="card border border-black flex-shrink-0" style="width: 18rem; height: 18rem;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                Não há comandas do tipo
                            </h5>
                            <span class="badge bg-success p-2 fs-6">Finalizado</span>
                            <p class="card-text">
                                Por enquanto não há comandas finalizadas.
                            </p>
                            <a href="{{ route('comandas.create') }}" class="btn btn-primary align-self-end mt-auto">Criar Comanda</a>
                        </div>
                    </div>

                    @endif
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    <div class="container py-3">
        <div class="row align-items-center g-2">

            <span class="badge bg-info p-2 fs-5">Entregue</span>
            <div class="col">
                <div id="comandasScroller" class="horizontal-scroll d-flex gap-3 overflow-auto px-2">
                    @foreach ($comandas as $comanda)
                    @if ($comanda->status == 3)
                    <div class="card border border-black flex-shrink-0" style="width: 18rem; height: auto; min-height: 18rem;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                Comanda id: {{ $comanda->id }}
                            </h5>
                            <h5 class="card-title">
                                Cliente: {{ $comanda->cliente->nome }}
                            </h5>
                            <span class="badge bg-info p-2 fs-6">Entregue</span>
                            <p class="card-text">Telefone: {{ $comanda->cliente->telefone }}</p>
                            <p class="card-text">Criação do Pedido: {{ $comanda->created_at->format('d/m/Y') }}</p>
                            <p class="card-text">
                                {{ $comanda->descricao ?? 'Não há descrição para essa comanda.' }}
                            </p>
                            <a href="comandas?search={{ $comanda->id }}" class="btn btn-primary align-self-end mt-auto">Visualizar comanda id: {{ $comanda->id }}</a>
                        </div>
                    </div>

                    @endif

                    @if($loop->last && !$comandas->where('status', 3)->count())
                    <div class="card border border-black flex-shrink-0" style="width: 18rem; height: 18rem;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                Não há comandas do tipo
                            </h5>
                            <span class="badge bg-info p-2 fs-6">Entregue</span>
                            <p class="card-text">
                                Por enquanto não há comandas finalizadas.
                            </p>
                            <a href="{{ route('comandas.create') }}" class="btn btn-primary align-self-end mt-auto">Criar Comanda</a>
                        </div>
                    </div>

                    @endif
                    @endforeach
                </div>
            </div>

        </div>
    </div>

    <p >
        Se não encontrou a comanda que busca acima, considere ver se ela não foi cancelada
    </p>
    <button onclick="window.location.href='{{ route('comandas.canceladas') }}'" class="btn btn-danger mb-3 align-self-end w-auto fs-5">Ver Comandas Canceladas</button>
</div>
@endsection