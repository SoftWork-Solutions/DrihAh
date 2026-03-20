@extends('layouts.main')

@section('title', 'Relatório do Dia')

@section('content')
<section class="py-4">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                     <h1 class="mb-0"> @include('layouts.cabecalho', ['titulo' => 'Relatório do Dia',
                        'rota' => 'financeiro.relatorios'])
                        <i class="fas fa-calendar-day text-primary m-2"></i>
                    </h1>
                    
                    <a href="{{ route('financeiro.relatorios') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Voltar aos Relatórios
                    </a>
                </div>

                <div class="alert alert-info mb-4">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Período:</strong> {{ now()->format('d/m/Y') }}
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="card border-primary">
                            <div class="card-body text-center">
                                <div class="text-primary mb-2">
                                    <i class="fas fa-cash-register fa-2x"></i>
                                </div>
                                <h6 class="card-title">Total do Caixa</h6>
                                <h4 class="text-primary mb-0">R$ {{ number_format($total ?? 0, 2, ',', '.') }}</h4>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card border-warning">
                            <div class="card-body text-center">
                                <div class="text-warning mb-2">
                                    <i class="fas fa-percentage fa-2x"></i>
                                </div>
                                <h6 class="card-title">Descontos</h6>
                                <h4 class="text-warning mb-0">R$ {{ number_format($discount ?? 0, 2, ',', '.') }}</h4>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card border-success">
                            <div class="card-body text-center">
                                <div class="text-success mb-2">
                                    <i class="fas fa-plus-circle fa-2x"></i>
                                </div>
                                <h6 class="card-title">Créditos</h6>
                                <h4 class="text-success mb-0">R$ {{ number_format($credits ?? 0, 2, ',', '.') }}</h4>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="card border-danger">
                            <div class="card-body text-center">
                                <div class="text-danger mb-2">
                                    <i class="fas fa-minus-circle fa-2x"></i>
                                </div>
                                <h6 class="card-title">Débitos</h6>
                                <h4 class="text-danger mb-0">R$ {{ number_format($debits ?? 0, 2, ',', '.') }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-primary bg-primary bg-opacity-10">
                            <div class="card-body text-center">
                                <h5 class="card-title text-primary mb-3">
                                    <i class="fas fa-chart-line me-2"></i>
                                    Faturamento Líquido do Dia
                                </h5>
                                <h2 class="text-primary mb-0">
                                    R$ {{ number_format($revenue ?? 0, 2, ',', '.') }}
                                </h2>
                                <small class="text-muted">
                                    (Créditos - Débitos)
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">
                            <i class="fas fa-table me-2"></i>
                            Detalhamento Completo
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-center">Categoria</th>
                                        <th class="text-center">Valor</th>
                                        <th class="text-center">Descrição</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="text-center">
                                            <i class="fas fa-cash-register text-primary me-2"></i>
                                            <strong>Total do Caixa</strong>
                                        </td>
                                        <td class="text-center text-primary fw-bold">
                                            R$ {{ number_format($total ?? 0, 2, ',', '.') }}
                                        </td>
                                        <td class="text-muted">
                                            Vendas realizadas diretamente no caixa
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">
                                            <i class="fas fa-percentage text-warning me-2"></i>
                                            <strong>Descontos Aplicados</strong>
                                        </td>
                                        <td class="text-center text-warning fw-bold">
                                            R$ {{ number_format($discount ?? 0, 2, ',', '.') }}
                                        </td>
                                        <td class="text-muted">
                                            Total de descontos concedidos
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">
                                            <i class="fas fa-coins text-info me-2"></i>
                                            <strong>Troco Fornecido</strong>
                                        </td>
                                        <td class="text-center text-info fw-bold">
                                            R$ {{ number_format($troco ?? 0, 2, ',', '.') }}
                                        </td>
                                        <td class="text-muted">
                                            Dinheiro devolvido aos clientes
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">
                                            <i class="fas fa-plus-circle text-success me-2"></i>
                                            <strong>Recebimentos Extras</strong>
                                        </td>
                                        <td class="text-center text-success fw-bold">
                                            R$ {{ number_format($credits ?? 0, 2, ',', '.') }}
                                        </td>
                                        <td class="text-muted">
                                            Recebimentos únicos e pagamentos recebidos
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="text-center">
                                            <i class="fas fa-minus-circle text-danger me-2"></i>
                                            <strong>Pagamentos Extras</strong>
                                        </td>
                                        <td class="text-center text-danger fw-bold">
                                            R$ {{ number_format($debits ?? 0, 2, ',', '.') }}
                                        </td>
                                        <td class="text-muted">
                                            Pagamentos únicos e contas pagas
                                        </td>
                                    </tr>
                                    <tr class="table-primary">
                                        <td class="text-center">
                                            <i class="fas fa-chart-line text-primary me-2"></i>
                                            <strong>FATURAMENTO LóQUIDO</strong>
                                        </td>
                                        <td class="text-center text-primary fw-bold">
                                            R$ {{ number_format($revenue ?? 0, 2, ',', '.') }}
                                        </td>
                                        <td class="text-muted">
                                            <strong>Resultado final do dia</strong>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('financeiro.relatorios') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Voltar aos Relatórios
                    </a>
                    <div>
                        <button onclick="window.print()" class="btn btn-outline-primary me-2">
                            <i class="fas fa-print me-1"></i>
                            Imprimir
                        </button>
                        <a href="{{ route('financeiro.index') }}" class="btn btn-primary">
                            <i class="fas fa-home me-1"></i>
                            Ir ao Financeiro
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
@media print {
    .btn, .alert, .card-header {
        display: none !important;
    }
    .container {
        max-width: 100% !important;
    }
}
</style>
@endsection



