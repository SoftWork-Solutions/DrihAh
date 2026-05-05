@extends('layouts.main')

@section('title', 'Registrar Entrada Avulsa')

@section('content')
<section class="py-4">
    <div class="card">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h1 class="mb-0"> @include('layouts.cabecalho', ['titulo' => 'Registrar Entrada Avulsa', 'rota' => 'financeiro.index'])</h1>
            <a href="{{ route('financeiro.index') }}" class="btn btn-outline-secondary">Voltar</a>
        </div>
        <div class="card-body">
            <p class="text-muted">Registre uma entrada unitária (avulsa e não recorrente).</p>

            <form method="post" action="{{ route('financeiro.entrada_avulsa.store') }}" class="row g-3">
                @csrf

                <div class="col-md-6">
                    <label for="client_id" class="form-label">Cliente (opcional)</label>
                    <select name="client_id" id="client_id" class="form-select">
                        <option value="">Nenhum</option>
                        @foreach($clientes as $cliente)
                        <option value="{{ $cliente->id }}" @selected(old('client_id')==$cliente->id)>
                            {{ $cliente->nome }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="description" class="form-label">Descrição do Recebimento</label>
                    <input type="text" name="description" id="description" required class="form-control" placeholder="Ex: Recebimento de serviço" value="{{ old('description') }}">
                </div>

                <div class="col-md-4">
                    <label for="value" class="form-label">Valor do Recebimento</label>
                    <input type="number" name="value" id="value" required step="0.01" class="form-control" placeholder="0.00" value="{{ old('value') }}">
                </div>

                <div class="col-md-4">
                    <label for="date" class="form-label">Data do Recebimento</label>
                    <input type="date" name="date" id="date" required class="form-control" value="{{ old('date', now()->toDateString()) }}">
                </div>

                <div class="col-md-4">
                    <label for="payment_method" class="form-label">Tipo de Recebimento</label>
                    <select name="payment_method" id="payment_method" required class="form-select">
                        <option value="">Selecione o tipo</option>
                        <option value="dinheiro" @selected(old('payment_method')=='dinheiro' )>Dinheiro</option>
                        <option value="credito" @selected(old('payment_method')=='credito' )>Crédito</option>
                        <option value="debito" @selected(old('payment_method')=='debito' )>Débito</option>
                        <option value="pix" @selected(old('payment_method')=='pix' )>PIX</option>
                        <option value="transferencia" @selected(old('payment_method')=='transferencia' )>Transferência</option>
                        <option value="outro" @selected(old('payment_method')=='outro' )>Outro</option>
                    </select>
                </div>

                <div class="col-12">
                    <label for="notes" class="form-label">Observações (opcional)</label>
                    <textarea name="notes" id="notes" rows="3" class="form-control" placeholder="Adicione observações sobre o recebimento">{{ old('notes') }}</textarea>
                </div>

                <div class="col-12">
                    @can('criar-orcamentos')
                        <button class="btn btn-success" type="submit" name="btn_send">Registrar Entrada Avulsa</button>
                    @endcan
                </div>
            </form>
        </div>
    </div>
</section>
@endsection