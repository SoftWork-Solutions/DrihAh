

<?php $__env->startSection('title', 'Ordens de Serviço'); ?>

<?php $__env->startSection('content'); ?>

<?php
    $sortAtual = $sort ?? request('sort', 'created_at');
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

<div id="search-container" class="col-md-12 mb-4 mt-5 pt-5">
    <form action="/comandas" method="GET">
        <h1>Busque uma ordem de serviço: <?php echo e(request()->get('search')); ?></h1>
        <div class="input-group">
            <input type="text" name="search" id="search" class="form-control" placeholder="Buscar OS por id, nome ou telefone do cliente ou serviço..." value="<?php echo e(request()->get('search')); ?>">
            <button type="submit" class="btn btn-primary">Buscar</button>
        </div>
    </form>
</div>

<div class="container mt-5 pt-5">
    <h1 class="mb-4"><?php echo $__env->make('layouts.cabecalho', ['titulo' => 'Lista de Ordens de Serviço', 'rota' => 'home'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></h1>
    <div class="d-flex justify-content-end mb-3">
        <a href="<?php echo e(route('comandas.create')); ?>" class="btn btn-primary">Criar Ordem de Serviço</a>
    </div>

    <table class="table table-striped table-hover">
        <thead>
            <tr>
                <th><a href="<?php echo e($sortUrl('id')); ?>" class="text-decoration-none text-dark">#<?php echo e($sortIcon('id')); ?></a></th>
                <th><a href="<?php echo e($sortUrl('cliente')); ?>" class="text-decoration-none text-dark">Cliente<?php echo e($sortIcon('cliente')); ?></a></th>
                <th>Serviço</th>
                <th><a href="<?php echo e($sortUrl('preco_final')); ?>" class="text-decoration-none text-dark">Preço Final<?php echo e($sortIcon('preco_final')); ?></a></th>
                <th><a href="<?php echo e($sortUrl('sinal')); ?>" class="text-decoration-none text-dark">Sinal<?php echo e($sortIcon('sinal')); ?></a></th>
                <th><a href="<?php echo e($sortUrl('tipo_pagamento')); ?>" class="text-decoration-none text-dark">Tipo de pagamento<?php echo e($sortIcon('tipo_pagamento')); ?></a>:</th>
                <th><a href="<?php echo e($sortUrl('status')); ?>" class="text-decoration-none text-dark">Status<?php echo e($sortIcon('status')); ?></a></th>
                <th>Descrição</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($comandas) == 0): ?>
            <tr class="">
                <td colspan="20" class="text-center">Nenhuma OS encontrada.</td>
            </tr>
            <?php else: ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $comandas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comanda): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr class="align-middle">
                <th id="comandaId<?php echo e($comanda->id); ?>"><?php echo e($comanda->id); ?></th>
                <td><?php echo e($comanda->cliente->nome ?? '-'); ?></td>
                <td>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($comanda->itens && $comanda->itens->count()): ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($comanda->itens->count() > 1): ?>
                    <?php echo e($comanda->itens->count()); ?> serviços
                    <?php else: ?>
                    <?php echo e($comanda->itens->first()->nome_servico); ?>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php else: ?>
                    <?php echo e($comanda->servico->nome ?? '-'); ?>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </td>
                <td><?php echo e($comanda->preco_final !== null ? 'R$ ' . number_format((float) $comanda->preco_final, 2, ',', '.') : '-'); ?></td>
                <td><?php echo e($comanda->sinal !== null ? 'R$ ' . number_format((float) $comanda->sinal, 2, ',', '.') : '-'); ?></td>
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
                    <a href="/pdf/<?php echo e($comanda->id); ?>" class="btn btn-outline-primary">Exportar</a>
                    <a href="<?php echo e(route('comandas.edit', $comanda->id)); ?>" class="btn btn-outline-primary p-2">Editar</a>

                  

                </td>
            </tr>

            <!-- Modal -->
            <div class="modal fade" id="detalhesModal-<?php echo e($comanda->id); ?>" tabindex="-1" aria-labelledby="detalhesModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="detalhesModalLabel">Descrição da Ordem de Serviço: #<?php echo e($comanda->id); ?></h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="p-3 mb-3 bg-info bg-opacity-10 border border-info rounded">
                                <p class="fw-bold">Ordem de Serviço #Id <?php echo e($comanda->id); ?></p>
                                <p class="fw-bold">Id do CLiente: <?php echo e($comanda->cliente->id); ?> || Telefone do Cliente: <?php echo e($comanda->cliente->telefone); ?></p>
                                <p class="fw-bold">Nome do Cliente: <?php echo e($comanda->cliente->nome); ?></p>
                                <p class="fw-bold">Preço Final: <?php echo e($comanda->preco_final !== null ? 'R$ ' . number_format((float) $comanda->preco_final, 2, ',', '.') : '-'); ?> || Sinal pago: <?php echo e($comanda->sinal !== null ? 'R$ ' . number_format((float) $comanda->sinal, 2, ',', '.') : '-'); ?></p>
                                <p class="fw-bold">Tipo de pagamento: <?php echo e($comanda->tipo_pagamento); ?> || Status: <?php echo e($comanda->status); ?></p>
                                <p class="fw-bold mb-1">Serviços:</p>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($comanda->itens && $comanda->itens->count()): ?>
                                <ul>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $comanda->itens; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($item->nome_servico); ?> x<?php echo e($item->quantidade ?? 1); ?> — <?php echo e($item->valor); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </ul>
                                <p class="fw-bold">Total de itens para produzir: <?php echo e($comanda->itens->sum('quantidade')); ?></p>
                                <?php else: ?>
                                <p><?php echo e($comanda->servico->nome ?? '-'); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
                            <h1 class="modal-title fs-5" id="descricaoModalLabel">Descrição da ordem de serviço: #<?php echo e($comanda->id); ?></h1>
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

    <div class="mt-3 d-flex justify-content-center">
        <?php echo e($comandas->links()); ?>

    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\SoftWorkSolutions\v0.2\DrihAh\resources\views/comandas/index.blade.php ENDPATH**/ ?>