@extends('layouts.financeiro')

@section('title', 'Relatório do Dia')

@section('content')
<section class="bgcolor-white">
    <h1 class="fontzero">Relatório do Dia</h1>
    <p class="text-left font-text-light font-weight-heavy text-margin"><br><a href="{{ route('financeiro.reports') }}" class="link-bgcolor-red-dark-b color-white close">Voltar</a></p>
    <div class="espaco-min"></div>
    <p class="text-center font-text-hard-two font-weight-heavy">Relatório do Dia - Fluxo de Caixa {{ now()->format('d/m/Y') }}</p>

    <table>
        <thead>
            <tr>
                <th class="border-1px-table">Valor Total</th>
                <th class="border-1px-table">Desconto</th>
                <th class="border-1px-table">Dinheiro</th>
                <th class="border-1px-table">Troco</th>
            </tr>
        </thead>
        <tbody>
            <tr style="background-color: #333; color: #fff; text-align:center">
                <td class="border-1px-table">Total de Dia: <br>R$ {{ $total ?? '0,00' }}</td>
                <td class="border-1px-table">Total de Desconto: R$<br> {{ $discount ?? '0,00' }}</td>
                <td class="border-1px-table">Total de Dinheiro: R$ <br>{{ $cash ?? '0,00' }}</td>
                <td class="border-1px-table">Total de Troco: R$ <br>{{ $change ?? '0,00' }}</td>
            </tr>

            <tr style="background-color: #333; color: #fff; text-align:center">
                <td class="border-1px-table">Créditos: R$<br> {{ $credits ?? '0,00' }}</td>
                <td class="border-1px-table">Débitos: R$<br> {{ $debits ?? '0,00' }}</td>
                <td class="border-1px-table">Faturamento: R$ <br>{{ $revenue ?? '0,00' }}</td>
                <td class="border-1px-table"></td>
            </tr>
        </tbody>
    </table>

    <div class="espaco-min"></div>
</section>
@endsection
