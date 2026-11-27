@extends('layouts.public')
@section('title', 'Contactos · Portal de Restaurantes')
@section('content')
    <p class="eyebrow">Sobre o portal</p>
    <h1>Contactos</h1>
    <section class="notice"><h2>Portal de Restaurantes</h2><p>Um projeto académico de Aplicações Centradas em Redes para descobrir restaurantes e conhecer diferentes tipos de cozinha.</p><p>Para contactar um restaurante, consulte o telefone e a morada na respetiva página.</p><p>Os restaurantes apresentados nos dados de exemplo são fictícios.</p><a href="{{ route('restaurants.index') }}">Consultar restaurantes</a></section>
@endsection
