@extends('layouts.main')

@section('title', 'Criar Ordem de Serviço')

@section('content')
@include('layouts.erros')
<div class="container mt-5 pt-5">
    <h1 class="mb-4">@include('layouts.cabecalho', ['titulo' => 'Criar Ordem de Serviço', 'rota' => 'comandas'])</h1>

    <form action="{{ route('comandas.store') }}" method="POST" id="comandaCreateForm">
        @csrf
        <input type="hidden" name="justificativa" id="createJustificativaInput" value="{{ old('justificativa') }}">

        <div class="mb-3">
            <label class="form-label">Cliente</label>
            <select name="cliente_id" class="form-select">
                @foreach($clientes as $cliente)
                <option value="{{ $cliente->id }}">{{ $cliente->nome }}</option>
                @endforeach
            </select>
            @error('cliente_id')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Serviços da OS</label>
            <div id="servicos-container" class="d-flex flex-column gap-2"></div>
            <button type="button" class="btn btn-outline-primary mt-2" id="add-servico">+ Adicionar serviço</button>
            @error('servicos')
            <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
            @error('servicos.*.servico_id')
            <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
            @error('servicos.*.valor')
            <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
            @error('servicos.*.quantidade')
            <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Preço Final</label>
            <input id="preco_final" name="preco_final" class="form-control {{ $errors->has('preco_final') ? 'is-invalid' : '' }}" type="text"
                inputmode="numeric" value="" required>
            @error('preco_final')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" id="preco_final_manual">
                <label class="form-check-label" for="preco_final_manual">
                    Editar preço final manualmente
                </label>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Sinal</label>
            <input id="sinal" name="sinal" class="form-control {{ $errors->has('sinal') ? 'is-invalid' : '' }}" type="text"
                inputmode="numeric" placeholder="R$ 0,00" required>
            @error('sinal')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            <div id="sinal-warning" class="form-text text-warning d-none"></div>
            <div id="sinal-error" class="form-text text-danger d-none"></div>
        </div>

        <div class="mb-3">
            <label class="form-label">Tipo de pagamento</label>
            <select name="tipo_pagamento" id="tipo_pagamento" class="form-select" required>
                <option value="" {{ old('tipo_pagamento') == '' ? 'selected' : '' }}>Selecione</option>
                <option value="Dinheiro" {{ old('tipo_pagamento') == 'Dinheiro' ? 'selected' : '' }}>Dinheiro</option>
                <option value="Débito" {{ old('tipo_pagamento') == 'Débito' ? 'selected' : '' }}>Débito</option>
                <option value="Crédito" {{ old('tipo_pagamento') == 'Crédito' ? 'selected' : '' }}>Crédito</option>
                <option value="Pix" {{ old('tipo_pagamento') == 'Pix' ? 'selected' : '' }}>Pix</option>
            </select>
            @error('tipo_pagamento')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3" id="quantidade_parcelas_group" style="display: none;">
            <label class="form-label">Quantidade de Parcelas</label>
            <input
                id="quantidade_parcelas"
                name="quantidade_parcelas"
                type="number"
                min="1"
                max="50"
                step="1"
                value="{{ old('quantidade_parcelas', 1) }}"
                class="form-control {{ $errors->has('quantidade_parcelas') ? 'is-invalid' : '' }}">
            @error('quantidade_parcelas')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3" id="valor_parcela_group" style="display: none;">
            <label class="form-label">Valor da Parcela</label>
            <input id="valor_parcela" name="valor_parcela" class="form-control {{ $errors->has('valor_parcela') ? 'is-invalid' : '' }}" type="text"
                inputmode="numeric" value="" readonly>
            @error('valor_parcela')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" id="status" class="form-select" required>
                <option value="" selected>Selecione</option>
                <option value="1">Pendente</option>
                <option value="2">Finalizado</option>
                <option value="3">Entregue</option>
                <option value="4">Cancelado</option>
            </select>
            @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Descrição</label>
            <textarea name="descricao" class="form-control rounded" rows="3"></textarea>
        </div>

        <button class="btn btn-primary" type="button" id="openCreateJustificativaModal">Salvar</button>
        <a href="/comandas" class="btn btn-danger">Cancelar</a>

    </form>
</div>

<div class="modal fade" id="createJustificativaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Confirmar criação da OS</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <label for="createJustificativaModalField" class="form-label">Justificativa</label>
                <textarea id="createJustificativaModalField" class="form-control" rows="4" maxlength="1000" required>{{ old('justificativa') }}</textarea>
                <small id="createJustificativaErro" class="text-danger d-none">Preencha a justificativa para continuar.</small>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="confirmCreateWithJustificativa">Confirmar</button>
            </div>
        </div>
    </div>
</div>
@php
    $servicosCatalogoJson = $servicos->map(function ($servico) {
        return [
            'id' => $servico->id,
            'nome' => $servico->nome,
            'preco' => 'R$ ' . number_format((float) $servico->preco, 2, ',', '.'),
        ];
    })->values();
@endphp

