

<?php $__env->startSection('title', 'Comandas'); ?>

<?php $__env->startSection('content'); ?>

<div id="search-container" class="col-md-12 mb-4 mt-5 pt-5">
    <form action="/comandas" method="GET">
        <h1>Busque uma comanda: <?php echo e(request()->get('search')); ?></h1>
        <div class="input-group">
            <input type="text" name="search" id="search" class="form-control" placeholder="Buscar comanda por id, nome do cliente ou serviço..." value="<?php echo e(request()->get('search')); ?>">
            <button type="submit" class="btn btn-primary">Buscar</button>
        </div>
    </form>
</div>

<div class="container mt-5 pt-5">
    <h1 class="mb-4"><?php echo $__env->make('layouts.cabecalho', ['titulo' => 'Lista de Comandas', 'rota' => 'home'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></h1>
    <div class="d-flex justify-content-end mb-3">
        <a href="<?php echo e(route('comandas.create')); ?>" class="btn btn-primary">Criar Comanda</a>
    </div>

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th>#</th>
                <th>Cliente</th>
                <th>Serviço</th>
                <th>Preço Final</th>
                <th>Sinal</th>
                <th>Tipo de pagamento:</th>
                <th>Status</th>
                <th>Descrição</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($comandas) == 0): ?>
            <tr class="">
                <td colspan="20" class="text-center">Nenhuma comanda encontrada.</td>
            </tr>
            <?php else: ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $comandas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comanda): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr class="align-middle">
                <th id="comandaId<?php echo e($comanda->id); ?>"><?php echo e($comanda->id); ?></td>
                <td><?php echo e($comanda->cliente->nome ?? '-'); ?></td>
                <td><?php echo e($comanda->servico->nome ?? '-'); ?></td>
                <td><?php echo e($comanda->preco_final ?? '-'); ?></td>
                <td><?php echo e($comanda->sinal ?? '-'); ?></td>
                <td><?php echo e($comanda->tipo_pagamento ?? '-'); ?></td>
                <td>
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
                </td>
                <td>
                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#descricaoModal-<?php echo e($comanda->id); ?>">
                        Ver Descrição
                    </button>
                </td>
                <td>
                    <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#detalhesModal-<?php echo e($comanda->id); ?>">
                        Detalhes
                    </button>
                    <button type="button" class="btn btn-outline-primary" onclick="window.location.href='/pdf/<?php echo e($comanda->id); ?>'">Exportar</button>
                    <button type="button" onclick="window.location.href='<?php echo e(route('comandas.edit', $comanda->id)); ?>'" class="btn btn-outline-primary p-2">Editar</button>

                    <button type="button"
                        onclick="if (confirm('Tem certeza que deseja excluir essa Comanda?')) { window.location.href='/comandas/<?php echo e($comanda->id); ?>/destroy'; }"
                        class="btn btn-outline-danger p-2">Excluir
                    </button>
                </td>
            </tr>

            <!-- Modal -->
            <div class="modal fade" id="detalhesModal-<?php echo e($comanda->id); ?>" tabindex="-1" aria-labelledby="detalhesModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="detalhesModalLabel">Descrição da Comanda: #<?php echo e($comanda->id); ?></h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="p-3 mb-3 bg-info bg-opacity-10 border border-info rounded">
                                <p class="fw-bold">Comanda #Id <?php echo e($comanda->id); ?> || Serviço prestado: <?php echo e($comanda->servico->nome); ?></p>
                                <p class="fw-bold">Id do CLiente: <?php echo e($comanda->cliente->id); ?> || Telefone do Cliente: <?php echo e($comanda->cliente->telefone); ?></p>
                                <p class="fw-bold">Nome do Cliente: <?php echo e($comanda->cliente->nome); ?></p>
                                <p class="fw-bold">Preço Final: <?php echo e($comanda->preco_final); ?> || Sinal pago: <?php echo e($comanda->sinal); ?></p>
                                <p class="fw-bold">Tipo de pagamento: <?php echo e($comanda->tipo_pagamento); ?> || Status: <?php echo e($comanda->status); ?></p>
                                <p class="fw-bold">Observações: </p>
                                <textarea name="obs" id="obs" style="width: 100%; resize: none;" rows="5" class="text-center rounded" readonly placeholder="--"><?php echo e($comanda->descricao); ?></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="descricaoModal-<?php echo e($comanda->id); ?>" tabindex="-1" aria-labelledby="descricaoModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="descricaoModalLabel">Descrição da Comanda: #<?php echo e($comanda->id); ?></h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($comanda->descricao): ?>
                            <p><?php echo e($comanda->descricao); ?></p>
                            <?php else: ?>
                            <p>Descrição não existe.</p>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary me-auto " data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>


            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\DrihAh\resources\views/comandas/index.blade.php ENDPATH**/ ?>