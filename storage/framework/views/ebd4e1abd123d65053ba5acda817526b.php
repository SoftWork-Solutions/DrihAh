

<?php $__env->startSection('title', 'Clientes'); ?>

<?php $__env->startSection('content'); ?>

<?php
$formatarTelefone = function ($telefone) {
    $digitos = preg_replace('/\D+/', '', (string) $telefone);

    if (strlen($digitos) === 11) {
        return preg_replace('/(\d{2})(\d{5})(\d{4})/', '($1) $2-$3', $digitos);
    }

    if (strlen($digitos) === 10) {
        return preg_replace('/(\d{2})(\d{4})(\d{4})/', '($1) $2-$3', $digitos);
    }

    return $telefone;
};
?>

<div id="search-container" class="col-md-12 mb-4 mt-5 pt-5">
    <form action="/clientes" method="GET">
        <h1>Busque um Cliente: <?php echo e(request()->get('search')); ?></h1>
        <div class="input-group">
            <input type="text" name="search" id="search" class="form-control form-control-lg " placeholder="Buscar comanda por id, nome do cliente ou telefone..." value="<?php echo e(request()->get('search')); ?>">
            <button type="submit" class="btn btn-primary fs-5">Buscar</button>
        </div>
    </form>
</div>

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
                <th>ID</th>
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
                <td class="align-middle "><?php echo e($formatarTelefone($cliente->telefone)); ?></td>
                <td class="align-middle text-break "><?php echo e($cliente->descricao); ?></td>
                <td class="align-middle ">

                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#comandasModal-<?php echo e($cliente->id); ?>">
                        Exibir Pedidos
                    </button>

                    <a href="/clientes/<?php echo e($cliente->id); ?>/edit" class="btn btn-outline-primary p-2">Editar</a>

                    <button type="button"
                        onclick="if (confirm('Tem certeza que deseja excluir esse cliente?')) { window.location.href='/clientes/<?php echo e($cliente->id); ?>/delete'; }"
                        class="btn btn-outline-danger p-2">Excluir
                    </button>

                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        </tbody>
    </table>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $clientes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cliente): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="modal fade" id="comandasModal-<?php echo e($cliente->id); ?>" tabindex="-1" aria-labelledby="comandasModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="comandasModalLabel">Lista de Comandas do Cliente <?php echo e($cliente->nome); ?> #Id <?php echo e($cliente->id); ?></h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body ">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $comandas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comanda): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($comanda->cliente->id != $cliente->id): ?>
                    <?php continue; ?>
                    <?php else: ?>
                    <div class="p-3 mb-3 bg-info bg-opacity-10 border border-info rounded">
                        <p class="fw-bold">Comanda #Id <?php echo e($comanda->id); ?> || Serviço prestado: <?php echo e($comanda->servico->nome); ?></p>
                        <p class="fw-bold">Id do CLiente: <?php echo e($comanda->cliente->id); ?> || Telefone do Cliente: <?php echo e($formatarTelefone($comanda->cliente->telefone)); ?></p>
                        <p class="fw-bold">Nome do Cliente: <?php echo e($comanda->cliente->nome); ?></p>
                        <p class="fw-bold">Preço Final: <?php echo e($comanda->preco_final); ?> || Sinal pago: <?php echo e($comanda->sinal); ?></p>
                        <p class="fw-bold">Tipo de pagamento: <?php echo e($comanda->tipo_pagamento); ?> || Status:
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php switch($comanda->status):
                            case ('1'): ?>
                            <span class="badge bg-warning p-2 fs-6">Pendente</span>
                            <?php break; ?>
                            <?php case ('2'): ?>
                            <span class="badge bg-success p-2 fs-6">Finalizado</span>
                            <?php break; ?>
                            <?php case ('3'): ?>
                            <span class="badge bg-info p-2 fs-6">Entregue</span>
                            <?php break; ?>
                            <?php case ('4'): ?>
                            <span class="badge bg-danger p-2 fs-6">Cancelado</span>
                            <?php break; ?>
                            <?php default: ?>
                            <span class="badge bg-secondary p-2 fs-6">Desconhecido</span>
                            <?php endswitch; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </p>
                        <p class="fw-bold">Observações: </p>
                        <textarea name="obs" id="obs" style="width: 100%; resize: none;" rows="5" class="text-center" readonly placeholder="--"><?php echo e($comanda->descricao); ?></textarea>
                        <div class="d-flex justify-content-end">
                            <a href="comandas?search=<?php echo e($comanda->id); ?>" class="btn btn-primary align-self-end mt-auto">Visualizar comanda id: <?php echo e($comanda->id); ?></a>

                        </div>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SoftWorkSolutions\v0.2\DrihAh\resources\views/clientes/index.blade.php ENDPATH**/ ?>