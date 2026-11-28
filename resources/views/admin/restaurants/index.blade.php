@extends('layouts.public')
@section('title', 'Gerir restaurantes · Portal de Restaurantes')
@section('content')
    <a href="{{ route('admin.dashboard') }}">Administração</a>
    <div class="page-heading"><h1>Restaurantes</h1><a class="button" href="{{ route('admin.restaurants.create') }}">Criar restaurante</a></div>
    <div class="management-list">
        @forelse($restaurants as $restaurant)
            <article class="management-row">
                <div><h2><a href="{{ route('restaurants.show', $restaurant) }}">{{ $restaurant->name }}</a></h2><p>{{ $restaurant->category->name }} · {{ $restaurant->city }}</p></div>
                <div class="actions"><a class="button secondary" href="{{ route('admin.restaurants.edit', $restaurant) }}">Editar</a><a class="danger-link" href="{{ route('admin.restaurants.confirm-delete', $restaurant) }}">Apagar</a></div>
            </article>
        @empty
            <p class="notice">Ainda não existem restaurantes.</p>
        @endforelse
    </div>
    {{ $restaurants->links() }}
@endsection
