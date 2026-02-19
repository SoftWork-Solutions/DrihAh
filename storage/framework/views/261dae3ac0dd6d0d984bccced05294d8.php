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
            background-image: url(img/bgimg.jpeg);
            background-size: 850px;
            background-position: center;
            background-repeat: no-repeat;
            line-height: 1.4;
            overflow-wrap: break-word;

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
        
        #line1{width: 65%;}
        #line2{width: auto; padding-right: 18px;}
        #line3{width: 25%;}
        #line4{width: 18%;}
        #line5{width: 18%; padding-right: 10px;}
        #line6{width: 81%; padding-right: 3px;}
        #line6 > span{font-family: 'Courier New', Courier, monospace; overflow-wrap: break-word;}
        #line7{width: 74%; padding-right: 1px;}
        #pagamentoRow{margin:15px 0px;}
        
        #header{width: 100%;}
        #footer{ width: 100%; position: fixed; bottom: 0;}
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

            <div class="row">
                <span class=> <strong> Observações: </strong>
                    <div class="line" id="line6">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($comanda->descricao): ?>
                        <span >
                            <?php echo e($comanda->descricao); ?>

                        </span>
                        <?php else: ?>
                        <span> Sem descrição</span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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

    
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = range(1,18); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                <div class="rows"></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    
    <img src="img/base.png" alt="base" id="footer">

</body>

</html><?php /**PATH C:\xampp\htdocs\DrihAh\resources\views/pdf/invoice.blade.php ENDPATH**/ ?>