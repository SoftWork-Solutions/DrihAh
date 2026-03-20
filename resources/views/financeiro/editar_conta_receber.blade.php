@extends('layouts.main')

@section('title', 'Editar Conta a Receber')

@section('content')
<section class=" ">
    <h1 class=" ">Editar Conta a Receber</h1>
    <p class=" "><a href="{{ route('financeiro.gerenciar_recebimentos') }}" class=" ">Voltar</a></p>
    <div class=" "></div>

    <form method="post" action="{{ route('financeiro.contas_receber.update', $bill->id) }}">
        @csrf
        <label class=" ">Descrição da Conta</label>
        <input type="text" name="description" value="{{ $bill->descricao }}" required class=" ">

        <label class=" ">Valor da Conta</label>
        <input type="text" name="value" value="{{ $bill->valor }}" required class=" ">

        <label class=" ">Data de Vencimento</label><br>
        <input type="date" name="date" value="{{ optional($bill->data_recebimento)->format('Y-m-d') }}" required class=" ">

        <label class=" ">Tipo de Recebimento</label>
        <select name="payment_method" class=" ">
            <option value="dinheiro" @selected(($bill->tipo_pagamento ?? '') === 'dinheiro')>Dinheiro</option>
            <option value="credito" @selected(($bill->tipo_pagamento ?? '') === 'credito')>Crédito</option>
            <option value="debito" @selected(($bill->tipo_pagamento ?? '') === 'debito')>Débito</option>
            <option value="pix" @selected(($bill->tipo_pagamento ?? '') === 'pix')>PIX</option>
            <option value="transferencia" @selected(($bill->tipo_pagamento ?? '') === 'transferencia')>Transferência</option>
            <option value="outro" @selected(($bill->tipo_pagamento ?? '') === 'outro')>Outro</option>
        </select>

        <label class=" ">Observações</label>
        <textarea name="notes" rows="3" class=" ">{{ $bill->observacoes }}</textarea>

        <button class=" " name="btn_send">Atualizar Conta</button>
    </form>

    <div class=" "></div>
</section>
@endsection



