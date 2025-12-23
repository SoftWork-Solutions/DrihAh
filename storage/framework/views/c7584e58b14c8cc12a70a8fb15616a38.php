


<?php $__env->startSection('title', 'Criar Comanda'); ?>

<?php $__env->startSection('content'); ?>
<?php echo $__env->make('layouts.erros', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<div class="container mt-5 pt-5">
    <h1 class="mb-4"><?php echo $__env->make('layouts.cabecalho', ['titulo' => 'Criar Comanda', 'rota' => 'comandas'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></h1>

    <form action="<?php echo e(route('comandas.store')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <div class="mb-3">
            <label class="form-label">Cliente</label>
            <select name="cliente_id" class="form-select">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $clientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cliente): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($cliente->id); ?>"><?php echo e($cliente->nome); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Serviço</label>
            <select name="servico_id" class="form-select">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $servicos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $servico): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($servico->id); ?>"><?php echo e($servico->nome); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Descrição</label>
            <textarea name="descricao" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Preço Final</label>
            <input type="text" name="preco_final" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Sinal</label>
            <input type="text" name="sinal" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Tipo Pagamento</label>
            <input type="text" name="tipo_pagamento" class="form-control">
        </div>

        <button class="btn btn-primary">Salvar</button>
    </form>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\DrihAh\resources\views/comandas/create.blade.php ENDPATH**/ ?>