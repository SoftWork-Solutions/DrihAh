@extends('layouts.main')

@section('title', 'Relatório do Mês')

@section('content')
<section class=" ">
    <h1 class=" ">Relatório do Mês</h1>
    <p class=" "><br><a href="{{ route('financeiro.reports') }}" class=" ">Voltar</a></p>
    <div class=" "></div>
    <p class=" ">Relatório do Mês - Fluxo de Caixa</p>

    <table>
        <thead>
            <tr>
                <th class=" ">Meses</th>
                <th class=" ">Caixa</th>
                <th class=" ">Faturamento</th>
                <th class=" ">Créditos</th>
                <th class=" ">Débitos</th>
                <th class=" ">Faturamento</th>
            </tr>
        </thead>
        <tbody>
            @foreach($weeks as $week)
            <tr style="background-color: #333; color: #fff; text-align:center">
                <td class="border-1px-table">{{ $week['label'] }}</td>
                <td class="border-1px-table">Total: R$ {{ $week['total'] ?? '0,00' }}<br> Troco: R$ {{ $week['troco'] ?? '0,00' }}</td>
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
