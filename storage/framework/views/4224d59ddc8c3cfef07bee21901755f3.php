<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comanda <?php echo e($comanda->id); ?></title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;

            line-height: 1.4;
            overflow-wrap: break-word;

        }

        #anotacao {
            background-image: url(img/bgimg.jpeg);
            background-size: 780px;
            background-position: center;
            background-repeat: no-repeat;
        }

        .container {
            padding: 5px;
        }

        .main-content {
            background-color: rgba(255, 255, 255, 0.5);
            padding: 0px 30px;
        }

        .row {
            margin: 15px 0px;

        }

        .fw-bold {
            font-weight: bold;
        }

        .final {
            float: right;
        }

        .line {
            border-bottom: 1px outset black;
            display: inline-flex;
        }

        .rows {
            border-bottom: 1px solid black;
            margin-top: 29px;
            width: 90%;
            margin-left: 5%;
            margin-right: 5%;
        }

        .service-row {
            margin-top: 15px;
            position: relative;
        }

        .service-name {
            display: inline-block;
            max-width: 75%;
            font-family: 'Courier New', Courier, monospace;
            overflow-wrap: break-word;
        }

        .service-price {
            float: right;
            font-family: 'Courier New', Courier, monospace;
        }

        #line1 {
            width: 65%;
        }

        #line2 {
            width: auto;
            padding-right: 18px;
        }

        #line3 {
            width: 25%;
        }

        #line4 {
            width: 18%;
        }

        #line5 {
            width: 18%;
            padding-right: 10px;
        }

        #line7 {
            width: 74%;
            padding-right: 1px;
        }

        #pagamentoRow {
            margin: 15px 0px;
        }

        #header {
            width: 100%;
        }

        #footer {
            width: 100%;
            position: fixed;
            bottom: 0;
        }
    </style>

</head>

<body>

    <img src="img/topo.png" alt="header" id="header">
    <div class=" container">


        <div class="main-content">

            <div class="row">
                <span class="fw-bold"> Cliente:
                    <div class="line" id="line1">
                        <?php echo e($comanda->cliente->nome); ?>

                    </div>
                </span>

                <span class="fw-bold "> Data:
                    <div class="line" id="line2">
                        <?php echo e($comanda->created_at->format('d/m/Y')); ?>

                    </div>
                </span>
            </div>


            <div class="row">
                <span class="fw-bold">Contato:
                    <div class="line" id="line3">
                        <?php echo e($comanda->cliente->telefone); ?>

                    </div>
                </span>

                <span class="fw-bold">Valor Total:
                    <div class="line" id="line4">
                        <?php echo e($comanda->preco_final); ?>

                    </div>
                </span>

                <span class="fw-bold"> Sinal:
                    <div class="line" id="line5">
                        <?php echo e($comanda->sinal); ?>

                    </div>
                </span>
            </div>

            <div class="row" id="pagamentoRow">
                <span> <strong>Tipo de pagamento: </strong>
                    <div class="line" id="line7">
                        <?php echo e($comanda->tipo_pagamento); ?>

                    </div>
                </span>
            </div>

        </div>
    </div>
    <div id="anotacao">

        <?php
        $itens = collect($itensPdf ?? []);
        $limiteLinhas = 16;
        $itensNasLinhas = $itens->take($limiteLinhas);
        $linhasRestantes = $limiteLinhas - $itensNasLinhas->count();
        ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $itensNasLinhas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="rows service-row">
            <span class="service-name"><?php echo e($item['nome']); ?> x<?php echo e($item['quantidade']); ?> | Unit: <?php echo e($item['valor_unitario']); ?></span>
            <span class="service-price">Total: <?php echo e($item['valor_total']); ?></span>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($linhasRestantes > 0): ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = range(1,$linhasRestantes); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="rows"></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <div class="rows" style="font-size: 24px; text-align: center;">Mercadorias não retiradas em até 30 dias serão encaminhadas para doação</div>

    </div>
    <img src="img/base.png" alt="base" id="footer">

</body>

</html><?php /**PATH C:\xampp\htdocs\SoftWorkSolutions\v0.2\DrihAh\resources\views/pdf/invoice.blade.php ENDPATH**/ ?>