<script id="servicos-catalogo-json" type="application/json">@json($servicosCatalogoJson)</script>
<script>
    const servicosCatalogo = JSON.parse(document.getElementById('servicos-catalogo-json').textContent);
    const servicosContainer = document.getElementById('servicos-container');
    const addServicoButton = document.getElementById('add-servico');
    const precoFinalInput = document.getElementById('preco_final');
    const precoFinalManual = document.getElementById('preco_final_manual');
    const sinalInput = document.getElementById('sinal');
    const tipoPagamentoInput = document.getElementById('tipo_pagamento');
    const quantidadeParcelasInput = document.getElementById('quantidade_parcelas');
    const quantidadeParcelasGroup = document.getElementById('quantidade_parcelas_group');
    const valorParcelaGroup = document.getElementById('valor_parcela_group');
    const valorParcelaInput = document.getElementById('valor_parcela');
    const sinalWarning = document.getElementById('sinal-warning');
    const sinalError = document.getElementById('sinal-error');
    const comandaCreateForm = document.getElementById('comandaCreateForm');
    const createJustificativaInput = document.getElementById('createJustificativaInput');
    const createJustificativaModalField = document.getElementById('createJustificativaModalField');
    const createJustificativaErro = document.getElementById('createJustificativaErro');
    const createJustificativaModal = new bootstrap.Modal(document.getElementById('createJustificativaModal'));
    let sinalAutomatico = true;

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

    const formatMoney = (value) => fmt.format(value || 0);

    const isCreditoUmaParcela = () => (
        tipoPagamentoInput.value === 'Crédito' && Number(quantidadeParcelasInput.value || 1) === 1
    );

    const aplicarRegraSinalCreditoUmaParcela = () => {
        if (tipoPagamentoInput.value === 'Crédito') {
            const total = parseMoney(precoFinalInput.value);
            if (isCreditoUmaParcela()) {
                sinalInput.value = formatMoney(total);
                sinalInput.readOnly = true;
                sinalInput.classList.add('bg-light');
                return;
            }

            if (sinalInput.readOnly) {
                sinalInput.value = formatMoney(total / 2);
            }

            sinalInput.readOnly = false;
            sinalInput.classList.remove('bg-light');
            return;
        }

        sinalInput.readOnly = false;
        sinalInput.classList.remove('bg-light');
    };

    const atualizarValorParcela = () => {
        const total = parseMoney(precoFinalInput.value);
        const sinal = parseMoney(sinalInput.value);
        const saldo = Math.max(total - sinal, 0);
        let valorParcela = saldo;

        if (tipoPagamentoInput.value === 'Crédito') {
            const quantidade = Math.min(50, Math.max(1, Number(quantidadeParcelasInput.value || 1)));
            quantidadeParcelasInput.value = String(quantidade);
            const divisor = Math.max(quantidade - 1, 1);
            valorParcela = saldo / divisor;
        }

        valorParcelaInput.value = formatMoney(valorParcela);
    };

    const atualizarVisibilidadeParcelas = () => {
        const isCredito = tipoPagamentoInput.value === 'Crédito';
        quantidadeParcelasGroup.style.display = isCredito ? '' : 'none';
        valorParcelaGroup.style.display = isCredito ? '' : 'none';

        if (!isCredito) {
            quantidadeParcelasInput.value = '1';
        }
    };

    const atualizarMensagensSinal = () => {
        aplicarRegraSinalCreditoUmaParcela();

        const total = parseMoney(precoFinalInput.value);
        const sinal = parseMoney(sinalInput.value);
        const metade = total / 2;

        let mensagemAviso = '';
        let mensagemErro = '';

        if (total > 0 && sinal > total) {
            mensagemErro = 'O sinal não pode ser superior ao valor total.';
        } else if (total > 0 && sinal > 0 && sinal < metade) {
            mensagemAviso = 'Atenção: o sinal está abaixo de 50% do valor total.';
        }

        sinalWarning.textContent = mensagemAviso;
        sinalWarning.classList.toggle('d-none', mensagemAviso === '');

        sinalError.textContent = mensagemErro;
        sinalError.classList.toggle('d-none', mensagemErro === '');

        sinalInput.setCustomValidity(mensagemErro);
        atualizarValorParcela();
    };

    const applyMoneyMask = (input) => {
        let digits = input.value.replace(/\D/g, '');
        digits = digits.slice(0, 12);

        if (!digits) {
            input.value = '';
            return;
        }

        const number = Number(digits) / 100;
        input.value = formatMoney(number);
    };

    const buildServicoOptions = (selectedId = null) => {
        return servicosCatalogo.map((servico) => {
            const selected = String(selectedId) === String(servico.id) ? 'selected' : '';
            return `<option value="${servico.id}" ${selected}>${servico.nome}</option>`;
        }).join('');
    };

    const renumerarItens = () => {
        const rows = Array.from(servicosContainer.querySelectorAll('.servico-item-row'));

        rows.forEach((row, index) => {
            row.dataset.index = index;
            row.querySelector('.servico-select').setAttribute('name', `servicos[${index}][servico_id]`);
            row.querySelector('.servico-valor').setAttribute('name', `servicos[${index}][valor]`);
            row.querySelector('.servico-quantidade').setAttribute('name', `servicos[${index}][quantidade]`);
        });
    };

    const recalcularTotal = () => {
        const valores = Array.from(servicosContainer.querySelectorAll('.servico-valor'));
        const total = valores.reduce((acc, input) => {
            const row = input.closest('.servico-item-row');
            const quantidadeInput = row.querySelector('.servico-quantidade');
            const quantidade = Math.max(1, Number(quantidadeInput.value || 1));

            return acc + (parseMoney(input.value) * quantidade);
        }, 0);

        if (!precoFinalManual.checked) {
            precoFinalInput.value = formatMoney(total);
            precoFinalInput.readOnly = true;
        }

        if (tipoPagamentoInput.value === 'Crédito' && isCreditoUmaParcela()) {
            sinalInput.value = formatMoney(total);
        } else if (sinalAutomatico) {
            sinalInput.value = formatMoney(total / 2);
        }

        atualizarMensagensSinal();
    };

    const adicionarLinhaServico = (servicoId = null, valor = '', quantidade = 1) => {
        const index = servicosContainer.querySelectorAll('.servico-item-row').length;

        const row = document.createElement('div');
        row.className = 'servico-item-row row g-2 align-items-end';
        row.dataset.index = index;
        row.innerHTML = `
            <div class="col-md-7">
                <label class="form-label">Serviço</label>
                <select class="form-select servico-select" name="servicos[${index}][servico_id]">
                    ${buildServicoOptions(servicoId)}
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Valor</label>
                <input type="text" class="form-control servico-valor" name="servicos[${index}][valor]" inputmode="numeric" value="${valor}">
            </div>
            <div class="col-md-1">
                <label class="form-label">Qtd.</label>
                <input type="number" min="1" step="1" class="form-control servico-quantidade" name="servicos[${index}][quantidade]" value="${quantidade}">
            </div>
            <div class="col-md-1 d-grid">
                <button type="button" class="btn btn-outline-danger remover-servico">X</button>
            </div>
        `;

        servicosContainer.appendChild(row);

        const select = row.querySelector('.servico-select');
        const valorInput = row.querySelector('.servico-valor');
        const quantidadeInput = row.querySelector('.servico-quantidade');

        if (!valor) {
            const encontrado = servicosCatalogo.find((servico) => String(servico.id) === String(select.value));
            if (encontrado?.preco) {
                valorInput.value = encontrado.preco;
            }
        }

        if (valorInput.value) {
            applyMoneyMask(valorInput);
        }

        select.addEventListener('change', () => {
            const encontrado = servicosCatalogo.find((servico) => String(servico.id) === String(select.value));
            if (encontrado?.preco && !precoFinalManual.checked) {
                valorInput.value = encontrado.preco;
                applyMoneyMask(valorInput);
            }
            recalcularTotal();
        });

        valorInput.addEventListener('input', () => {
            applyMoneyMask(valorInput);
            recalcularTotal();
        });

        quantidadeInput.addEventListener('input', () => {
            const quantidadeAtual = Math.max(1, Number(quantidadeInput.value || 1));
            quantidadeInput.value = String(quantidadeAtual);
            recalcularTotal();
        });

        row.querySelector('.remover-servico').addEventListener('click', () => {
            if (servicosContainer.querySelectorAll('.servico-item-row').length <= 1) {
                return;
            }

            row.remove();
            renumerarItens();
            recalcularTotal();
        });

        recalcularTotal();
    };

    addServicoButton.addEventListener('click', () => adicionarLinhaServico());

    precoFinalManual.addEventListener('change', () => {
        if (precoFinalManual.checked) {
            precoFinalInput.readOnly = false;
            return;
        }

        precoFinalInput.readOnly = true;
        recalcularTotal();
    });

    precoFinalInput.addEventListener('input', () => {
        if (precoFinalManual.checked) {
            applyMoneyMask(precoFinalInput);
        }

        atualizarMensagensSinal();
    });

    adicionarLinhaServico();

    sinalInput.addEventListener('input', (e) => {
        sinalAutomatico = false;
        applyMoneyMask(e.target);
        atualizarMensagensSinal();
    });

    tipoPagamentoInput.addEventListener('change', () => {
        atualizarVisibilidadeParcelas();
        atualizarMensagensSinal();
    });

    quantidadeParcelasInput.addEventListener('input', () => {
        const quantidade = Math.min(50, Math.max(1, Number(quantidadeParcelasInput.value || 1)));
        quantidadeParcelasInput.value = String(quantidade);
        atualizarMensagensSinal();
    });

    atualizarVisibilidadeParcelas();
    atualizarMensagensSinal();

    document.getElementById('openCreateJustificativaModal').addEventListener('click', () => {
        createJustificativaErro.classList.add('d-none');
        createJustificativaModal.show();
    });

    document.getElementById('confirmCreateWithJustificativa').addEventListener('click', () => {
        const justificativa = (createJustificativaModalField.value || '').trim();

        if (!justificativa) {
            createJustificativaErro.classList.remove('d-none');
            return;
        }

        createJustificativaInput.value = justificativa;
        createJustificativaModal.hide();
        comandaCreateForm.submit();
    });
</script>
@endsection