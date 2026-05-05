@extends('layouts.main')

@section('title', 'Gerenciar Recebimentos Recorrentes')

@section('content')
<section class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h1 class="mb-0"> @include('layouts.cabecalho', ['titulo' => 'Gerenciar Recebimentos Recorrentes', 'rota' => 'financeiro.recebimentos_recorrentes.index'])</h1>

                <a href="{{ route('financeiro.recebimentos_recorrentes.index') }}" class="btn btn-outline-secondary">Voltar</a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Recebimento</th>
                            <th>Valor</th>
                            <th>Vencimento</th>
                            <th>Tipo</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bills as $bill)
                        <tr>
                            <td>{{ $bill->descricao }}</td>
                            <td>R$ {{ number_format($bill->valor, 2, ',', '.') }}</td>
                            <td>{{ optional($bill->data_recebimento)->format('d/m/Y') }}</td>
                            <td><span class="badge text-bg-secondary">{{ $bill->tipo_pagamento ?? 'dinheiro' }}</span></td>
                            <td class="text-center">
                                <a href="{{ route('financeiro.recebimentos_recorrentes.edit', $bill->id) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                                <a href="#" class="btn btn-sm btn-outline-danger disabled" aria-disabled="true">Excluir</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Nenhum recebimento recorrente cadastrado.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection