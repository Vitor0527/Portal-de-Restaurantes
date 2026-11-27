@extends('layouts.public')
@section('title', 'Administração · Portal de Restaurantes')
@section('content')
    <p class="eyebrow">Acesso reservado</p>
    <h1>Administração</h1>
    <section class="notice"><h2>Bem-vindo, {{ auth()->user()->name }}.</h2><p>Esta área está reservada aos administradores do portal.</p><p>A gestão de restaurantes e categorias estará disponível em breve.</p><a href="{{ route('dashboard') }}">Voltar à minha conta</a></section>
@endsection
