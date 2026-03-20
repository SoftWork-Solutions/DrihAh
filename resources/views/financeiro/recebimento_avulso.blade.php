@extends('layouts.main')

@section('title', 'Receber Pagamento único')

@section('content')
<section class=" ">
    <h1 class=" ">Receber Pagamento único</h1>
    <div class=" "></div>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('msg'))
        <div class="alert alert-success">
            {{ session('msg') }}
        </div>
    @endif

    <p class=" ">Registre um recebimento único e não recorrente</p>

    <form method="post" action="{{ route('financeiro.recebimento_avulso.store') }}">
        @csrf
        
        <label class=" ">Cliente (opcional)</label>
        <select name="client_id" class=" ">
            <option value="">Nenhum</option>
            @foreach($clientes as $cliente)
                <option value="{{ $cliente->id }}" @if(old('client_id') == $cliente->id) selected @endif>
                    {{ $cliente->nome }}
                </option>
            @endforeach
        </select>

        <label class=" ">Descrição do Recebimento</label>
        <input type="text" name="description" required class=" " placeholder="Ex: Recebimento de serviço" value="{{ old('description') }}">

        <label class=" ">Valor do Recebimento</label>
        <input type="number" name="value" required step="0.01" class=" " placeholder="0.00" value="{{ old('value') }}">

        <label class=" ">Data do Recebimento</label>
        <input type="date" name="date" required class=" " value="{{ old('date', now()->toDateString()) }}">

        <label class=" ">Tipo de Recebimento</label>
        <select name="payment_method" required class=" ">
            <option value="">Selecione o tipo</option>
            <option value="dinheiro" @if(old('payment_method') == 'dinheiro') selected @endif>Dinheiro</option>
            <option value="credito" @if(old('payment_method') == 'credito') selected @endif>Crédito</option>
            <option value="debito" @if(old('payment_method') == 'debito') selected @endif>Débito</option>
            <option value="pix" @if(old('payment_method') == 'pix') selected @endif>PIX</option>
            <option value="transferencia" @if(old('payment_method') == 'transferencia') selected @endif>Transferência</option>
            <option value="outro" @if(old('payment_method') == 'outro') selected @endif>Outro</option>
        </select>

        <label class=" ">Observações (opcional)</label>
        <textarea name="notes" rows="3" class=" " placeholder="Adicione observações sobre o recebimento">{{ old('notes') }}</textarea>

        <button class=" " type="submit" name="btn_send">Registrar Recebimento</button>
    </form>

    <div class=" "></div>
    <p class=" "><a href="{{ route('financeiro.index') }}" class=" ">Voltar para Finanças</a></p>
</section>
@endsection



