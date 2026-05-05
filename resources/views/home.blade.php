@extends('layouts.main')

@section('title', 'Home')
@section('content')


@php
$user = Auth::user();
@endphp
<div class="d-flex flex-column align-items-center">

    <h1>Bem vindo(a) à home,

        @auth
        {{$user->name}}
        @endauth
    </h1>

    @guest
    <p>você não está logado</p>
    @endguest

    @can('ver-os')
    <x-os-scroller
        scroller-id="scrollerPendentes"
        :comandas="$comandas->where('status', 1)"
        badge-class="bg-warning"
        label="Pendentes"
        empty-message="Por enquanto não há ordens de serviço pendentes."
    />

    <x-os-scroller
        scroller-id="scrollerFinalizadas"
        :comandas="$comandas->where('status', 2)"
        badge-class="bg-success"
        label="Finalizado"
        empty-message="Por enquanto não há ordens de serviço finalizadas."
    />

    <p>
        Caso não tenha localizado a OS desejada acima, verifique se ela já foi entregue ou se foi cancelada.
    </p>
        <div class="d-flex justify-content-between w-50">
            <a href="{{ route('comandas.entregues') }}" class="btn btn-info mb-3 align-self-start w-auto fs-5 text-white">Ver OS Entregues</a>
            <a href="{{ route('comandas.canceladas') }}" class="btn btn-danger mb-3 align-self-end w-auto fs-5">Ver OS Canceladas</a>

        </div>
    @endcan
@endsection