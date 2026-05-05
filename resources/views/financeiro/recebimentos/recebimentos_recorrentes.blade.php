@extends('layouts.main')

@section('title', 'Recebimentos Recorrentes')

@section('content')
<section class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h1 class="mb-0"> @include('layouts.cabecalho', ['titulo' => 'Recebimentos Recorrentes', 'rota' => 'financeiro.recebimentos_recorrentes.index'])</h1>
            <a href="{{ route('financeiro.recebimentos_recorrentes.index') }}" class="btn btn-outline-success">Gerenciar Recebimentos</a>
    </div>

    <div class="card">
        <div class="card-header bg-light">Novo Recebimento Recorrente</div>
        <div class="card-body">
            <form method="post" action="{{ route('financeiro.recebimentos_recorrentes.store') }}" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label for="description" class="form-label">Descrição do Recebimento</label>
                    <input type="text" name="description" id="description" required class="form-control" value="{{ old('description') }}">
                </div>

                <div class="col-md-3">
                    <label for="value" class="form-label">Valor do Recebimento</label>
                    <input type="number" step="0.01" min="0" name="value" id="value" required class="form-control" value="{{ old('value') }}">
                </div>

                <div class="col-md-3">
                    <label for="date" class="form-label">Data de Vencimento</label>
                    <input type="date" name="date" id="date" required class="form-control" value="{{ old('date') }}">
                </div>

                <div class="col-md-4">
                    <label for="payment_method" class="form-label">Tipo de Recebimento</label>
                    <select name="payment_method" id="payment_method" class="form-select">
                        <option value="dinheiro" @selected(old('payment_method')==='dinheiro' )>Dinheiro</option>
                        <option value="credito" @selected(old('payment_method')==='credito' )>Crédito</option>
                        <option value="debito" @selected(old('payment_method')==='debito' )>Débito</option>
                        <option value="pix" @selected(old('payment_method')==='pix' )>PIX</option>
                        <option value="transferencia" @selected(old('payment_method')==='transferencia' )>Transferência</option>
                        <option value="outro" @selected(old('payment_method')==='outro' )>Outro</option>
                    </select>
                </div>

                <div class="col-md-8">
                    <label for="notes" class="form-label">Observações</label>
                    <textarea name="notes" id="notes" rows="2" class="form-control">{{ old('notes') }}</textarea>
                </div>

                <div class="col-12">
                    <button class="btn btn-success" name="btn_send">Cadastrar Recebimento Recorrente</button>
                </div>
            </form>
        </div>
    </div>
</section>
@endsection