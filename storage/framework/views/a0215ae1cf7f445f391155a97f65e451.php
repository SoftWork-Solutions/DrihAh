<?php
$user = Auth::user();
?>

<nav class="navbar navbar-dark bg-dark" id="navbar">
    <div class="d-flex justify-content-md-start container-fluid">
        <button class="navbar-toggler ms-4 " type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <a class="navbar-brand ms-2 p-2 d-flex flex-row" href="#">
            <img src="/img/logo.png" alt="Logo" width="50" height="50"
                class="d-inline-block align-text-top">
            <p class="m-auto ms-2 fs-5">Driah</p>
        </a>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if( 1 == 5): ?>

        <div class="ms-auto d-flex flex-row">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
            <form action="/logout" method="POST">
                <?php echo csrf_field(); ?>
                <a href="/logout" class="nav-link text-white m-2 me-3 fs-5" onclick="event.preventDefault(); 
                            this.closest('form').submit();">Sair</a>
            </form>

            <img class="ms-auto rounded" src="<?php echo e($user->profile_photo_url); ?>" alt="user profile" height="50" width="50">
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->guest()): ?>
            <form action="/login" method="GET"
                <?php echo csrf_field(); ?>
                <a href="/login" class="nav-link text-white m-2 me-3 fs-5" onclick="event.preventDefault(); 
                this.closest('form').submit();">Logar</a>
            </form>

            <form action="/register" method="GET"
                <?php echo csrf_field(); ?>
                <a href="/register" class="nav-link text-white m-2 me-4 fs-5" onclick="event.preventDefault(); 
                this.closest('form').submit();">Criar perfil</a>
            </form>

            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="offcanvasDarkNavbar" aria-labelledby="offcanvasDarkNavbarLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="offcanvasDarkNavbarLabel">Viajar por Driah</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="navbar-nav justify-content-start flex-grow-1 pe-3">
                    <li class="nav-item">
                        <a class="nav-link active fs-5" aria-current="page" href="/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active fs-5" aria-current="page" href="<?php echo e(route('servicos.index')); ?>">Serviços</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active fs-5" aria-current="page" href="<?php echo e(route('clientes')); ?>">Clientes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active fs-5" aria-current="page" href="<?php echo e(route('comandas')); ?>">Comandas</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav><?php /**PATH K:\Programming\DrihAh\resources\views/partials/navbar.blade.php ENDPATH**/ ?>