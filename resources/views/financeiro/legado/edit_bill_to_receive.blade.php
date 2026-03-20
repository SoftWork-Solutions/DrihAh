@extends('layouts.main')

@section('title', 'Editar Recebimento Recorrente')

@section('content')
<section class=" ">
    <h1 class=" ">Editar Recebimento Recorrente</h1>
    <p class=" "><a href="{{ route('financeiro.gerenciar_recebimentos_recorrentes') }}" class=" ">Voltar</a></p>
    <div class=" "></div>

    <form method="post" action="{{ route('financeiro.recebimentos_recorrentes.update', $bill->id) }}">
        @csrf
        <label class=" ">DescriÃ§Ã£o da Conta</label>
        <input type="text" name="description" value="{{ $bill->descricao }}" required class=" ">

        <label class=" ">Valor da Conta</label>
        <input type="text" name="value" value="{{ $bill->valor }}" required class=" ">

        <label class=" ">Data de Vencimento</label><br>
        <input type="date" name="date" value="{{ optional($bill->data_recebimento)->format('Y-m-d') }}" required class=" ">

        <label class=" ">Tipo de Recebimento</label>
        <select name="payment_method" class=" ">
            <option value="dinheiro" @selected(($bill->tipo_pagamento ?? '') === 'dinheiro')>Dinheiro</option>
            <option value="credito" @selected(($bill->tipo_pagamento ?? '') === 'credito')>CrÃ©dito</option>
            <option value="debito" @selected(($bill->tipo_pagamento ?? '') === 'debito')>DÃ©bito</option>
            <option value="pix" @selected(($bill->tipo_pagamento ?? '') === 'pix')>PIX</option>
            <option value="transferencia" @selected(($bill->tipo_pagamento ?? '') === 'transferencia')>TransferÃªncia</option>
            <option value="outro" @selected(($bill->tipo_pagamento ?? '') === 'outro')>Outro</option>
        </select>

        <label class=" ">ObservaÃ§Ãµes</label>
        <textarea name="notes" rows="3" class=" ">{{ $bill->observacoes }}</textarea>

        <button class=" " name="btn_send">Atualizar Conta</button>
    </form>

    <div class=" "></div>
</section>
@endsection

