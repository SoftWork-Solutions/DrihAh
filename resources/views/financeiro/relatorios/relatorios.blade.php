@extends('layouts.main')

@section('title', 'Relatórios Financeiros')

@section('content')
<section class="py-4">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="mb-2"> @include('layouts.cabecalho', ['titulo' => 'Pagamento em Caixa', 'rota' => 'financeiro.index'])
                        <!-- <i class="fas fa-chart-line text-primary ms-2"></i> -->
                    </h1>

                    <a href="{{ route('financeiro.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Voltar ao Financeiro
                    </a>
                </div>

                <div class="row g-4">
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-primary">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <i class="fas fa-calendar-day fa-3x text-primary"></i>
                                </div>
                                <h5 class="card-title">Relatório do Dia</h5>
                                <p class="card-text text-muted">Análise completa do fluxo de caixa do dia atual</p>
                                <a href="{{ route('financeiro.relatorio_dia') }}" class="btn btn-primary w-100">
                                    <i class="fas fa-eye me-1"></i>
                                    Visualizar
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-success">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <i class="fas fa-calendar-week fa-3x text-success"></i>
                                </div>
                                <h5 class="card-title">Relatório da Semana</h5>
                                <p class="card-text text-muted">Análise semanal com detalhamento por dia</p>
                                <a href="{{ route('financeiro.relatorio_semana') }}" class="btn btn-success w-100">
                                    <i class="fas fa-eye me-1"></i>
                                    Visualizar
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-info">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <i class="fas fa-calendar-alt fa-3x text-info"></i>
                                </div>
                                <h5 class="card-title">Relatório do Mês</h5>
                                <p class="card-text text-muted">Análise mensal com detalhamento por semana</p>
                                <a href="{{ route('financeiro.relatorio_mes') }}" class="btn btn-info w-100">
                                    <i class="fas fa-eye me-1"></i>
                                    Visualizar
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-warning">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <i class="fas fa-calendar fa-3x text-warning"></i>
                                </div>
                                <h5 class="card-title">Relatório do Ano</h5>
                                <p class="card-text text-muted">Análise anual com detalhamento por mês</p>
                                <a href="{{ route('financeiro.relatorio_ano') }}" class="btn btn-warning w-100">
                                    <i class="fas fa-eye me-1"></i>
                                    Visualizar
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 border-danger">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <i class="fas fa-calendar-check fa-3x text-danger"></i>
                                </div>
                                <h5 class="card-title">Relatório Personalizado</h5>
                                <p class="card-text text-muted">Análise por período personalizado</p>
                                <a href="{{ route('financeiro.relatorio_periodo') }}" class="btn btn-danger w-100">
                                    <i class="fas fa-eye me-1"></i>
                                    Visualizar
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-5">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header bg-light">
                                <h5 class="mb-0">
                                    <i class="fas fa-info-circle text-primary me-2"></i>
                                    Sobre os Relatórios
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h6 class="text-primary">
                                            <i class="fas fa-cash-register me-2"></i>
                                            Dados do Caixa
                                        </h6>
                                        <ul class="list-unstyled">
                                            <li><i class="fas fa-check text-success me-2"></i>Total de vendas no caixa</li>
                                            <li><i class="fas fa-check text-success me-2"></i>Descontos aplicados</li>
                                            <li><i class="fas fa-check text-success me-2"></i>Troco fornecido</li>
                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <h6 class="text-success">
                                            <i class="fas fa-plus-circle me-2"></i>
                                            Movimentações Extras
                                        </h6>
                                        <ul class="list-unstyled">
                                            <li><i class="fas fa-check text-success me-2"></i>Pagamentos únicos realizados</li>
                                            <li><i class="fas fa-check text-success me-2"></i>Recebimentos únicos</li>
                                            <li><i class="fas fa-check text-success me-2"></i>Faturamento líquido</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection