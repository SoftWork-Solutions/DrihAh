@extends('layouts.main')

@section('title', 'Home')
@section('content')

<div class="container mt-5 pt-5">
    <h1 class="mb-4">@include('layouts.cabecalho', ['titulo' => 'Criar Comanda', 'rota' => 'comandas'])</h1>

    <div class="container py-3">
        <div class="row align-items-center g-2">

            <span class="badge bg-info p-2 fs-6">Entregue</span>
            <div class="col">
                <div id="comandasScroller" class="horizontal-scroll d-flex gap-3 overflow-auto px-2">
                    @foreach ($comandas as $comanda)
                    @if ($comanda->status == 3)
                    <div class="card border border-black flex-shrink-0" style="width: 18rem; height: 18rem;">
                        <div class="card-body">
                            <h5 class="card-title">
                                Comanda id: {{ $comanda->id }}
                            </h5>
                            <h5 class="card-title">
                                Cliente: {{ $comanda->cliente->nome }}
                            </h5>
                    <span class="badge bg-info p-2 fs-6">Entregue</span>
                            <p class="card-text">
                                {{ $comanda->descricao ?? 'Some quick example text to build on the card title and make up the bulk of the card’s content.' }}
                            </p>
                            <a href="#" class="btn btn-primary">Go #Go somewhere</a>
                        </div>
                    </div>

                    @endif

                    @if($loop->last && !$comandas->where('status', 3)->count())
                    <div class="card border border-black flex-shrink-0" style="width: 18rem; height: 18rem;">
                        <div class="card-body">
                            <h5 class="card-title">
                                Não há comandas do tipo
                            </h5>
                    <span class="badge bg-info p-2 fs-6">Entregue</span>
                            <p class="card-text">
                                Por enquanto não há comandas finalizadas.
                            </p>
                            <a href="#" class="btn btn-primary">Go #Go somewhere</a>
                        </div>
                    </div>

                    @endif
                    @endforeach
                </div>
            </div>

        </div>
    </div>