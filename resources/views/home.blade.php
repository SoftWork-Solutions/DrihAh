@extends('Layouts.main')

@section('title', 'Home')
@section('content')

<h1>Bem vindo Dev

    @auth
    {{$user->name}}
    <img src="{{ $user->profile_photo_url }}" alt="" height="250px" width="250">
    @endauth

    @guest
    <p>você não está logado</p>
    @endguest

</h1>

<form action="/logout" method="POST">
    @csrf
    <a href="/logout" class="nav-link" onclick="event.preventDefault(); 
                            this.closest('form').submit();">Sair</a>
</form>

<form action="/login" method="GET
                            @csrf
                            <a href="/login" class="nav-link" onclick="event.preventDefault(); 
                            this.closest('form').submit();">entrar</a>
                        </form>
<h6>Ainda nada por aqui</h6>
@endsection