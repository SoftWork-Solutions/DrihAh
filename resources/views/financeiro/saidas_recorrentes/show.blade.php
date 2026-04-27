@extends('layouts.main')

@section('title', 'Detalhes da Saída Recorrente')

@section('content')
<div class="container mt-5 pt-5">
    <h1 class="mb-4">
        @include('layouts.cabecalho', ['titulo' => 'Detalhes da Saída Recorrente', 'rota' => 'financeiro.saidas_recorrentes.index'])
    </h1>

    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">{{ $saidaRecorrente->descricao }}</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong>ID:</strong> 
                                <span class="badge bg-secondary">#{{ $saidaRecorrente->id }}</span>
                            </p>
                            <p class="mb-2">
                                <strong>Tipo de Pagamento:</strong> 
                                <span class="badge bg-info">{{ ucfirst($saidaRecorrente->tipo_pagamento) }}</span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2">
                                <strong>Criado em:</strong> 
                                <span>{{ $saidaRecorrente->created_at->format('d/m/Y às H:i') }}</span>
                            </p>
                            <p class="mb-2">
                                <strong>Atualizado em:</strong> 
                                <span>{{ $saidaRecorrente->updated_at->format('d/m/Y às H:i') }}</span>
                            </p>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="p-3 bg-light border rounded">
                                <h6 class="text-muted mb-2">Valor Total</h6>
                                <h4 class="text-success mb-0">{{ $saidaRecorrente->totalFormatado() }}</h4>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light border rounded">
                                <h6 class="text-muted mb-2">Parcelas</h6>
                                <h4 class="text-info mb-0">{{ $saidaRecorrente->qtd_parcelas }}x</h4>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 bg-light border rounded">
                                <h6 class="text-muted mb-2">Valor/Parcela</h6>
                                <h4 class="text-primary mb-0">{{ $saidaRecorrente->valorParcelaFormatado() }}</h4>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="alert alert-info mb-0">
                        <strong>Descrição de Parcelas:</strong> {{ $saidaRecorrente->descricaoParcelas() }}
                    </div>

                    @if($saidaRecorrente->data_encerramento_recorrencia)
                        <div class="mt-3">
                            <p class="mb-0">
                                <strong>Data de Encerramento:</strong> 
                                <span class="badge bg-warning">
                                    {{ $saidaRecorrente->data_encerramento_recorrencia->format('d/m/Y') }}
                                </span>
                            </p>
                        </div>
                    @else
                        <div class="mt-3">
                            <p class="mb-0 text-muted">
                                <em>Sem data de encerramento definida</em>
                            </p>
                        </div>
                    @endif
                </div>
                <div class="card-footer bg-light d-flex gap-2">
                    @can('editar-orcamentos')
                        <a href="{{ route('financeiro.saidas_recorrentes.edit', $saidaRecorrente) }}" class="btn btn-warning">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                    @endcan
                    @can('excluir-orcamentos')
                        <form action="{{ route('financeiro.saidas_recorrentes.destroy', $saidaRecorrente) }}" method="POST" style="display:inline;" onsubmit="return confirm('Confirmar exclusão?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Excluir
                            </button>
                        </form>
                    @endcan
                    <a href="{{ route('financeiro.saidas_recorrentes.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Voltar
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-info mb-3">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Cronograma de Pagamentos</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted"><small>Baseado no parcelamento regular:</small></p>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Valor</th>
                                </tr>
                            </thead>
                            <tbody>
                                @for($i = 1; $i <= $saidaRecorrente->qtd_parcelas; $i++)
                                    <tr>
                                        <td><strong>{{ $i }}ª</strong></td>
                                        <td>{{ $saidaRecorrente->valorParcelaFormatado() }}</td>
                                    </tr>
                                @endfor
                            </tbody>
                            <tfoot>
                                <tr class="table-info">
                                    <th>Total</th>
                                    <th>{{ $saidaRecorrente->totalFormatado() }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
