<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comanda <?php echo e($comanda->id); ?></title>

    <style>
        @page {
            margin: 6px;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            line-height: 1.3;
            font-size: 11px;
            overflow-wrap: break-word;
        }

        .sheet {
            width: 100%;
            overflow: hidden;
        }

        .copy-column {
            float: left;
            width: 49%;
            padding: 0 0.5%;
            box-sizing: border-box;
            font-size: 11px;
            page-break-inside: avoid;
        }

        .copy {
            border: 1px dashed #999;
            padding: 6px;
            page-break-inside: avoid;
        }

        .copy-header,
        .copy-footer {
            width: 100%;
            display: block;
        }

        .container {
            padding: 4px;
        }

        .main-content {
            background-color: rgba(255, 255, 255, 0.5);
            padding: 0 12px;
        }

        .row {
            margin: 10px 0;
        }

        .fw-bold {
            font-weight: bold;
        }

        .line {
            border-bottom: 1px outset black;
            display: inline-block;
        }

        .line-cliente {
            width: 50%;
        }

        .line-data {
            width: 30%;
        }

        .line-contato {
            width: 30%;
        }

        .line-total {
            width: 17%;
        }

        .line-sinal {
            width: 17%;
        }

        .line-pagamento {
            width: 75%;
        }

        .anotacao {
            background-image: url(img/bgimg.jpeg);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            min-height: 390px;
            padding-top: 2px;
        }

        .rows {
            border-bottom: 1px solid black;
            margin-top: 14px;
            width: 94%;
            margin-left: 3%;
            margin-right: 3%;
        }

        .service-row {
            margin-top: 8px;
            position: relative;
            min-height: 16px;
        }

        .service-name {
            display: inline-block;
            max-width: 70%;
            font-family: 'Courier New', Courier, monospace;
            overflow-wrap: break-word;
        }

        .service-price {
            float: right;
            font-family: 'Courier New', Courier, monospace;
        }

        .obs {
            font-size: 14px;
            text-align: center;
            margin-top: 12px;
            border: none;
        }
    </style>

</head>

<body>
    <?php
        $itens = collect($itensPdf ?? []);
        $limiteLinhas = 24;
        $itensNasLinhas = $itens->take($limiteLinhas);
        $linhasRestantes = $limiteLinhas - $itensNasLinhas->count();
    ?>

    <div class="sheet">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php for($via = 1; $via <= 2; $via++): ?>
            <div class="copy-column">
                <div class="copy">
                        <img src="img/topo.png" alt="header" class="copy-header">

                        <div class="container">
                            <div class="main-content">
                                <div class="row">
                                    <span class="fw-bold">Cliente:
                                        <span class="line line-cliente"><?php echo e($comanda->cliente->nome); ?></span>
                                    </span>

                                    <span class="fw-bold"> Data:
                                        <span class="line line-data"><?php echo e($comanda->created_at->format('d/m/Y')); ?></span>
                                    </span>
                                </div>

                                <div class="row">
                                    <span class="fw-bold">Contato:
                                        <span class="line line-contato"><?php echo e($comanda->cliente->telefone); ?></span>
                                    </span>

                                    <span class="fw-bold"> Valor Total:
                                        <span class="line line-total"><?php echo e('R$ ' . number_format((float) $comanda->preco_final, 2, ',', '.')); ?></span>
                                    </span>

                                    <span class="fw-bold"> Sinal:
                                        <span class="line line-sinal"><?php echo e($comanda->sinal !== null ? 'R$ ' . number_format((float) $comanda->sinal, 2, ',', '.') : '-'); ?></span>
                                    </span>
                                </div>

                                <div class="row">
                                    <span><strong>Tipo de pagamento:</strong>
                                        <span class="line line-pagamento"><?php echo e($comanda->tipo_pagamento); ?></span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="anotacao">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $itensNasLinhas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="rows service-row">
                                    <span class="service-name"><?php echo e($item['nome']); ?> x<?php echo e($item['quantidade']); ?> | Unit: <?php echo e($item['valor_unitario']); ?></span>
                                    <span class="service-price">Total: <?php echo e($item['valor_total']); ?></span>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($linhasRestantes > 0): ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = range(1, $linhasRestantes); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="rows"></div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <div class="rows obs">Mercadorias não retiradas em até 30 dias serão encaminhadas para doação</div>
                        </div>

                    <img src="img/base.png" alt="base" class="copy-footer">
                </div>
            </div>
        <?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <div style="clear: both;"></div>
    </div>
</body>

</html><?php /**PATH K:\Programming\DrihAh\resources\views/pdf/invoice.blade.php ENDPATH**/ ?>