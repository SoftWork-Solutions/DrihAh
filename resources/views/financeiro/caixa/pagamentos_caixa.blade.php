@extends('layouts.main')

@section('title', 'Pagamento em Caixa')

@section('content')
<section class="py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h1 class="mb-0"> @include('layouts.cabecalho', ['titulo' => 'Pagamento em Caixa', 'rota' => 'financeiro.index'])</h1>
        <a href="{{ route('financeiro.fechamento_caixa') }}" class="btn btn-outline-danger">Fechar Caixa</a>
    </div>

    <div class="card mb-4">
        <div class="card-header bg-light">Novo Pagamento em Caixa</div>
        <div class="card-body">
            <form method="post" action="{{ route('financeiro.pagamentos_caixa.store') }}" class="row g-3">
                @csrf
                <div class="col-md-4">
                    <label for="client_id" class="form-label">Cliente (opcional)</label>
                    <select name="client_id" id="client_id" class="form-select">
                        <option value="">Nenhum</option>
                        @foreach($clientes as $cliente)
                        <option value="{{ $cliente->id }}" @selected(old('client_id')==$cliente->id)>{{ $cliente->nome }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="total" class="form-label">Total da Conta</label>
                    <input type="number" step="0.01" min="0" name="total" id="total" required class="form-control" value="{{ old('total') }}">
                </div>

                <div class="col-md-2">
                    <label for="discount" class="form-label">Desconto</label>
                    <input type="number" step="0.01" min="0" name="discount" id="discount" required class="form-control" value="{{ old('discount', 0) }}">
                </div>

                <div class="col-md-3">
                    <label for="payment" class="form-label">Pagamento em Dinheiro</label>
                    <input type="number" step="0.01" min="0" name="payment" id="payment" required class="form-control" value="{{ old('payment') }}">
                </div>

                <div class="col-12">
                    @can('editar-orcamentos')
                        <button class="btn btn-primary" name="btn_send">Efetuar Pagamento</button>
                    @endcan
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-light">Histórico de Pagamentos em Caixa</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Data</th>
                            <th>Cliente</th>
                            <th>Total</th>
                            <th>Desconto</th>
                            <th>Troco</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $payment)
                        <tr>
                            <td>{{ optional($payment->created_at)->format('d/m/Y H:i') }}</td>
                            <td>{{ $payment->cliente->nome ?? 'Sem cliente' }}</td>
                            <td>R$ {{ number_format($payment->total ?? 0, 2, ',', '.') }}</td>
                            <td>R$ {{ number_format($payment->desconto ?? 0, 2, ',', '.') }}</td>
                            <td>R$ {{ number_format($payment->troco ?? 0, 2, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Nenhum pagamento registrado no caixa.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection