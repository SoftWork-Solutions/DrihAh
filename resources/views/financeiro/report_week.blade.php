@extends('layouts.financeiro')

@section('title', 'Relatório da Semana')

@section('content')
<section class="bgcolor-white">
    <h1 class="fontzero">Relatório da Semana</h1>
    <p class="text-left font-text-light font-weight-heavy text-margin"><br><a href="{{ route('financeiro.reports') }}" class="link-bgcolor-red-dark-b color-white close">Voltar</a></p>
    <div class="espaco-min"></div>
    <p class="text-center font-text-hard-two font-weight-heavy">Relatório da Semana - Fluxo de Caixa</p>

    <table>
        <thead>
            <tr>
                <th class="border-1px-table">Dia</th>
                <th class="border-1px-table">Total</th>
                <th class="border-1px-table">Desconto</th>
                <th class="border-1px-table">Créditos</th>
                <th class="border-1px-table">Débitos</th>
                <th class="border-1px-table">Faturamento</th>
            </tr>
        </thead>
        <tbody>
            @foreach($week as $day)
            <tr style="background-color: #333; color: #fff; text-align:center">
                <td class="border-1px-table">{{ $day['label'] }}</td>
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
