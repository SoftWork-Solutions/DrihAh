


<?php $__env->startSection('title', 'Comandas'); ?>

<?php $__env->startSection('content'); ?>
<div class="container mt-5 pt-5">
    <h1 class="mb-4"><?php echo $__env->make('layouts.cabecalho', ['titulo' => 'Lista de Comandas', 'rota' => 'comandas'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></h1>
    <div class="d-flex justify-content-end mb-3">
        <a href="<?php echo e(route('comandas.create')); ?>" class="btn btn-primary">Criar Comanda</a>
    </div>

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Cliente</th>
                <th>Serviço</th>
                <th>Descrição</th>
                <th>Preço Final</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $comandas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comanda): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($comanda->id); ?></td>
                <td><?php echo e($comanda->cliente->nome ?? '-'); ?></td>
                <td><?php echo e($comanda->servico->nome ?? '-'); ?></td>
                <td><?php echo e($comanda->descricao ?? '-'); ?></td>
                <td><?php echo e($comanda->preco_final ?? '-'); ?></td>
                <td><?php echo e($comanda->status); ?></td>
                <td>
                    <a href="<?php echo e(route('comandas.edit', $comanda)); ?>" class="btn btn-sm btn-warning">Editar</a>
                    <form action="<?php echo e(route('comandas.destroy', $comanda)); ?>" method="POST" style="display:inline-block;" onsubmit="return confirm('Remover comanda?');">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button class="btn btn-sm btn-danger">Excluir</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\DrihAh\resources\views/comandas/index.blade.php ENDPATH**/ ?>