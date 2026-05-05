@extends('layouts.main')

@section('title', 'Saídas Recorrentes')

@section('content')
<div class="container mt-5 pt-5">
    <h1 class="mb-4">
        @include('layouts.cabecalho', ['titulo' => 'Saídas Recorrentes', 'rota' => 'financeiro.saidas_recorrentes.index'])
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
            <a href="{{ route('financeiro.saidas_recorrentes.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Nova Saída Recorrente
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
                @forelse($saidas as $saida)
                    <tr>
                        <td><strong>#{{ $saida->id }}</strong></td>
                        <td>{{ $saida->descricao }}</td>
                        <td>{{ $saida->totalFormatado() }}</td>
                        <td class="badge bg-info">{{ $saida->qtd_parcelas }}x</td>
                        <td>{{ $saida->valorParcelaFormatado() }}</td>
                        <td>
                            <span class="badge bg-secondary">{{ ucfirst($saida->tipo_pagamento) }}</span>
                        </td>
                        <td>
                            @if($saida->data_encerramento_recorrencia)
                                {{ $saida->data_encerramento_recorrencia->format('d/m/Y') }}
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('financeiro.saidas_recorrentes.show', $saida) }}" class="btn btn-sm btn-info" title="Visualizar">
                                <i class="fas fa-eye"></i>
                            </a>
                            @can('editar-orcamentos')
                                <a href="{{ route('financeiro.saidas_recorrentes.edit', $saida) }}" class="btn btn-sm btn-warning" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                            @endcan
                            @can('excluir-orcamentos')
                                <form action="{{ route('financeiro.saidas_recorrentes.destroy', $saida) }}" method="POST" style="display:inline;" onsubmit="return confirm('Confirmar exclusão?')">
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
                        <td colspan="8" class="text-center text-muted">Nenhuma saída recorrente cadastrada.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($saidas->hasPages())
        <nav class="mt-4">
            {{ $saidas->links() }}
        </nav>
    @endif
</div>
@endsection
