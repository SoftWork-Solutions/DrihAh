@extends('layouts.financeiro')

@section('title', 'Relatórios')

@section('content')
<section class="bgcolor-white section_main">
    <h1 class="fontzero">Conteúdo do Site</h1>
    <div class="espaco"></div>

    <p class="text-center font-text-hard-two font-weight-heavy">Relatórios do Sistema</p>

    <div class="divisor3 bgcolor-blue-dark">
        <div class="espaco"></div>
        <p class="text-center font-text-light-extra font-weight-heavy"><a href="{{ route('financeiro.report_day') }}" class="color-white">Relatório <br>do Dia</a></p>
        <div class="espaco"></div>
    </div>

    <div class="divisor3 bgcolor-red-dark">
        <div class="espaco"></div>
        <p class="text-center font-text-light-extra font-weight-heavy"><a href="{{ route('financeiro.report_week') }}" class="color-white">Relatório <br>da Semana</a></p>
        <div class="espaco"></div>
    </div>

    <div class="divisor3 bgcolor-green-dark">
        <div class="espaco"></div>
        <p class="text-center font-text-light-extra font-weight-heavy"><a href="{{ route('financeiro.report_month') }}" class="color-white">Relatório <br>do Mês</a></p>
        <div class="espaco"></div>
    </div>

    <div class="divisor3 bgcolor-yellow-dark">
        <div class="espaco"></div>
        <p class="text-center font-text-light-extra font-weight-heavy"><a href="{{ route('financeiro.report_year') }}" class="color-white">Relatório <br>do Ano</a></p>
        <div class="espaco"></div>
    </div>

    <div class="divisor3 bgcolor-white-dark">
        <div class="espaco"></div>
        <p class="text-center font-text-light-extra font-weight-heavy"><a href="{{ route('financeiro.report_periodic') }}" class="color-dark">Relatório <br>Por Período</a></p>
        <div class="espaco"></div>
    </div>

    <div class="espaco-min"></div>
</section>
@endsection
