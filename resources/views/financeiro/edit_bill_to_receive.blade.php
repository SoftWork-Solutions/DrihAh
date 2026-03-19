@extends('layouts.main')

@section('title', 'Editar Conta a Receber')

@section('content')
<section class=" ">
    <h1 class=" ">Editar Conta a Receber</h1>
    <p class=" "><a href="{{ route('financeiro.receive_gerent') }}" class=" ">Voltar</a></p>
    <div class=" "></div>

    <form method="post" action="{{ route('financeiro.bills_to_receive.update', $bill->id) }}">
        @csrf
        <label class=" ">Cliente</label>
        <select name="client_id" required class=" ">
            <option value="">Selecione um cliente</option>
            @foreach($clientes as $cliente)
                <option value="{{ $cliente->id }}" @selected($bill->cliente_id === $cliente->id)>
                    {{ $cliente->nome }}
                </option>
            @endforeach
        </select>

        <label class=" ">Descrição da Conta</label>
        <input type="text" name="description" value="{{ $bill->descricao }}" required class=" ">

        <label class=" ">Valor da Conta</label>
        <input type="text" name="value" value="{{ $bill->valor }}" required class=" ">

        <label class=" ">Data de Vencimento</label><br>
        <input type="date" name="date" value="{{ $bill->data_vencimento->format('Y-m-d') }}" required class=" ">

        <button class=" " name="btn_send">Atualizar Conta</button>
    </form>

    <div class=" "></div>
</section>
@endsection
