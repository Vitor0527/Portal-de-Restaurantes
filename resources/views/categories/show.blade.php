@extends('layouts.public')
@section('title', $category->name.' · Portal de Restaurantes')
@section('content')
    <a href="{{ route('categories.index') }}">Todas as categorias</a>
    <h1>Cozinha {{ $category->name }}</h1>
    @if($category->image_url)<img class="detail-image" src="{{ $category->image_url }}" alt="{{ $category->name }}">@else<div class="image-placeholder detail-image">{{ $category->name }}</div>@endif
    <p>{{ $category->description }}</p>
    <h2>Restaurantes desta categoria</h2>
    <div class="grid">
        @forelse($restaurants as $restaurant)
            @include('partials.restaurant-card')
        @empty
            <p class="notice">Ainda não existem restaurantes nesta categoria.</p>
        @endforelse
    </div>
    {{ $restaurants->links() }}
@endsection
