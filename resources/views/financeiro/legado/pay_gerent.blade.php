@extends('layouts.main')

@section('title', 'Gerenciar Saídas Recorrentes')

@section('content')
<section class=" ">
    <h1 class=" ">Gerenciar Saídas Recorrentes</h1>
    <p class=" "><br><a href="{{ route('financeiro.saidas_recorrentes') }}" class=" ">Voltar</a></p>
    <div class=" "></div>
    <p class=" ">Gerenciar Saídas Recorrentes</p>

    <table>
        <thead>
            <tr>
                <th class="border-1px-table">Contas</th>
                <th class="border-1px-table">Valor</th>
                <th class="border-1px-table">Data de Vencimento</th>
                <th class="border-1px-table">Tipo</th>
                <th class="border-1px-table">Editar</th>
                <th class="border-1px-table">Excluir</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bills as $bill)
                <tr>
                    <td class="border-1px-table">{{ $bill->descricao }}</td>
                    <td class="border-1px-table">R$ {{ number_format($bill->valor, 2, ',', '.') }}</td>
                    <td class="border-1px-table">{{ optional($bill->data_prevista_pagamento)->format('d/m/Y') }}</td>
                    <td class="border-1px-table">{{ $bill->tipo_pagamento ?? 'dinheiro' }}</td>
                    <td class="border-1px-table"><p class=" "><a href="{{ route('financeiro.saidas_recorrentes.edit', $bill->id) }}" class=" ">Editar</a></p></td>
                    <td class="border-1px-table"><p class=" "><a href="#" class=" ">Deletar</a></p></td>
                </tr>
            @empty
                <tr style="background-color: #999; color: #111; text-align:center">
                    <td class="border-1px-table" colspan="6">Nenhuma conta cadastrada.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class=" "></div>
</section>
@endsection

