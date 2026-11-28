@extends('layouts.public')
@section('title', 'Administração · Portal de Restaurantes')
@section('content')
    <p class="eyebrow">Acesso reservado</p>
    <h1>Administração</h1>
    <section class="notice"><h2>Bem-vindo, {{ auth()->user()->name }}.</h2><p>Esta área está reservada aos administradores do portal.</p><div class="actions"><a class="button" href="{{ route('admin.restaurants.index') }}">Gerir restaurantes</a><a class="button secondary" href="{{ route('admin.categories.index') }}">Gerir categorias</a><a href="{{ route('dashboard') }}">Voltar à minha conta</a></div></section>
@endsection
