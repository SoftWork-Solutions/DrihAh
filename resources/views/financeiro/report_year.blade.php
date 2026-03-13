@extends('layouts.financeiro')

@section('title', 'Relatório do Ano')

@section('content')
<section class="bgcolor-white">
    <h1 class="fontzero">Relatório do Ano</h1>
    <p class="text-left font-text-light font-weight-heavy text-margin"><br><a href="{{ route('financeiro.reports') }}" class="link-bgcolor-red-dark-b color-white close">Voltar</a></p>
    <div class="espaco-min"></div>
    <p class="text-center font-text-hard-two font-weight-heavy">Relatório do Ano - Fluxo de Caixa</p>

    <table>
        <thead>
            <tr>
                <th class="border-1px-table">Mês</th>
                <th class="border-1px-table">Caixa</th>
                <th class="border-1px-table">Faturamento</th>
                <th class="border-1px-table">Créditos</th>
                <th class="border-1px-table">Débitos</th>
                <th class="border-1px-table">Faturamento</th>
            </tr>
        </thead>
        <tbody>
            @foreach($months as $month)
            <tr style="background-color: #333; color: #fff; text-align:center">
                <td class="border-1px-table">{{ $month['label'] }}</td>
                <td class="border-1px-table">Total: R$ {{ $month['total'] ?? '0,00' }}<br> Troco: R$ {{ $month['change'] ?? '0,00' }}</td>
                <td class="border-1px-table">Total de Desconto: <br> R$ {{ $month['discount'] ?? '0,00' }}</td>
                <td class="border-1px-table">R$ {{ $month['credits'] ?? '0,00' }}</td>
                <td class="border-1px-table">R$ {{ $month['debits'] ?? '0,00' }}</td>
                <td class="border-1px-table">R$ {{ $month['revenue'] ?? '0,00' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="espaco-min"></div>
</section>
@endsection
