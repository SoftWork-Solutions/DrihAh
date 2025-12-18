

<?php $__env->startSection('title', 'Clientes'); ?>

<?php $__env->startSection('content'); ?>

<div class="container mt-5 pt-5">
    <h1 class="mb-4"> <?php echo $__env->make('layouts.cabecalho', ['titulo' => 'Lista de Clientes', 'rota' => 'home'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></h1>
    <div class="d-flex justify-content-end">
        <a href="/clientes/create" style="text-decoration: none;">
            <button type="button" class="btn btn-outline-primary p-2"> Novo Cliente</button>
        </a>
    </div>

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th >ID</th>
                <th class="w-25 ">Nome</th>
                <th class="w-25 ">Telefone</th>
                <th class="">Descrição</th>
                <th class="w-25 ms-3 ">Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($clientes) == 0): ?>
            <tr class="">
                <td colspan="20" class="text-center">Nenhum cliente encontrado.</td>
            </tr>
            <?php else: ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $clientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cliente): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td class="align-middle "><?php echo e($cliente->id); ?></td>
                <td class="align-middle "><?php echo e($cliente->nome); ?></td>
                <td class="align-middle "><?php echo e($cliente->telefone); ?></td>
                <td class="align-middle text-break "><?php echo e($cliente->descricao); ?></td>
                <td class="align-middle ">
                    <a href="/clientes/<?php echo e($cliente->id); ?>/edit" style="text-decoration: none;">
                        <button type="button" class="btn btn-outline-primary p-2">Editar</button>
                    </a>
                    <a href="/clientes/<?php echo e($cliente->id); ?>/delete" style="text-decoration: none;">
                        <button type="button" class="btn btn-outline-danger p-2" onclick="return confirm('Tem certeza que deseja excluir esse cliente?')">Excluir</button>
                    </a>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SoftWorkSolutions\resources\views/clientes/index.blade.php ENDPATH**/ ?>