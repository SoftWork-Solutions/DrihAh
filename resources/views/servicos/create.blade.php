@extends('layouts.main')

@section('title', 'Criar Serviço')


@section('cabecalho')
@endsection

@section('content')
@include('layouts.erros')
<div class="container mt-5 pt-5">
    <h1 class="mb-4"> @include('layouts.cabecalho', ['titulo' => 'Criar Serviço', 'rota' => 'servicos.index'])</h1>
    <form action="/servicos" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" class="form-control {{ $errors->has('nome') ? 'is-invalid' : '' }}" id="nome" name="nome" placeholder="Digite o nome do Serviço" required>
            @error('nome')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="preco" class="form-label">Preço</label>
            <input id="preco" name="preco" class="form-control {{ $errors->has('preco') ? 'is-invalid' : '' }}" type="text"
                inputmode="numeric" placeholder="R$ 0,00" required>
            @error('preco')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tempo_estimado" class="form-label">Tempo estimado (dias) </label>
            <input type="number" class="form-control {{ $errors->has('tempo_estimado') ? 'is-invalid' : '' }}" id="tempo_estimado"
                name="tempo_estimado" min="0" placeholder="Digite a duração média (opcional)">
        </div>

        <div class="mb-3">
            <label for="descricao" class="form-label">Descrição</label>
            <textarea class="form-control" id="descricao" name="descricao" rows="3" placeholder="Descreva um pouco sobre o serviço (opional)"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="/servicos" class="btn btn-danger">Cancelar</a>

    </form>
</div>


<script>
    const input = document.getElementById('preco');
    const fmt = new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    });

    const parseMoney = (value) => {
        const clean = String(value || '').replace(/[^\d,.-]/g, '');

        if (!clean) {
            return 0;
        }

        if (clean.includes(',') && clean.includes('.')) {
            if (clean.lastIndexOf(',') > clean.lastIndexOf('.')) {
                return Number(clean.replace(/\./g, '').replace(',', '.')) || 0;
            }

            return Number(clean.replace(/,/g, '')) || 0;
        }

        if (clean.includes(',')) {
            return Number(clean.replace(/\./g, '').replace(',', '.')) || 0;
        }

        return Number(clean) || 0;
    };

    input.addEventListener('input', (e) => {
        // Mantém somente dígitos
        let digits = e.target.value.replace(/\D/g, '');
        // Limite opcional (até 12 dígitos -> R$ trilhões, ajuste conforme necessidade)
        digits = digits.slice(0, 12);

        if (!digits) {
            e.target.value = '';
            return;
        }

        // Interpreta como centavos
        const number = Number(digits) / 100;
        e.target.value = fmt.format(number);
    });

    if (input.value) {
        input.value = fmt.format(parseMoney(input.value));
    }

</script>

@endsection