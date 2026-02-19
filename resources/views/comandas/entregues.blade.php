@extends('layouts.main')

@section('title', 'Ordens de Serviço Entregues')
@section('content')

<style>
    .comandas-grid {
        display: grid;
        grid-template-columns: repeat(1, 1fr);
        gap: 1rem;
    }

    @media (min-width: 576px) {
        .comandas-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (min-width: 768px) {
        .comandas-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (min-width: 992px) {
        .comandas-grid {
            grid-template-columns: repeat(4, 1fr);
        }
    }

    @media (min-width: 1200px) {
        .comandas-grid {
            grid-template-columns: repeat(5, 1fr);
        }
    }

    .comandas-grid .card {
        display: flex;
        flex-direction: column;
    }

    .comandas-grid .card .card-body {
        display: flex;
        flex-direction: column;
    }
</style>

<div id="search-container" class="col-md-12 mb-4 mt-5 pt-5">
    <form action="/comandas" method="GET">
        <h1>Busque por uma ordem de serviço entregue: {{ request()->get('search') }}</h1>
        <div class="input-group">
            <input type="text" name="search" id="search" class="form-control form-control-lg " placeholder="Buscar ordem de serviço por id, nome do cliente ou serviço..." value="{{ request()->get('search') }}">
            <button type="submit" class="btn btn-primary fs-5">Buscar</button>
        </div>
    </form>
</div>

<div class="container mt-5 pt-5">
    <h1 class="mb-4">@include('layouts.cabecalho', ['titulo' => 'Ordens de Serviço Entregues', 'rota' => 'home'])</h1>

    <div class="container py-3">
        <div class="row align-items-center g-2">

            <span class="badge bg-info p-2 fs-5">Entregues</span>
            <div class="col">
                @php $entregues = $comandas->where('status', 3); @endphp

                @if ($entregues->isEmpty())
                <div class="comandas-grid px-2">
                    <div class="card border border-black">
                        <div class="card-body">
                            <h5 class="card-title">Não há ordem de serviço do tipo</h5>
                            <span class="badge bg-info p-2 fs-6">Entregue</span>
                            <p class="card-text">Por enquanto não há ordens de serviço entregues.</p>
                        </div>
                    </div>
                </div>
                @else

                <div id="comandasGrid" class="comandas-grid px-2">
                    @foreach ($entregues as $comanda)
                    <div class="card border border-black h-100" style="width: 18rem; height: auto; min-height: 18rem;" >
                        <div class=" card-body">
                        <h5 class="card-title">Ordem de Serviço id: {{ $comanda->id }}</h5>
                        <h5 class="card-title">Cliente: {{ $comanda->cliente->nome }}</h5>
                        <span class="badge bg-info p-2 fs-6">Entregue</span>
                        <p class="card-text">Telefone: {{ $comanda->cliente->telefone }}</p>
                        <p class="card-text">Criação do Pedido: {{ $comanda->created_at->format('d/m/Y') }}</p>
                        <p class="card-text">{{ $comanda->descricao ?? 'Não há descrição para essa ordem de serviço.' }}</p>
                        <a href="/comandas?search={{ $comanda->id }}" class="btn btn-info align-self-end mt-auto text-white">Visualizar ordem de serviço {{ $comanda->id }}</a>
                    </div>
                </div>
                @endforeach
            </div>

            @endif
        </div>

    </div>
</div>
</div>
@endsection