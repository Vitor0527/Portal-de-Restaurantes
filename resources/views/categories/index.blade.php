@extends('layouts.public')
@section('title', 'Categorias · Portal de Restaurantes')
@section('content')
    <p class="eyebrow">Sabores para todos os gostos</p>
    <h1>Tipos de cozinha</h1>
    <div class="grid">
        @forelse($categories as $category)
            <article class="card">
                @if($category->image_url)<img class="card-image" src="{{ $category->image_url }}" alt="{{ $category->name }}" loading="lazy">@else<div class="image-placeholder">{{ $category->name }}</div>@endif
                <div class="card-body"><h2><a href="{{ route('categories.show', $category) }}">{{ $category->name }}</a></h2><p>{{ $category->description }}</p><p>{{ $category->restaurants_count }} restaurante(s)</p></div>
            </article>
        @empty
            <p class="notice">Ainda não existem categorias disponíveis.</p>
        @endforelse
    </div>
    {{ $categories->links() }}
@endsection
