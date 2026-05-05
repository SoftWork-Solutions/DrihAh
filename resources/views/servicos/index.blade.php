@extends('layouts.main')

@section('title', 'Servicos')

@section('content')

@php
    $sortAtual = $sort ?? request('sort', 'id');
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

<div class="container mt-5 pt-5">
    <h1 class="mb-4"> @include('layouts.cabecalho', ['titulo' => 'Lista de Serviços', 'rota' => 'home'])</h1>
    @can('criar-servicos')
        <div class="d-flex justify-content-end">
            <a href="/servicos/create" style="text-decoration: none;">
                <button type="button" class="btn btn-outline-primary p-2"> Novo serviço</button>
            </a>
        </div>
    @endcan

    <table class="table table-striped">
        <thead>
            <tr>
                <th><a href="{{ $sortUrl('id') }}" class="text-decoration-none text-dark">ID{{ $sortIcon('id') }}</a></th>
                <th><a href="{{ $sortUrl('nome') }}" class="text-decoration-none text-dark">Nome{{ $sortIcon('nome') }}</a></th>
                <th><a href="{{ $sortUrl('preco') }}" class="text-decoration-none text-dark">Preço{{ $sortIcon('preco') }}</a></th>
                <th><a href="{{ $sortUrl('tempo_estimado') }}" class="text-decoration-none text-dark">Tempo Estimado{{ $sortIcon('tempo_estimado') }}</a></th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @if (count($servicos) == 0)
            <tr>
                <td colspan="20" class="text-center">Nenhum serviço encontrado.</td>
            </tr>
            @else
            @foreach ($servicos as $servico)
            <tr>
                <td class="align-middle">{{ $servico->id }}</td>
                <td class="align-middle">{{ $servico->nome }}</td>
                <td class="align-middle">{{ 'R$ ' . number_format((float) $servico->preco, 2, ',', '.') }}</td>
                <td class="align-middle">{{ $servico->tempo_estimado }}</td>
                <td class="align-middle">
                    @can('editar-servicos')
                        <a href="/servicos/{{ $servico->id }}/edit" class="btn btn-outline-primary p-2">Editar</a>
                    @endcan

                    @can('excluir-servicos')
                        <form action="{{ route('servicos.destroy', $servico->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir esse serviço?');">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger p-2">Excluir</button>
                        </form>
                    @endcan
                </td>
            </tr>
            @endforeach
            @endif
        </tbody>
    </table>

    <div class="mt-3 d-flex justify-content-center">
        {{ $servicos->links() }}
    </div>
</div>
@endsection