

<?php $__env->startSection('title', 'Home'); ?>
<?php $__env->startSection('content'); ?>


<?php
$user = Auth::user();
?>
<div class="d-flex flex-column align-items-center">

    <h1>Bem vindo(a) à home,

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
        <?php echo e($user->name); ?>

        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </h1>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->guest()): ?>
    <p>você não está logado</p>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="container py-3">
        <div class="row align-items-center g-2">

            <span class="badge bg-warning p-2 fs-5">Pendentes</span>

            <div class="col">
                <div id="comandasScroller" class="horizontal-scroll d-flex gap-3 overflow-auto px-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $comandas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comanda): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($comanda->status == 1): ?>
                    <div class="card border border-black flex-shrink-0" style="width: 18rem; height: auto; min-height: 18rem;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                Comanda id: <?php echo e($comanda->id); ?>

                            </h5>
                            <h5 class="card-title">
                                Cliente: <?php echo e($comanda->cliente->nome); ?>

                            </h5>
                            <span class="badge bg-warning p-2 fs-6">Pendente</span>
                              <p class="card-text">Telefone: <?php echo e($comanda->cliente->telefone); ?></p>
                            <p class="card-text">Criação do Pedido: <?php echo e($comanda->created_at->format('d/m/Y')); ?></p>
                            <p class="card-text">
                                <?php echo e($comanda->descricao ?? 'Não há descrição para essa comanda.'); ?>

                            </p>
                            <a href="comandas?search=<?php echo e($comanda->id); ?>" class="btn btn-primary align-self-end mt-auto">Visualizar comanda id: <?php echo e($comanda->id); ?></a>
                        </div>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>


                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($loop->last && !$comandas->where('status', 1)->count()): ?>
                    <div class="card border border-black flex-shrink-0" style="width: 18rem; height: 18rem;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                Não há comandas do tipo
                            </h5>
                            <span class="badge bg-warning p-2 fs-6">Pendente</span>
                            <p class="card-text">
                                Por enquanto não há comandas finalizadas.
                            </p>
                            <a href="<?php echo e(route('comandas.create')); ?>" class="btn btn-primary align-self-end mt-auto">Criar Comanda</a>
                        </div>
                    </div>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

        </div>
    </div>

    <div class="container py-3">
        <div class="row align-items-center g-2">

            <span class="badge bg-success p-2 fs-5">Finalizado</span>
            <div class="col">
                <div id="comandasScroller" class="horizontal-scroll d-flex gap-3 overflow-auto px-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $comandas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comanda): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($comanda->status == 2): ?>
                    <div class="card border border-black flex-shrink-0" style="width: 18rem; height: auto; min-height: 18rem;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                Comanda id: <?php echo e($comanda->id); ?>

                            </h5>
                            <h5 class="card-title">
                                Cliente: <?php echo e($comanda->cliente->nome); ?>

                            </h5>
                            <span class="badge bg-success p-2 fs-6">Finalizado</span>
                            <p class="card-text">Telefone: <?php echo e($comanda->cliente->telefone); ?></p>
                            <p class="card-text">Criação do Pedido: <?php echo e($comanda->created_at->format('d/m/Y')); ?></p>
                            <p class="card-text">
                                <?php echo e($comanda->descricao ?? 'Não há descrição para essa comanda.'); ?>

                            </p>
                            <a href="comandas?search=<?php echo e($comanda->id); ?>" class="btn btn-primary align-self-end mt-auto">Visualizar comanda id: <?php echo e($comanda->id); ?></a>
                        </div>
                    </div>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($loop->last && !$comandas->where('status', 2)->count()): ?>
                    <div class="card border border-black flex-shrink-0" style="width: 18rem; height: 18rem;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                Não há comandas do tipo
                            </h5>
                            <span class="badge bg-success p-2 fs-6">Finalizado</span>
                            <p class="card-text">
                                Por enquanto não há comandas finalizadas.
                            </p>
                            <a href="<?php echo e(route('comandas.create')); ?>" class="btn btn-primary align-self-end mt-auto">Criar Comanda</a>
                        </div>
                    </div>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

        </div>
    </div>

    <div class="container py-3">
        <div class="row align-items-center g-2">

            <span class="badge bg-info p-2 fs-5">Entregue</span>
            <div class="col">
                <div id="comandasScroller" class="horizontal-scroll d-flex gap-3 overflow-auto px-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__currentLoopData = $comandas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comanda): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($comanda->status == 3): ?>
                    <div class="card border border-black flex-shrink-0" style="width: 18rem; height: auto; min-height: 18rem;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                Comanda id: <?php echo e($comanda->id); ?>

                            </h5>
                            <h5 class="card-title">
                                Cliente: <?php echo e($comanda->cliente->nome); ?>

                            </h5>
                            <span class="badge bg-info p-2 fs-6">Entregue</span>
                            <p class="card-text">Telefone: <?php echo e($comanda->cliente->telefone); ?></p>
                            <p class="card-text">Criação do Pedido: <?php echo e($comanda->created_at->format('d/m/Y')); ?></p>
                            <p class="card-text">
                                <?php echo e($comanda->descricao ?? 'Não há descrição para essa comanda.'); ?>

                            </p>
                            <a href="comandas?search=<?php echo e($comanda->id); ?>" class="btn btn-primary align-self-end mt-auto">Visualizar comanda id: <?php echo e($comanda->id); ?></a>
                        </div>
                    </div>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($loop->last && !$comandas->where('status', 3)->count()): ?>
                    <div class="card border border-black flex-shrink-0" style="width: 18rem; height: 18rem;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">
                                Não há comandas do tipo
                            </h5>
                            <span class="badge bg-info p-2 fs-6">Entregue</span>
                            <p class="card-text">
                                Por enquanto não há comandas finalizadas.
                            </p>
                            <a href="<?php echo e(route('comandas.create')); ?>" class="btn btn-primary align-self-end mt-auto">Criar Comanda</a>
                        </div>
                    </div>

                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>

        </div>
    </div>

    <p >
        Se não encontrou a comanda que busca acima, considere ver se ela não foi cancelada
    </p>
    <button onclick="window.location.href='<?php echo e(route('comandas.canceladas')); ?>'" class="btn btn-danger mb-3 align-self-end w-auto fs-5">Ver Comandas Canceladas</button>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\DrihAh\resources\views/home.blade.php ENDPATH**/ ?>