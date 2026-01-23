<?php
$user = Auth::user();
?>

<nav class="navbar navbar-dark bg-dark" id="navbar">
    <div class="d-flex justify-content-md-start container-fluid">
        <button class="navbar-toggler ms-4 " type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <a class="navbar-brand ms-2 p-2 d-flex flex-row" href="/">
            <img src="/img/logo.png" alt="Logo" width="50" height="50"
                class="d-inline-block align-text-top">
            <p class="m-auto ms-2 fs-5">Driah</p>
        </a>

 
        <!-- LOGIN -->

   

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