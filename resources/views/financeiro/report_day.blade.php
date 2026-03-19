@extends('layouts.main')

@section('title', 'Relatório do Dia')

@section('content')
<section class=" ">
    <h1 class=" ">Relatório do Dia</h1>
    <p class=" "><br><a href="{{ route('financeiro.reports') }}" class=" ">Voltar</a></p>
    <div class=" "></div>
    <p class=" ">Relatório do Dia - Fluxo de Caixa {{ now()->format('d/m/Y') }}</p>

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
                <td class="border-1px-table">Total de Troco: R$ <br>{{ $troco ?? '0,00' }}</td>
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

    <div class=" "></div>
</section>
@endsection
