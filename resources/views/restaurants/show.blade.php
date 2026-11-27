@extends('layouts.public')
@section('title', $restaurant->name.' · Portal de Restaurantes')
@section('content')
    <a href="{{ route('restaurants.index') }}">Todos os restaurantes</a>
    <p class="eyebrow"><a href="{{ route('categories.show', $restaurant->category) }}">{{ $restaurant->category->name }}</a> · {{ $restaurant->city }}</p>
    <h1>{{ $restaurant->name }}</h1>
    @if($restaurant->image_url)
        <img class="detail-image" src="{{ $restaurant->image_url }}" alt="{{ $restaurant->name }}">
    @else
        <div class="image-placeholder detail-image">Fotografia ainda não disponível</div>
    @endif
    <div class="detail-body">
        <section><h2>Sobre o restaurante</h2><p>{{ $restaurant->description }}</p></section>
        <section class="notice"><h2>Informações</h2><dl>
            <dt>Morada</dt><dd>{{ $restaurant->address }}, {{ $restaurant->city }}</dd>
            <dt>Telefone</dt><dd>{{ $restaurant->phone ?: 'Não disponível' }}</dd>
            <dt>Nível de preço</dt><dd>{{ str_repeat('€', $restaurant->price_range) }} ({{ $restaurant->price_range }} de 4)</dd>
        </dl></section>
    </div>
@endsection
