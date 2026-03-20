@extends('layouts.main')

@section('title', 'Relatório por Período')

@section('content')
<section class="py-4">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 mb-0">
                        <i class="fas fa-calendar-check text-danger me-2"></i>
                        Relatório Personalizado
                    </h1>
                    <a href="{{ route('financeiro.relatorios') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-1"></i>
                        Voltar aos Relatórios
                    </a>
                </div>

                <div class="card mb-4">
                    <div class="card-header bg-danger bg-opacity-10">
                        <h5 class="mb-0 text-danger">
                            <i class="fas fa-search me-2"></i>
                            Selecionar Período
                        </h5>
                    </div>
                    <div class="card-body">
                        <form method="post" action="{{ route('financeiro.relatorio_periodo') }}" class="row g-3">
                            @csrf
                            <div class="col-md-5">
                                <label for="start_date" class="form-label fw-bold">
                                    <i class="fas fa-calendar-plus me-1"></i>
                                    Data Inicial
                                </label>
                                <input type="date"
                                       name="start_date"
                                       id="start_date"
                                       class="form-control form-control-lg"
                                       value="{{ old('start_date') }}"
                                       required>
                            </div>

                            <div class="col-md-5">
                                <label for="end_date" class="form-label fw-bold">
                                    <i class="fas fa-calendar-minus me-1"></i>
                                    Data Final
                                </label>
                                <input type="date"
                                       name="end_date"
                                       id="end_date"
                                       class="form-control form-control-lg"
                                       value="{{ old('end_date') }}"
                                       required>
                            </div>

                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-danger btn-lg w-100">
                                    <i class="fas fa-search me-1"></i>
                                    Gerar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                @if($period->isNotEmpty())
                    @php
                        $dataInicial = \Carbon\Carbon::parse($period->first()['date']);
                        $dataFinal = \Carbon\Carbon::parse($period->last()['date']);
                    @endphp

                    <div class="alert alert-danger mb-4">
                        <i class="fas fa-calendar-alt me-2"></i>
                        <strong>Período Selecionado:</strong>
                        {{ $dataInicial->format('d/m/Y') }} à {{ $dataFinal->format('d/m/Y') }}
                        <span class="badge bg-danger ms-2">{{ $period->count() }} dias</span>
                    </div>

                    @php
                        $totalPeriodo = collect($period)->sum('total');
                        $descontoPeriodo = collect($period)->sum('discount');
                        $trocoPeriodo = collect($period)->sum('troco');
                        $creditosPeriodo = collect($period)->sum('credits');
                        $debitosPeriodo = collect($period)->sum('debits');
                        $faturamentoPeriodo = collect($period)->sum('revenue');
                    @endphp

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="card border-primary">
                                <div class="card-body text-center">
                                    <div class="text-primary mb-2">
                                        <i class="fas fa-cash-register fa-2x"></i>
                                    </div>
                                    <h6 class="card-title">Total do Período</h6>
                                    <h4 class="text-primary mb-0">R$ {{ number_format($totalPeriodo, 2, ',', '.') }}</h4>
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
                                    <h4 class="text-success mb-0">R$ {{ number_format($creditosPeriodo, 2, ',', '.') }}</h4>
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
                                    <h4 class="text-danger mb-0">R$ {{ number_format($debitosPeriodo, 2, ',', '.') }}</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card border-danger bg-danger bg-opacity-10">
                                <div class="card-body text-center">
                                    <h5 class="card-title text-danger mb-3">
                                        <i class="fas fa-chart-line me-2"></i>
                                        Faturamento Líquido do Período
                                    </h5>
                                    <h2 class="text-danger mb-0">
                                        R$ {{ number_format($faturamentoPeriodo, 2, ',', '.') }}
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
                                Detalhamento Diário do Período
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th class="text-center">Data</th>
                                            <th class="text-center">Caixa</th>
                                            <th class="text-center">Descontos</th>
                                            <th class="text-center">Créditos</th>
                                            <th class="text-center">Débitos</th>
                                            <th class="text-center">Faturamento</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($period as $day)
                                        <tr>
                                            <td class="text-center fw-bold">
                                                {{ \Carbon\Carbon::parse($day['date'])->format('d/m/Y') }}
                                                <br>
                                                <small class="text-muted">
                                                    {{ \App\Helpers\DateHelper::traduzirDiaSemana($day['date']) }}
                                                </small>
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

                                        <tr class="table-danger">
                                            <td class="text-center fw-bold">
                                                <i class="fas fa-calculator me-1"></i>
                                                TOTAL DO PERÍODO
                                            </td>
                                            <td class="text-center fw-bold text-primary">
                                                R$ {{ number_format($totalPeriodo, 2, ',', '.') }}
                                            </td>
                                            <td class="text-center fw-bold text-warning">
                                                R$ {{ number_format($descontoPeriodo, 2, ',', '.') }}
                                            </td>
                                            <td class="text-center fw-bold text-success">
                                                R$ {{ number_format($creditosPeriodo, 2, ',', '.') }}
                                            </td>
                                            <td class="text-center fw-bold text-danger">
                                                R$ {{ number_format($debitosPeriodo, 2, ',', '.') }}
                                            </td>
                                            <td class="text-center fw-bold text-danger fs-5">
                                                R$ {{ number_format($faturamentoPeriodo, 2, ',', '.') }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('financeiro.relatorio_periodo') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-search me-1"></i>
                            Novo Período
                        </a>
                        <div>
                            <button onclick="window.print()" class="btn btn-outline-danger me-2">
                                <i class="fas fa-print me-1"></i>
                                Imprimir
                            </button>
                            <a href="{{ route('financeiro.index') }}" class="btn btn-danger">
                                <i class="fas fa-home me-1"></i>
                                Ir ao Financeiro
                            </a>
                        </div>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">Nenhum período selecionado</h4>
                        <p class="text-muted">Selecione as datas inicial e final para gerar o relatório personalizado.</p>
                    </div>
                @endif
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');

    const today = new Date().toISOString().split('T')[0];
    startDateInput.max = today;
    endDateInput.max = today;

    startDateInput.addEventListener('change', function() {
        endDateInput.min = this.value;
        if (endDateInput.value && endDateInput.value < this.value) {
            endDateInput.value = this.value;
        }
    });
});
</script>
@endsection



