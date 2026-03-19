@extends('layouts.main')

@section('title', 'Relatórios')

@section('content')
<section class=" ">
    <h1 class=" ">Conteúdo do Site</h1>
    <div class=" "></div>

    <p class=" ">Relatórios do Sistema</p>

    <div class=" ">
        <div class=" "></div>
        <p class=" "><a href="{{ route('financeiro.report_day') }}" class=" ">Relatório <br>do Dia</a></p>
        <div class=" "></div>
    </div>

    <div class=" ">
        <div class=" "></div>
        <p class=" "><a href="{{ route('financeiro.report_week') }}" class=" ">Relatório <br>da Semana</a></p>
        <div class=" "></div>
    </div>

    <div class=" ">
        <div class=" "></div>
        <p class=" "><a href="{{ route('financeiro.report_month') }}" class=" ">Relatório <br>do Mês</a></p>
        <div class=" "></div>
    </div>

    <div class=" ">
        <div class=" "></div>
        <p class=" "><a href="{{ route('financeiro.report_year') }}" class=" ">Relatório <br>do Ano</a></p>
        <div class=" "></div>
    </div>

    <div class=" ">
        <div class=" "></div>
        <p class=" "><a href="{{ route('financeiro.report_periodic') }}" class=" ">Relatório <br>Por Período</a></p>
        <div class=" "></div>
    </div>

    <div class=" "></div>
</section>
@endsection
