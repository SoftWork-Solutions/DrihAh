@extends('layouts.main')

@section('title', 'Financeiro')

@section('content')
<section class="py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h1 class="mb-0"> @include('layouts.cabecalho', ['titulo' => 'Painel Financeiro', 'rota' => 'home'])</h1>
        @can('ver-orcamentos')
            <a href="{{ route('financeiro.relatorios') }}" class="btn btn-outline-primary">
                <i class="fas fa-chart-line me-1"></i> Relatórios
            </a>
        @endcan
    </div>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-primary h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Saldo Atual</p>
                    <h4 class="text-primary mb-0">R$ {{ number_format($saldo ?? 0, 2, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-danger h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total a Pagar</p>
                    <h4 class="text-danger mb-0">R$ {{ number_format($totalPagar ?? 0, 2, ',', '.') }}</h4>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-success h-100">
                <div class="card-body">
                    <p class="text-muted mb-2">Total a Receber</p>
                    <h4 class="text-success mb-0">R$ {{ number_format($totalReceber ?? 0, 2, ',', '.') }}</h4>
                </div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header bg-light">
            <h5 class="mb-0">Atalhos Financeiros</h5>
        </div>
        <div class="card-body">
            <div class="row g-2">
                @can('ver-orcamentos')
                    <div class="col-md-6 d-grid">
                        <a href="{{ route('financeiro.abertura_caixa') }}" class="btn btn-outline-secondary">Abrir Caixa</a>
                    </div>
                    <div class="col-md-6 d-grid">
                        <a href="{{ route('financeiro.pagamentos_caixa') }}" class="btn btn-outline-secondary">Pagamentos no Caixa</a>
                    </div>
                @endcan
                @can('ver-orcamentos')
                    <div class="col-md-6 d-grid ">
                        <a href="{{ route('financeiro.saidas_recorrentes.index') }}" class="btn btn-outline-secondary">Saídas Recorrentes</a>
                    </div>
                    <div class="col-md-6 d-grid">
                        <a href="{{ route('financeiro.recebimentos_recorrentes.index') }}" class="btn btn-outline-secondary">Recebimentos Recorrentes</a>
                    </div>
                @endcan
                @can('criar-orcamentos')
                    <div class="col-md-6 d-grid">
                        <a href="{{ route('financeiro.saida_avulsa') }}" class="btn btn-outline-secondary">Registrar Saída Avulsa</a>
                    </div>
                    <div class="col-md-6 d-grid">
                        <a href="{{ route('financeiro.entrada_avulsa') }}" class="btn btn-outline-secondary">Registrar Entrada Avulsa</a>
                    </div>
                @endcan
            </div>
        </div>
    </div>
</section>
@endsection