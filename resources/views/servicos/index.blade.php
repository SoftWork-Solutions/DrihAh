@extends('layouts.main')

@section('title', 'Servicos')

@section('content')

<div class="container mt-5 pt-5">
    <h1 class="mb-4"> @include('layouts.cabecalho', ['titulo' => 'Lista de Serviços', 'rota' => 'home'])</h1>
    <div class="d-flex justify-content-end">
        <a href="/servicos/create" style="text-decoration: none;">
            <button type="button" class="btn btn-outline-primary p-2"> Novo serviço</button>
        </a>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th >ID</th>
                <th>Nome</th>
                <th>Preço</th>
                <th>Tempo Estimado</th>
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
                <td class="align-middle">{{ $servico->preco }}</td>
                <td class="align-middle">{{ $servico->tempo_estimado }}</td>
                <td class="align-middle">
                    <a href="/servicos/{{ $servico->id }}/edit" style="text-decoration: none;">
                        <button type="button" class="btn btn-outline-primary p-2">Editar</button>
                    </a>
                    <a href="/servicos/{{ $servico->id }}/delete" style="text-decoration: none;">
                        <button type="button" class="btn btn-outline-danger p-2" onclick="return confirm('Tem certeza que deseja excluir esse serviço?')">Excluir</button>
                    </a>
                </td>
            </tr>
            @endforeach
            @endif
        </tbody>
    </table>
</div>
@endsection