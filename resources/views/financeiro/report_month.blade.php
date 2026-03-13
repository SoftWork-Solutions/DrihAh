@extends('layouts.financeiro')

@section('title', 'Relatório do Mês')

@section('content')
<section class="bgcolor-white">
    <h1 class="fontzero">Relatório do Mês</h1>
    <p class="text-left font-text-light font-weight-heavy text-margin"><br><a href="{{ route('financeiro.reports') }}" class="link-bgcolor-red-dark-b color-white close">Voltar</a></p>
    <div class="espaco-min"></div>
    <p class="text-center font-text-hard-two font-weight-heavy">Relatório do Mês - Fluxo de Caixa</p>

    <table>
        <thead>
            <tr>
                <th class="border-1px-table">Meses</th>
                <th class="border-1px-table">Caixa</th>
                <th class="border-1px-table">Faturamento</th>
                <th class="border-1px-table">Créditos</th>
                <th class="border-1px-table">Débitos</th>
                <th class="border-1px-table">Faturamento</th>
            </tr>
        </thead>
        <tbody>
            @foreach($weeks as $week)
            <tr style="background-color: #333; color: #fff; text-align:center">
                <td class="border-1px-table">{{ $week['label'] }}</td>
                <td class="border-1px-table">Total: R$ {{ $week['total'] ?? '0,00' }}<br> Troco: R$ {{ $week['change'] ?? '0,00' }}</td>
                <td class="border-1px-table">Total de Desconto: <br> R$ {{ $week['discount'] ?? '0,00' }}</td>
                <td class="border-1px-table">R$ {{ $week['credits'] ?? '0,00' }}</td>
                <td class="border-1px-table">R$ {{ $week['debits'] ?? '0,00' }}</td>
                <td class="border-1px-table">R$ {{ $week['revenue'] ?? '0,00' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="espaco-min"></div>
</section>
@endsection
