@extends('layouts.main')

@section('title', 'Criar Cliente')


@section('content')
@include('layouts.erros')
<div class="container mt-5 pt-5">
    <h1 class="mb-4"> @include('layouts.cabecalho', ['titulo' => 'Criar Cliente', 'rota' => 'clientes'])</h1>
    <form action="/clientes" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nome" class="form-label">Nome</label>
            <input type="text" class="form-control {{ $errors->has('nome') ? 'is-invalid' : '' }}" id="nome" name="nome" placeholder="Digite o nome do Cliente" required>
            @error('nome')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="telefone" class="form-label">Telefone</label>
            <input id="telefone"
                name="telefone"
                class="form-control {{ $errors->has('telefone') ? 'is-invalid' : '' }}"
                type="tel"
                inputmode="numeric" maxlength="15" placeholder="(00) 00000-0000"
                pattern="^\(?\d{2}\)?\s?\d{4,5}-?\d{4}$"
                title="Digite um telefone com DDD, ex.: (11) 98765-4321 ou (11) 1234-5678"
                required>

            @error('telefone')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>


        <div class="mb-3">
            <label for="descricao" class="form-label">Descrição</label>
            <textarea class="form-control" id="descricao" name="descricao" rows="3" maxlength="255" placeholder="Descreva um pouco sobre o Cliente (opional)"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Salvar</button>
        <a href="/clientes" class="btn btn-danger">Cancelar</a>

    </form>
</div>


<script>
    const tel = document.getElementById('telefone');

    const formatarTelefone = (valor) => {
        let digits = (valor || '').replace(/\D/g, '').slice(0, 11);

        const ddd = digits.slice(0, 2);
        const rest = digits.slice(2);

        if (digits.length >= 3) {
            const meioLen = rest.length > 8 ? 5 : 4;
            const meio = rest.slice(0, meioLen);
            const fim = rest.slice(meioLen);

            return `(${ddd}) ${meio}${fim ? '-' + fim : ''}`;
        }

        if (digits.length > 0) {
            return `(${ddd}`;
        }

        return '';
    };

    tel.addEventListener('input', (e) => {
        e.target.value = formatarTelefone(e.target.value);
    });
</script>

@endsection