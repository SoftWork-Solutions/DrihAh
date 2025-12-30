@extends('layouts.main')

@section('title', 'Editar Comanda')

@section('content')
@include('layouts.erros')
<div class="container mt-5 pt-5">
    <h1 class="mb-4">@include('layouts.cabecalho', ['titulo' => 'Editar Comanda', 'rota' => 'comandas'])</h1>

    <form action="{{ route('comandas.update', $comanda) }}" method="POST">
        @csrf
        @method('POST')

        <div class="mb-3">
            <label class="form-label">Cliente</label>
            <select name="cliente_id" class="form-select">
                @foreach($clientes as $cliente)
                <option value="{{ $cliente->id }}" @selected($cliente->id == $comanda->cliente_id)>{{ $cliente->nome }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Serviço</label>
            <select name="servico_id" class="form-select">
                @foreach($servicos as $servico)
                <option value="{{ $servico->id }}" @selected($servico->id == $comanda->servico_id)>{{ $servico->nome }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Preço Final</label>
            <input id="preco_final" name="preco_final" class="form-control {{ $errors->has('preco_final') ? 'is-invalid' : '' }}" type="text"
                inputmode="numeric" value="{{$servico->preco}}" required>
            @error('preco_final')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Sinal</label>
            <input id="sinal" name="sinal" class="form-control {{ $errors->has('sinal') ? 'is-invalid' : '' }}" type="text"
                inputmode="numeric" value="{{ $comanda->sinal }}" placeholder="R$ 0,00" required>
            @error('sinal')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Tipo de pagamento</label>
            <select name="tipo_pagamento" id="tipo_pagamento" class="form-select" required>
                <option value="desconhecido/ausente" {{ $comanda->tipo_pagamento == 'desconhecido/ausente' ? 'selected' : '' }}>Selecione</option>
                <option value="Dinheiro" {{ $comanda->tipo_pagamento == 'Dinheiro' ? 'selected' : '' }}>Dinheiro</option>
                <option value="Débito" {{  $comanda->tipo_pagamento == 'Débito' ? 'selected' : '' }}>Débito</option>
                <option value="Crédito" {{ $comanda->tipo_pagamento == 'Crédito' ? 'selected' : '' }}>Crédito</option>
                <option value="Pix" {{ $comanda->tipo_pagamento == 'Pix' ? 'selected' : '' }}>Pix</option>
            </select>
            @error('tipo_pagamento')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" id="status" class="form-select" required>
                <option value="" {{ $comanda->status == '' ? 'selected' : '' }}>Selecione</option>
                <option value="1" {{ $comanda->status == '1' ? 'selected' : '' }}>Pendente</option>
                <option value="2" {{ $comanda->status == '2' ? 'selected' : '' }}>Finalizado</option>
                <option value="3" {{ $comanda->status == '3' ? 'selected' : '' }}>Entregue</option>
                <option value="4" {{ $comanda->status == '0' ? 'selected' : '' }}>Cancelado</option>
            </select>
            @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Descrição</label>
            <textarea name="descricao" class="form-control rounded" rows="3">{{ $comanda->descricao }}</textarea>
        </div>

        <button class="btn btn-primary">Atualizar</button>
        <button type="reset" onclick="window.location.href='/comandas'" class="btn btn-danger">Cancelar</button>

    </form>
</div>


<script>
    const input = document.getElementById('preco_final');
    const fmt = new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    });

    input.addEventListener('input', (e) => {
        // Mantém somente dígitos
        let digits = e.target.value.replace(/\D/g, '');
        // Limite opcional (até 12 dígitos -> R$ trilhões, ajuste conforme necessidade)
        digits = digits.slice(0, 12);

        if (!digits) {
            e.target.value = '{{ $servico->preco }}';
            return;
        }

        // Interpreta como centavos
        const number = Number(digits) / 100;
        e.target.value = fmt.format(number);
    });

    const inputsinal = document.getElementById('sinal');
    const fmtsinal = new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    });

    inputsinal.addEventListener('input', (e) => {
        // Mantém somente dígitos
        let digits = e.target.value.replace(/\D/g, '');
        // Limite opcional (até 12 dígitos -> R$ trilhões, ajuste conforme necessidade)
        digits = digits.slice(0, 12);

        if (!digits) {
            e.target.value = '{{ $servico->preco }}';
            return;
        }

        // Interpreta como centavos
        const number = Number(digits) / 100;
        e.target.value = fmtsinal.format(number);
    });
</script>
@endsection