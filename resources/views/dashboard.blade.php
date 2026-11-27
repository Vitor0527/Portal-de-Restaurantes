@extends('layouts.public')
@section('title', 'A minha conta · Portal de Restaurantes')
@section('content')
    <p class="eyebrow">Área pessoal</p>
    <h1>Olá, {{ auth()->user()->name }}.</h1>
    <section class="notice"><h2>A minha conta</h2><p>{{ auth()->user()->email }}</p><p>Perfil: {{ auth()->user()->is_admin ? 'Administrador' : 'Membro' }}</p>
    <div class="actions"><a class="button" href="{{ route('restaurants.index') }}">Explorar restaurantes</a>@if(auth()->user()->is_admin)<a class="button secondary" href="{{ route('admin.dashboard') }}">Administração</a>@endif</div></section>
@endsection
