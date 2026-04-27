@extends('layouts.main')

@section('title', 'Editar Recebimento Recorrente')

@section('content')
<div class="container mt-5 pt-5">
    <h1 class="mb-4">
        @include('layouts.cabecalho', ['titulo' => 'Editar Recebimento Recorrente', 'rota' => 'financeiro.recebimentos_recorrentes.index'])
    </h1>

    @if($errors->any())
        @include('layouts.erros')
    @endif

    <div class="row">
        <div class="col-md-6">
            <form action="{{ route('financeiro.recebimentos_recorrentes.update', $recebimentoRecorrente) }}" method="POST" class="needs-validation">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="descricao" class="form-label">Descrição <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('descricao') is-invalid @enderror" 
                        id="descricao" name="descricao" value="{{ old('descricao', $recebimentoRecorrente->descricao) }}" 
                        placeholder="Ex: Mensalidade da academia" required>
                    @error('descricao')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="total" class="form-label">Valor Total (R$) <span class="text-danger">*</span></label>
                    <input type="number" class="form-control @error('total') is-invalid @enderror" 
                        id="total" name="total" value="{{ old('total', $recebimentoRecorrente->total) }}" 
                        step="0.01" min="0.01" placeholder="0,00" required>
                    @error('total')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="qtd_parcelas" class="form-label">Quantidade de Parcelas <span class="text-danger">*</span></label>
                    <input type="number" class="form-control @error('qtd_parcelas') is-invalid @enderror" 
                        id="qtd_parcelas" name="qtd_parcelas" value="{{ old('qtd_parcelas', $recebimentoRecorrente->qtd_parcelas) }}" 
                        min="1" max="360" required @change="calcularParcela()">
                    <small class="form-text text-muted">O valor da parcela será recalculado automaticamente</small>
                    @error('qtd_parcelas')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Valor por Parcela (R$)</label>
                    <div class="input-group">
                        <span class="input-group-text">R$</span>
                        <input type="text" class="form-control" id="valor_parcela_display" readonly placeholder="0,00">
                    </div>
                    <small class="form-text text-muted" id="descricao_parcelas"></small>
                </div>

                <div class="mb-3">
                    <label for="tipo_pagamento" class="form-label">Tipo de Pagamento <span class="text-danger">*</span></label>
                    <select class="form-select @error('tipo_pagamento') is-invalid @enderror" 
                        id="tipo_pagamento" name="tipo_pagamento" required>
                        <option value="" {{ !old('tipo_pagamento', $recebimentoRecorrente->tipo_pagamento) ? 'selected' : '' }}>Selecione</option>
                        <option value="dinheiro" {{ old('tipo_pagamento', $recebimentoRecorrente->tipo_pagamento) === 'dinheiro' ? 'selected' : '' }}>Dinheiro</option>
                        <option value="credito" {{ old('tipo_pagamento', $recebimentoRecorrente->tipo_pagamento) === 'credito' ? 'selected' : '' }}>Crédito</option>
                        <option value="debito" {{ old('tipo_pagamento', $recebimentoRecorrente->tipo_pagamento) === 'debito' ? 'selected' : '' }}>Débito</option>
                        <option value="pix" {{ old('tipo_pagamento', $recebimentoRecorrente->tipo_pagamento) === 'pix' ? 'selected' : '' }}>PIX</option>
                        <option value="transferencia" {{ old('tipo_pagamento', $recebimentoRecorrente->tipo_pagamento) === 'transferencia' ? 'selected' : '' }}>Transferência</option>
                        <option value="outro" {{ old('tipo_pagamento', $recebimentoRecorrente->tipo_pagamento) === 'outro' ? 'selected' : '' }}>Outro</option>
                    </select>
                    @error('tipo_pagamento')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="data_encerramento_recorrencia" class="form-label">Data de Encerramento (Opcional)</label>
                    <input type="date" class="form-control @error('data_encerramento_recorrencia') is-invalid @enderror" 
                        id="data_encerramento_recorrencia" name="data_encerramento_recorrencia" 
                        value="{{ old('data_encerramento_recorrencia', $recebimentoRecorrente->data_encerramento_recorrencia) }}">
                    <small class="form-text text-muted">Deixe em branco se não houver previsão de encerramento</small>
                    @error('data_encerramento_recorrencia')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    @can('editar-orcamentos')
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Atualizar
                        </button>
                    @endcan
                    <a href="{{ route('financeiro.recebimentos_recorrentes.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>

        <div class="col-md-6">
            <div class="card bg-light">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Informações do Recebimento</h5>
                </div>
                <div class="card-body">
                    <p><strong>ID:</strong> #{{ $recebimentoRecorrente->id }}</p>
                    <p><strong>Criado em:</strong> {{ $recebimentoRecorrente->created_at->format('d/m/Y H:i') }}</p>
                    <p><strong>Última atualização:</strong> {{ $recebimentoRecorrente->updated_at->format('d/m/Y H:i') }}</p>
                    
                    <hr>

                    <p class="mb-0"><strong>Cálculo Automático:</strong></p>
                    <p class="text-muted">Ao alterar o valor total ou quantidade de parcelas, o valor unitário será automaticamente recalculado.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function calcularParcela() {
        const total = parseFloat(document.getElementById('total').value) || 0;
        const qtd = parseInt(document.getElementById('qtd_parcelas').value) || 1;
        
        if (total > 0 && qtd > 0) {
            const valorParcela = (total / qtd).toFixed(2);
            document.getElementById('valor_parcela_display').value = 
                new Intl.NumberFormat('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2}).format(valorParcela);
            document.getElementById('descricao_parcelas').textContent = 
                `${qtd}x de R$ ${new Intl.NumberFormat('pt-BR', {minimumFractionDigits: 2, maximumFractionDigits: 2}).format(valorParcela)}`;
        }
    }

    document.getElementById('total').addEventListener('change', calcularParcela);
    document.getElementById('qtd_parcelas').addEventListener('change', calcularParcela);
    
    // Calcular ao carregar a página
    document.addEventListener('DOMContentLoaded', calcularParcela);
</script>
@endsection
