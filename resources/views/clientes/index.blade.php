@extends('layouts.main')

@section('title', 'Clientes')

@section('content')

<div class="container mt-5 pt-5">
    <h1 class="mb-4"> @include('layouts.cabecalho', ['titulo' => 'Lista de Clientes', 'rota' => 'home'])</h1>
    <div class="d-flex justify-content-end">
        <a href="/clientes/create" style="text-decoration: none;">
            <button type="button" class="btn btn-outline-primary p-2"> Novo Cliente</button>
        </a>
    </div>

    <table class="table table-striped table-hover">

        <thead>
            <tr>
                <th >ID</th>
                <th class="w-25 ">Nome</th>
                <th class="w-25 ">Telefone</th>
                <th class="">Descrição</th>
                <th class="w-25 ms-3 ">Ações</th>
            </tr>
        </thead>

        <tbody>

            @if (count($clientes) == 0)
            <tr class="">
                <td colspan="20" class="text-center">Nenhum cliente encontrado.</td>
            </tr>
            @else

            @foreach ($clientes as $cliente)
            <tr>
                <td class="align-middle ">{{ $cliente->id }}</td>
                <td class="align-middle ">{{ $cliente->nome }}</td>
                <td class="align-middle ">{{ $cliente->telefone }}</td>
                <td class="align-middle text-break ">{{ $cliente->descricao }}</td>
                <td class="align-middle ">
                    <a href="/clientes/{{ $cliente->id }}/edit" style="text-decoration: none;">
                        <button type="button" class="btn btn-outline-primary p-2">Editar</button>
                    </a>
                    <a href="/clientes/{{ $cliente->id }}/delete" style="text-decoration: none;">
                        <button type="button" class="btn btn-outline-danger p-2" onclick="return confirm('Tem certeza que deseja excluir esse cliente?')">Excluir</button>
                    </a>
                </td>
            </tr>
            @endforeach

            @endif

        </tbody>
    </table>
</div>
@endsection