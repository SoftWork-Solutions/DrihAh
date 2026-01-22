

<?php $__env->startSection('title', 'Servicos'); ?>

<?php $__env->startSection('content'); ?>

<div class="container mt-5 pt-5">
    <h1 class="mb-4"> <?php echo $__env->make('layouts.cabecalho', ['titulo' => 'Lista de Serviços', 'rota' => 'home'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></h1>
    <div class="d-flex justify-content-end">
        <a href="/servicos/create" style="text-decoration: none;">
            <button type="button" class="btn btn-outline-primary p-2"> Novo serviço</button>
        </a>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Preço</th>
                <th>Tempo Estimado</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($servicos) == 0): ?>
            <tr>
                <td colspan="20" class="text-center">Nenhum serviço encontrado.</td>
            </tr>
            <?php else: ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $servicos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $servico): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td class="align-middle"><?php echo e($servico->id); ?></td>
                <td class="align-middle"><?php echo e($servico->nome); ?></td>
                <td class="align-middle"><?php echo e($servico->preco); ?></td>
                <td class="align-middle"><?php echo e($servico->tempo_estimado); ?></td>
                <td class="align-middle">
                    <button type="button" onclick="window.location.href='/servicos/<?php echo e($servico->id); ?>/edit'" class="btn btn-outline-primary p-2">Editar</button>

                    <button type="button"
                        onclick="if (confirm('Tem certeza que deseja excluir esse serviço?')) { window.location.href='/servicos/<?php echo e($servico->id); ?>/delete'; }"
                        class="btn btn-outline-danger p-2">Excluir
                    </button>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\DrihAh\resources\views/servicos/index.blade.php ENDPATH**/ ?>