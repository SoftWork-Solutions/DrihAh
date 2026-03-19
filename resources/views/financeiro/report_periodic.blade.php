@extends('layouts.main')

@section('title', 'Relatório por Período')

@section('content')
<section class=" ">
    <h1 class=" ">Relatório por Período</h1>
    <p class=" "><br><a href="{{ route('financeiro.reports') }}" class=" ">Voltar</a></p>
    <div class=" "></div>
    <p class=" ">Relatório por Período - Fluxo de Caixa</p>
    
    <div class=" "></div>
    
    <form method="post" action="{{ route('financeiro.report_periodic') }}">
        @csrf
        <div class=" ">
            <div class=" "></div>
            <h1 class=" ">Escolha o período que deseja obter o relatório:</h1>

            <div class=" ">
                <label class=" ">Data Inicial</label><br>
                <input type="date" name="start_date" class="border-1px font-text-light">
            </div>

            <div class=" ">
                <label class=" ">Data Final</label><br>
                <input type="date" name="end_date" class="border-1px font-text-light">
            </div>

            <div class=" ">
                <button class=" " type="submit">Gerar Relatório</button>
            </div>
            <div class="clear"></div>
        </div>
    </form>
    
    <div class=" "></div>
    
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
