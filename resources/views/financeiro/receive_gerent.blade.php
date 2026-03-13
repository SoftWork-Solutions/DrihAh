@extends('layouts.main')

@section('title', 'Gerenciar Contas a Receber')

@section('content')
<section class="bgcolor-white">
    <h1 class="fontzero">Gerenciar Contas a Receber</h1>
    <p class="text-left font-text-light font-weight-heavy text-margin"><br><a href="{{ route('financeiro.bills_to_receive') }}" class="link-bgcolor-red-dark-b color-white close">Voltar</a></p>
    <div class="espaco-min"></div>
    <p class="text-center font-text-hard-two font-weight-heavy">Gerenciar Contas a Receber</p>

    <table>
        <thead>
            <tr>
                <th class="border-1px-table">Contas</th>
                <th class="border-1px-table">Valor</th>
                <th class="border-1px-table">Data de Vencimento</th>
                <th class="border-1px-table">Status</th>
                <th class="border-1px-table">Editar</th>
                <th class="border-1px-table">Excluir</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bills as $bill)
                <tr>
                    <td class="border-1px-table">{{ $bill->descricao }}</td>
                    <td class="border-1px-table">R$ {{ number_format($bill->valor, 2, ',', '.') }}</td>
                    <td class="border-1px-table">{{ optional($bill->data_vencimento)->format('d/m/Y') }}</td>
                    <td class="border-1px-table">{{ $bill->status ? 'Recebido' : 'Pendente' }}</td>
                    <td class="border-1px-table"><p class="text-center font-text-light font-weight-heavy"><a href="#" class="link-bgcolor-green-dark color-white">Editar</a></p></td>
                    <td class="border-1px-table"><p class="text-center font-text-light font-weight-heavy"><a href="#" class="link-bgcolor-red-dark color-white">Deletar</a></p></td>
                </tr>
            @empty
                <tr style="background-color: #999; color: #111; text-align:center">
                    <td class="border-1px-table" colspan="6">Nenhuma conta cadastrada.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="espaco-min"></div>
</section>
@endsection
