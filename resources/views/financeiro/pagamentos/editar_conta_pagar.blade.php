@extends('layouts.main')

@section('title', 'Editar Conta a Pagar')

@section('content')
<section class="py-4">
    <div class="card">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h1 class="mb-0"> @include('layouts.cabecalho', ['titulo' => 'Gerenciar Contas a Pagar', 'rota' => 'financeiro.gerenciar_pagamentos'])</h1>

            <a href="{{ route('financeiro.gerenciar_pagamentos') }}" class="btn btn-outline-secondary">Voltar</a>
        </div>
        <div class="card-body">
            <form method="post" action="{{ route('financeiro.contas_pagar.update', $bill->id) }}" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label for="description" class="form-label">Descrição da Conta</label>
                    <input type="text" name="description" id="description" value="{{ old('description', $bill->descricao) }}" required class="form-control">
                </div>

                <div class="col-md-3">
                    <label for="value" class="form-label">Valor da Conta</label>
                    <input type="number" step="0.01" min="0" name="value" id="value" value="{{ old('value', $bill->valor) }}" required class="form-control">
                </div>

                <div class="col-md-3">
                    <label for="date" class="form-label">Data de Vencimento</label>
                    <input type="date" name="date" id="date" value="{{ old('date', optional($bill->data_prevista_pagamento)->format('Y-m-d')) }}" required class="form-control">
                </div>

                <div class="col-md-4">
                    <label for="payment_method" class="form-label">Tipo de Pagamento</label>
                    <select name="payment_method" id="payment_method" class="form-select">
                        <option value="dinheiro" @selected(old('payment_method', $bill->tipo_pagamento ?? '') === 'dinheiro')>Dinheiro</option>
                        <option value="credito" @selected(old('payment_method', $bill->tipo_pagamento ?? '') === 'credito')>Crédito</option>
                        <option value="debito" @selected(old('payment_method', $bill->tipo_pagamento ?? '') === 'debito')>Débito</option>
                        <option value="pix" @selected(old('payment_method', $bill->tipo_pagamento ?? '') === 'pix')>PIX</option>
                        <option value="transferencia" @selected(old('payment_method', $bill->tipo_pagamento ?? '') === 'transferencia')>Transferência</option>
                        <option value="outro" @selected(old('payment_method', $bill->tipo_pagamento ?? '') === 'outro')>Outro</option>
                    </select>
                </div>

                <div class="col-md-8">
                    <label for="notes" class="form-label">Observações</label>
                    <textarea name="notes" id="notes" rows="3" class="form-control">{{ old('notes', $bill->observacoes) }}</textarea>
                </div>

                <div class="col-12">
                    <button class="btn btn-primary" name="btn_send">Atualizar Conta</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection