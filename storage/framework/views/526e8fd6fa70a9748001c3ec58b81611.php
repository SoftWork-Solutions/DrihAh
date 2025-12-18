

<?php $__env->startSection('title', 'Home'); ?>
<?php $__env->startSection('content'); ?>

<h1>Bem vindo Dev

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
    <?php echo e($user->name); ?>

    <img src="<?php echo e($user->profile_photo_url); ?>" alt="" height="250px" width="250">
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->guest()): ?>
    <p>você não está logado</p>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

</h1>

<form action="/logout" method="POST">
    <?php echo csrf_field(); ?>
    <a href="/logout" class="nav-link" onclick="event.preventDefault(); 
                            this.closest('form').submit();">Sair</a>
</form>

<form action="/login" method="GET
                            <?php echo csrf_field(); ?>
                            <a href="/login" class="nav-link" onclick="event.preventDefault(); 
                            this.closest('form').submit();">entrar</a>
                        </form>
<h6>Ainda nada por aqui</h6>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('Layouts.main', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Pichau\Desktop\escola\DrihAh\resources\views/home.blade.php ENDPATH**/ ?>