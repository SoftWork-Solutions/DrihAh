

<?php $__env->startSection('title', 'Editar Ordem de Serviço'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('layouts.erros', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<div class="container mt-5 pt-5">
    <h1 class="mb-4"><?php echo $__env->make('layouts.cabecalho', ['titulo' => 'Editar Ordem de Serviço', 'rota' => 'comandas'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></h1>

    <form action="<?php echo e(route('comandas.update', $comanda)); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <?php echo method_field('POST'); ?>

        <div class="mb-3">
            <label class="form-label">Cliente</label>
            <select name="cliente_id" class="form-select">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $clientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cliente): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($cliente->id); ?>" <?php if($cliente->id == $comanda->cliente_id): echo 'selected'; endif; ?>><?php echo e($cliente->nome); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Serviços da OS</label>
            <div id="servicos-container" class="d-flex flex-column gap-2"></div>
            <button type="button" class="btn btn-outline-primary mt-2" id="add-servico">+ Adicionar serviço</button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['servicos'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="text-danger mt-1"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['servicos.*.servico_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="text-danger mt-1"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['servicos.*.valor'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="text-danger mt-1"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['servicos.*.quantidade'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="text-danger mt-1"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Preço Final</label>
            <input id="preco_final" name="preco_final" class="form-control <?php echo e($errors->has('preco_final') ? 'is-invalid' : ''); ?>" type="text"
                inputmode="numeric" value="<?php echo e('R$ ' . number_format((float) $comanda->preco_final, 2, ',', '.')); ?>" required>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['preco_final'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="invalid-feedback"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" id="preco_final_manual">
                <label class="form-check-label" for="preco_final_manual">
                    Editar preço final manualmente
                </label>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Sinal</label>
            <input id="sinal" name="sinal" class="form-control <?php echo e($errors->has('sinal') ? 'is-invalid' : ''); ?>" type="text"
                inputmode="numeric" value="<?php echo e('R$ ' . number_format((float) $comanda->sinal, 2, ',', '.')); ?>" placeholder="R$ 0,00" required>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['sinal'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="invalid-feedback"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <div id="sinal-warning" class="form-text text-warning d-none"></div>
            <div id="sinal-error" class="form-text text-danger d-none"></div>
        </div>

        <div class="mb-3">
            <label class="form-label">Tipo de pagamento</label>
            <select name="tipo_pagamento" id="tipo_pagamento" class="form-select" required>
                <option value="" <?php echo e($comanda->tipo_pagamento == '' ? 'selected' : ''); ?>>Selecione</option>
                <option value="Dinheiro" <?php echo e($comanda->tipo_pagamento == 'Dinheiro' ? 'selected' : ''); ?>>Dinheiro</option>
                <option value="Débito" <?php echo e($comanda->tipo_pagamento == 'Débito' ? 'selected' : ''); ?>>Débito</option>
                <option value="Crédito" <?php echo e($comanda->tipo_pagamento == 'Crédito' ? 'selected' : ''); ?>>Crédito</option>
                <option value="Pix" <?php echo e($comanda->tipo_pagamento == 'Pix' ? 'selected' : ''); ?>>Pix</option>
            </select>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['tipo_pagamento'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="invalid-feedback"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" id="status" class="form-select" required>
                <option value="" <?php echo e($comanda->status == '' ? 'selected' : ''); ?>>Selecione</option>
                <option value="1" <?php echo e($comanda->status == '1' ? 'selected' : ''); ?>>Pendente</option>
                <option value="2" <?php echo e($comanda->status == '2' ? 'selected' : ''); ?>>Finalizado</option>
                <option value="3" <?php echo e($comanda->status == '3' ? 'selected' : ''); ?>>Entregue</option>
                <option value="4" <?php echo e($comanda->status == '0' ? 'selected' : ''); ?>>Cancelado</option>
            </select>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['status'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <div class="invalid-feedback"><?php echo e($message); ?></div>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Descrição</label>
            <textarea name="descricao" class="form-control rounded" rows="3"><?php echo e($comanda->descricao); ?></textarea>
        </div>

        <button class="btn btn-primary">Atualizar</button>
        <a href="/comandas" class="btn btn-danger">Cancelar</a>

    </form>
</div>


<?php
    $servicosCatalogoJson = $servicos->map(function ($servico) {
        return [
            'id' => $servico->id,
            'nome' => $servico->nome,
            'preco' => 'R$ ' . number_format((float) $servico->preco, 2, ',', '.'),
        ];
    })->values();
?>

<script id="servicos-catalogo-json" type="application/json"><?php echo json_encode($servicosCatalogoJson, 15, 512) ?></script>
<script id="itens-iniciais-json" type="application/json"><?php echo json_encode($itensParaFormulario ?? [], 15, 512) ?></script>
<script>
    const servicosCatalogo = JSON.parse(document.getElementById('servicos-catalogo-json').textContent);
    const itensIniciais = JSON.parse(document.getElementById('itens-iniciais-json').textContent);
    const servicosContainer = document.getElementById('servicos-container');
    const addServicoButton = document.getElementById('add-servico');
    const precoFinalInput = document.getElementById('preco_final');
    const precoFinalManual = document.getElementById('preco_final_manual');
    const sinalInput = document.getElementById('sinal');
    const sinalWarning = document.getElementById('sinal-warning');
    const sinalError = document.getElementById('sinal-error');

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

    const atualizarMensagensSinal = () => {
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
                <button type="button" class="btn btn-outline-danger remover-servico">-</button>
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

    if (itensIniciais.length) {
        itensIniciais.forEach((item) => {
            adicionarLinhaServico(item.servico_id, item.valor, item.quantidade || 1);
        });
    } else {
        adicionarLinhaServico();
    }

    const fmtsinal = new Intl.NumberFormat('pt-BR', {
        style: 'currency',
        currency: 'BRL'
    });

    sinalInput.addEventListener('input', (e) => {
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
        e.target.value = fmtsinal.format(number);
        atualizarMensagensSinal();
    });

    atualizarMensagensSinal();
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH K:\Programming\DrihAh\resources\views/comandas/edit.blade.php ENDPATH**/ ?>