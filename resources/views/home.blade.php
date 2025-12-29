@extends('layouts.main')

@section('title', 'Home')
@section('content')


@php
$user = Auth::user();
@endphp

<h1>Bem vindo

    @auth
    {{$user->name}}
    @endauth

    @guest
    <p>você não está logado</p>
    @endguest

    <h6>Ainda nada por aqui</h6>
    @endsection