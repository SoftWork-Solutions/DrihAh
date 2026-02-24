

<?php $__env->startSection('title', 'Servicos'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $sortAtual = $sort ?? request('sort', 'id');
    $directionAtual = $direction ?? request('direction', 'desc');

    $sortUrl = function (string $coluna) use ($sortAtual, $directionAtual) {
        $novaDirection = ($sortAtual === $coluna && $directionAtual === 'asc') ? 'desc' : 'asc';
        return request()->fullUrlWithQuery(['sort' => $coluna, 'direction' => $novaDirection, 'page' => 1]);
    };

    $sortIcon = function (string $coluna) use ($sortAtual, $directionAtual) {
        if ($sortAtual !== $coluna) {
            return '';
        }

        return $directionAtual === 'asc' ? ' ↑' : ' ↓';
    };
?>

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
                <th><a href="<?php echo e($sortUrl('id')); ?>" class="text-decoration-none text-dark">ID<?php echo e($sortIcon('id')); ?></a></th>
                <th><a href="<?php echo e($sortUrl('nome')); ?>" class="text-decoration-none text-dark">Nome<?php echo e($sortIcon('nome')); ?></a></th>
                <th><a href="<?php echo e($sortUrl('preco')); ?>" class="text-decoration-none text-dark">Preço<?php echo e($sortIcon('preco')); ?></a></th>
                <th><a href="<?php echo e($sortUrl('tempo_estimado')); ?>" class="text-decoration-none text-dark">Tempo Estimado<?php echo e($sortIcon('tempo_estimado')); ?></a></th>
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
                <td class="align-middle"><?php echo e('R$ ' . number_format((float) $servico->preco, 2, ',', '.')); ?></td>
                <td class="align-middle"><?php echo e($servico->tempo_estimado); ?></td>
                <td class="align-middle">
                    <a href="/servicos/<?php echo e($servico->id); ?>/edit" class="btn btn-outline-primary p-2">Editar</a>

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

    <div class="mt-3 d-flex justify-content-center">
        <?php echo e($servicos->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SoftWorkSolutions\v0.2\DrihAh\resources\views/servicos/index.blade.php ENDPATH**/ ?>