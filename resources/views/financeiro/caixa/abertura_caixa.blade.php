@extends('layouts.main')

@section('title', 'Abrir Caixa')

@section('content')
<section class="py-4">
    <div class="card">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h1 class="m-2"> @include('layouts.cabecalho', ['titulo' => 'Abertura de Caixa', 'rota' => 'financeiro.index'])</h1>

            <a href="{{ route('financeiro.index') }}" class="btn btn-outline-secondary">Voltar</a>
        </div>
        <div class="card-body">
            <p class="text-muted">Informe o valor inicial disponível para abertura do caixa.</p>

            @if($last)
            <div class="alert alert-info">
                Última abertura: <strong>R$ {{ number_format($last->saldo ?? 0, 2, ',', '.') }}</strong>
                em {{ optional($last->created_at)->format('d/m/Y H:i') }}.
            </div>
            @endif

            <form method="post" action="{{ route('financeiro.abertura_caixa.store') }}" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label for="cash" class="form-label">Valor inicial</label>
                    <input type="number" step="0.01" min="0" name="cash" id="cash" required class="form-control" value="{{ old('cash') }}">
                </div>
                <div class="col-12">
                    @can('criar-orcamentos')
                        <button class="btn btn-primary" name="btn_open">Abrir Caixa</button>
                    @endcan
                </div>
            </form>
        </div>
    </div>
</section>
@endsection