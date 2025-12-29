@php
$user = Auth::user();
@endphp

<nav class="navbar navbar-dark bg-dark" id="navbar">
    <div class="d-flex justify-content-md-start container-fluid">
        <button class="navbar-toggler ms-4 " type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasDarkNavbar" aria-controls="offcanvasDarkNavbar" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <a class="navbar-brand ms-2 p-2" href="#">
            <img src="/img/image.png" alt="Logo" width="30" height="30"
                class="d-inline-block align-text-top">
            Driah
        </a>

        <div class="ms-auto d-flex flex-row">
            @auth
            <form action="/logout" method="POST">
                @csrf
                <a href="/logout" class="nav-link text-white m-2 me-3" onclick="event.preventDefault(); 
                            this.closest('form').submit();">Sair</a>
            </form>

            <img class="ms-auto rounded" src="{{ $user->profile_photo_url }}" alt="user profile" height="40" width="40">
            @endauth

            @guest
            <form action="/login" method="GET"
                @csrf
                <a href="/login" class="nav-link text-white m-2 me-3" onclick="event.preventDefault(); 
                this.closest('form').submit();">Logar</a>
            </form>

            <form action="/register" method="GET"
                @csrf
                <a href="/register" class="nav-link text-white m-2 me-4" onclick="event.preventDefault(); 
                this.closest('form').submit();">Criar perfil</a>
            </form>

            @endguest
        </div>


        <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="offcanvasDarkNavbar" aria-labelledby="offcanvasDarkNavbarLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="offcanvasDarkNavbarLabel">Viajar por Driah</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="navbar-nav justify-content-start flex-grow-1 pe-3">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="/">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ route('servicos.index') }}">Serviços</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ route('clientes') }}">Clientes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="{{ route('comandas') }}">Comandas</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Dropdown
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark">
                            <li><a class="dropdown-item" href="#">Action</a></li>
                            <li><a class="dropdown-item" href="#">Another action</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#">Something else here</a></li>
                        </ul>
                    </li>
                </ul>
                <form class="d-flex mt-3" role="search">
                    <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                    <button class="btn btn-success" type="submit">Search</button>
                </form>
            </div>
        </div>
    </div>
</nav>