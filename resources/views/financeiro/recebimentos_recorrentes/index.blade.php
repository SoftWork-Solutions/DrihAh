@extends('layouts.main')

@section('title', 'Recebimentos Recorrentes')

@section('content')
<div class="container mt-5 pt-5">
    <h1 class="mb-4">
        @include('layouts.cabecalho', ['titulo' => 'Recebimentos Recorrentes', 'rota' => 'financeiro.index'])
    </h1>

    @if(session('msg'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('msg') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        @include('layouts.erros')
    @endif

    @can('criar-orcamentos')
        <div class="mb-3">
            <a href="{{ route('financeiro.recebimentos_recorrentes.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i> Novo Recebimento Recorrente
            </a>
        </div>
    @endcan

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Descrição</th>
                    <th>Total</th>
                    <th>Parcelas</th>
                    <th>Valor/Parcela</th>
                    <th>Tipo Pagamento</th>
                    <th>Encerramento</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recebimentos as $recebimento)
                    <tr>
                        <td><strong>#{{ $recebimento->id }}</strong></td>
                        <td>{{ $recebimento->descricao }}</td>
                        <td>{{ $recebimento->totalFormatado() }}</td>
                        <td class="badge bg-success">{{ $recebimento->qtd_parcelas }}x</td>
                        <td>{{ $recebimento->valorParcelaFormatado() }}</td>
                        <td>
                            <span class="badge bg-secondary">{{ ucfirst($recebimento->tipo_pagamento) }}</span>
                        </td>
                        <td>
                            @if($recebimento->data_encerramento_recorrencia)
                                {{ $recebimento->data_encerramento_recorrencia->format('d/m/Y') }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('financeiro.recebimentos_recorrentes.show', ['recebimento_recorrente' => $recebimento->getKey()]) }}" class="btn btn-sm btn-info" title="Visualizar">
                                <i class="fas fa-eye"></i>
                            </a>
                            @can('editar-orcamentos')
                                <a href="{{ route('financeiro.recebimentos_recorrentes.edit', ['recebimento_recorrente' => $recebimento->getKey()]) }}" class="btn btn-sm btn-warning" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                            @endcan
                            @can('excluir-orcamentos')
                                <form action="{{ route('financeiro.recebimentos_recorrentes.destroy', ['recebimento_recorrente' => $recebimento->getKey()]) }}" method="POST" style="display:inline;" onsubmit="return confirm('Confirmar exclusão?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Excluir">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Nenhum recebimento recorrente cadastrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($recebimentos->hasPages())
        <nav class="mt-4">
            {{ $recebimentos->links() }}
        </nav>
    @endif
</div>
@endsection
