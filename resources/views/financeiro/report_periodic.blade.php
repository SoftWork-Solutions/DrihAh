@extends('layouts.financeiro')

@section('title', 'Relatório por Período')

@section('content')
<section class="bgcolor-white">
    <h1 class="fontzero">Relatório por Período</h1>
    <p class="text-left font-text-light font-weight-heavy text-margin"><br><a href="{{ route('financeiro.reports') }}" class="link-bgcolor-red-dark-b color-white close">Voltar</a></p>
    <div class="espaco-min"></div>
    <p class="text-center font-text-hard-two font-weight-heavy">Relatório por Período - Fluxo de Caixa</p>
    
    <div class="espaco-normal"></div>
    
    <form method="post" action="{{ route('financeiro.report_periodic') }}">
        @csrf
        <div class="colunm1 bgcolor-white-dark">
            <div class="espaco-normal"></div>
            <h1 class="text-center font-text-light-extra font-weight-heavy">Escolha o período que deseja obter o relatório:</h1>

            <div class="colunm3">
                <label class="font-weight-heavy font-text-light-extra">Data Inicial</label><br>
                <input type="date" name="start_date" class="border-1px font-text-light">
            </div>

            <div class="colunm3">
                <label class="font-weight-heavy font-text-light-extra">Data Final</label><br>
                <input type="date" name="end_date" class="border-1px font-text-light">
            </div>

            <div class="colunm3">
                <button class="link-bgcolor-green-dark-b color-white font-weight-heavy" type="submit">Gerar Relatório</button>
            </div>
            <div class="clear"></div>
        </div>
    </form>
    
    <div class="espaco-normal"></div>
    
    <table>
        <thead>
            <tr>
                <th class="border-1px-table">Data</th>
                <th class="border-1px-table">Caixa</th>
                <th class="border-1px-table">Desconto</th>
                <th class="border-1px-table">Créditos</th>
                <th class="border-1px-table">Débitos</th>
                <th class="border-1px-table">Faturamento</th>
            </tr>
        </thead>
        <tbody>
            @foreach($period as $day)
            <tr style="background-color: #333; color: #fff; text-align:center">
                <td class="border-1px-table">{{ $day['date'] }}</td>
                <td class="border-1px-table">Total: R$ {{ $day['total'] ?? '0,00' }}<br> Troco: R$ {{ $day['change'] ?? '0,00' }}</td>
                <td class="border-1px-table">Total de Desconto: <br> R$ {{ $day['discount'] ?? '0,00' }}</td>
                <td class="border-1px-table">R$ {{ $day['credits'] ?? '0,00' }}</td>
                <td class="border-1px-table">R$ {{ $day['debits'] ?? '0,00' }}</td>
                <td class="border-1px-table">R$ {{ $day['revenue'] ?? '0,00' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="espaco-min"></div>
</section>
@endsection
