@extends('layouts.main')

@section('title', 'Relatório da Semana')

@section('content')
<section class=" ">
    <h1 class=" ">Relatório da Semana</h1>
    <p class=" "><br><a href="{{ route('financeiro.reports') }}" class=" ">Voltar</a></p>
    <div class=" "></div>
    <p class=" ">Relatório da Semana - Fluxo de Caixa</p>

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
                <td class="border-1px-table">Total: R$ {{ $day['total'] ?? '0,00' }}<br> Troco: R$ {{ $day['troco'] ?? '0,00' }}</td>
                <td class="border-1px-table">Total de Desconto: <br> R$ {{ $day['discount'] ?? '0,00' }}</td>
                <td class="border-1px-table">R$ {{ $day['credits'] ?? '0,00' }}</td>
                <td class="border-1px-table">R$ {{ $day['debits'] ?? '0,00' }}</td>
                <td class="border-1px-table">R$ {{ $day['revenue'] ?? '0,00' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class=" "></div>
</section>
@endsection
