@extends('layouts.main')

@section('title', 'Financeiro')

@section('content')
<section class="py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h1 class="mb-4"> @include('layouts.cabecalho', ['titulo' => 'Painel Financeiro', 'rota' => 'home'])</h1>
        <a href="{{ route('financeiro.relatorios') }}" class="btn btn-outline-primary">
            <i class="fas fa-chart-line me-1 fs-3"></i> Relatórios
        </a>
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
                <div class="col-md-6 d-grid">
                    <a href="{{ route('financeiro.abertura_caixa') }}" class="btn btn-outline-secondary fs-3">Abrir Caixa</a>
                </div>
                <div class="col-md-6 d-grid">
                    <a href="{{ route('financeiro.pagamentos_caixa') }}" class="btn btn-outline-secondary fs-3">Pagamentos no Caixa</a>
                </div>
                <div class="col-md-6 d-grid ">
                    <a href="{{ route('financeiro.saidas_recorrentes') }}" class="btn btn-outline-secondary fs-3">Saídas Recorrentes</a>
                </div>
                <div class="col-md-6 d-grid">
                    <a href="{{ route('financeiro.recebimentos_recorrentes') }}" class="btn btn-outline-secondary fs-3">Recebimentos Recorrentes</a>
                </div>
                <div class="col-md-6 d-grid">
                    <a href="{{ route('financeiro.saida_avulsa') }}" class="btn btn-outline-secondary fs-3">Registrar Saída Avulsa</a>
                </div>
                <div class="col-md-6 d-grid">
                    <a href="{{ route('financeiro.entrada_avulsa') }}" class="btn btn-outline-secondary fs-3">Registrar Entrada Avulsa</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection