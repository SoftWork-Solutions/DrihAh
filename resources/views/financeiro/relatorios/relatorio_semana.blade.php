@extends('layouts.main')

@section('title', 'Relatório da Semana')

@section('content')
<section class="py-4">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="mb-0"> @include('layouts.cabecalho', ['titulo' => 'Relatório da Semana', 'rota' => 'financeiro.relatorios'])
                        <i class="fas fa-calendar-week text-success m-2"></i>
                    </h1>
                    
                    <a href="{{ route('financeiro.relatorios') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Voltar aos Relatórios
                    </a>
                </div>

                <div class="alert alert-success mb-4">
                    <i class="fas fa-calendar-alt me-2"></i>
                    <strong>Período:</strong>
                    {{ now()->startOfWeek()->format('d/m/Y') }} à {{ now()->endOfWeek()->format('d/m/Y') }}
                </div>

                @php
                $totalSemana = collect($week)->sum('total');
                $descontoSemana = collect($week)->sum('discount');
                $trocoSemana = collect($week)->sum('troco');
                $creditosSemana = collect($week)->sum('credits');
                $debitosSemana = collect($week)->sum('debits');
                $faturamentoSemana = collect($week)->sum('revenue');
                @endphp

                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="card border-primary">
                            <div class="card-body text-center">
                                <div class="text-primary mb-2">
                                    <i class="fas fa-cash-register fa-2x"></i>
                                </div>
                                <h6 class="card-title">Total da Semana</h6>
                                <h4 class="text-primary mb-0">R$ {{ number_format($totalSemana, 2, ',', '.') }}</h4>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card border-success">
                            <div class="card-body text-center">
                                <div class="text-success mb-2">
                                    <i class="fas fa-plus-circle fa-2x"></i>
                                </div>
                                <h6 class="card-title">Créditos</h6>
                                <h4 class="text-success mb-0">R$ {{ number_format($creditosSemana, 2, ',', '.') }}</h4>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card border-danger">
                            <div class="card-body text-center">
                                <div class="text-danger mb-2">
                                    <i class="fas fa-minus-circle fa-2x"></i>
                                </div>
                                <h6 class="card-title">Débitos</h6>
                                <h4 class="text-danger mb-0">R$ {{ number_format($debitosSemana, 2, ',', '.') }}</h4>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card border-success bg-success bg-opacity-10">
                            <div class="card-body text-center">
                                <h5 class="card-title text-success mb-3">
                                    <i class="fas fa-chart-line me-2"></i>
                                    Faturamento Líquido da Semana
                                </h5>
                                <h2 class="text-success mb-0">
                                    R$ {{ number_format($faturamentoSemana, 2, ',', '.') }}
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
                            Detalhamento por Dia da Semana
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-hover align-middle mb-0">
                                <thead class="table-dark">
                                    <tr>
                                        <th class="text-center">Dia</th>
                                        <th class="text-center">Caixa</th>
                                        <th class="text-center">Descontos</th>
                                        <th class="text-center">Créditos</th>
                                        <th class="text-center">Débitos</th>
                                        <th class="text-center">Faturamento</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($week as $day)
                                    <tr>
                                        <td class="text-center fw-bold">
                                            {{ $day['label'] }}
                                        </td>
                                        <td class="text-center">
                                            <span class="text-primary fw-bold">
                                                R$ {{ number_format($day['total'] ?? 0, 2, ',', '.') }}
                                            </span>
                                            <br>
                                            <small class="text-muted">
                                                Troco: R$ {{ number_format($day['troco'] ?? 0, 2, ',', '.') }}
                                            </small>
                                        </td>
                                        <td class="text-center text-warning">
                                            R$ {{ number_format($day['discount'] ?? 0, 2, ',', '.') }}
                                        </td>
                                        <td class="text-center text-success fw-bold">
                                            R$ {{ number_format($day['credits'] ?? 0, 2, ',', '.') }}
                                        </td>
                                        <td class="text-center text-danger fw-bold">
                                            R$ {{ number_format($day['debits'] ?? 0, 2, ',', '.') }}
                                        </td>
                                        <td class="text-center">
                                            <span class="fw-bold {{ ($day['revenue'] ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">
                                                R$ {{ number_format($day['revenue'] ?? 0, 2, ',', '.') }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach

                                    <tr class="table-primary">
                                        <td class="text-center fw-bold">
                                            <i class="fas fa-calculator me-1"></i>
                                            TOTAL DA SEMANA
                                        </td>
                                        <td class="text-center fw-bold text-primary">
                                            R$ {{ number_format($totalSemana, 2, ',', '.') }}
                                        </td>
                                        <td class="text-center fw-bold text-warning">
                                            R$ {{ number_format($descontoSemana, 2, ',', '.') }}
                                        </td>
                                        <td class="text-center fw-bold text-success">
                                            R$ {{ number_format($creditosSemana, 2, ',', '.') }}
                                        </td>
                                        <td class="text-center fw-bold text-danger">
                                            R$ {{ number_format($debitosSemana, 2, ',', '.') }}
                                        </td>
                                        <td class="text-center fw-bold text-primary">
                                            R$ {{ number_format($faturamentoSemana, 2, ',', '.') }}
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
                        <button onclick="window.print()" class="btn btn-outline-success me-2">
                            <i class="fas fa-print me-1"></i>
                            Imprimir
                        </button>
                        <a href="{{ route('financeiro.index') }}" class="btn btn-success">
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

        .btn,
        .alert,
        .card-header {
            display: none !important;
        }

        .container {
            max-width: 100% !important;
        }
    }
</style>
@endsection