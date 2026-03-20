@extends('layouts.main')

@section('title', 'Comprar Produto')

@section('content')

@php
    $sortAtual = $sort ?? request('sort', 'created_at');
    $directionAtual = $direction ?? request('direction', 'desc');

    $sortUrl = function (string $coluna) use ($sortAtual, $directionAtual) {
        $novaDirection = ($sortAtual === $coluna && $directionAtual === 'asc') ? 'desc' : 'asc';
        return request()->fullUrlWithQuery(['sort' => $coluna, 'direction' => $novaDirection, 'page' => 1]);
    };

    $sortIcon = function (string $coluna) use ($sortAtual, $directionAtual) {
        if ($sortAtual !== $coluna) {
            return '';
        }

        return $directionAtual === 'asc' ? ' ↑' : ' ↓';
    };
@endphp

<div id="search-container" class="col-md-12 mb-4 mt-5 pt-5">
    <form action="/comandas" method="GET">
        <h1>Busque uma ordem de serviço: {{ request()->get('search') }}</h1>
        <div class="input-group">
            <input type="text" name="search" id="search" class="form-control" placeholder="Buscar OS por id, nome ou telefone do cliente ou serviço..." value="{{ request()->get('search') }}">
            <button type="submit" class="btn btn-primary">Buscar</button>
        </div>
    </form>
</div>

<div class="container mt-5 pt-5">
    <h1 class="mb-4">@include('layouts.cabecalho', ['titulo' => 'Comprar Produto', 'rota' => 'home'])</h1>
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('comandas.create') }}" class="btn btn-primary">Criar Ordem de Serviço</a>
    </div>
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('checkout') }}" class="btn btn-primary">Checkout</a>
    </div>

</div>
@endsection