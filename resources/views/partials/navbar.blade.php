@php
$user = Auth::user();
@endphp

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
       <div class="ms-auto d-flex flex-row">
            @auth
            <form action="/logout" method="POST">
                @csrf
                <a href="/logout" class="nav-link text-white m-2 me-3 fs-5" onclick="event.preventDefault(); 
                            this.closest('form').submit();">Sair</a>
            </form>

            <img class="ms-auto rounded" src="{{ $user->profile_photo_url }}" alt="user profile" height="50" width="50">
            @endauth

            @guest
            <form action="/login" method="GET"
                @csrf
                <a href="/login" class="nav-link text-white m-2 me-3 fs-5" onclick="event.preventDefault(); 
                this.closest('form').submit();">Logar</a>
            </form>

           {{-- <form action="/register" method="GET"
                @csrf
                <a href="/register" class="nav-link text-white m-2 me-4 fs-5" onclick="event.preventDefault(); 
                this.closest('form').submit();">Criar perfil</a>
            </form> --}}

            @endguest
        </div>
   

        <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="offcanvasDarkNavbar" aria-labelledby="offcanvasDarkNavbarLabel">
            <div class="offcanvas-header">
                <h5 class="offcanvas-title" id="offcanvasDarkNavbarLabel">Viajar por Driah</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body">
                <ul class="navbar-nav justify-content-start flex-grow-1 pe-3">
                    @can('ver-os')
                        <li class="nav-item">
                            <a class="nav-link active fs-5" aria-current="page" href="{{ route('home') }}">Home</a>
                        </li>
                    @endcan
                    @can('ver-servicos')
                        <li class="nav-item">
                            <a class="nav-link active fs-5" aria-current="page" href="{{ route('servicos.index') }}">Serviços</a>
                        </li>
                    @endcan
                    @can('ver-clientes')
                        <li class="nav-item">
                            <a class="nav-link active fs-5" aria-current="page" href="{{ route('clientes') }}">Clientes</a>
                        </li>
                    @endcan
                    @can('ver-os')
                        <li class="nav-item">
                            <a class="nav-link active fs-5" aria-current="page" href="{{ route('comandas') }}">Ordens de Serviço</a>
                        </li>
                    @endcan
                    @can('ver-orcamentos')
                        <li class="nav-item">
                            <a class="nav-link active fs-5" aria-current="page" href="{{ route('financeiro.index') }}">Financeiro</a>
                        </li>
                    @endcan
                    <li class="nav-item">
                        <a class="nav-link active fs-5" aria-current="page" href="{{ route('perfil.edit') }}">Meu Perfil</a>
                    </li>
                    @can('ver-usuarios')
                        <li class="nav-item">
                            <a class="nav-link active fs-5" aria-current="page" href="{{ route('admin.index') }}">Administracao</a>
                        </li>
                    @endcan
                    @if($user && $user->hasAnyRole(['admin', 'super-admin']))
                        <li class="nav-item">
                            <a class="nav-link active fs-5" aria-current="page" href="{{ route('admin.historicos.index') }}">Historicos</a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</nav>