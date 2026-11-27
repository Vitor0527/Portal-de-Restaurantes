@extends('layouts.public')
@section('title', 'Restaurantes · Portal de Restaurantes')
@section('content')
    <p class="eyebrow">Encontre um lugar à sua mesa</p>
    <h1>Restaurantes</h1>
    <form method="GET" action="{{ route('restaurants.index') }}" class="filters">
        <div><label for="search">Nome do restaurante</label><input id="search" type="search" name="search" value="{{ request('search') }}" maxlength="150" placeholder="O que procura?"></div>
        <div><label for="category">Tipo de cozinha</label><select id="category" name="category"><option value="">Todas as categorias</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>@endforeach</select></div>
        <div class="actions"><button name="sort" value="asc">Pesquisar A–Z</button><button name="sort" value="desc" class="secondary">Pesquisar Z–A</button><a href="{{ route('restaurants.index') }}">Limpar</a></div>
    </form>
    <p>{{ $restaurants->total() }} restaurante(s) · Ordem {{ request('sort') === 'desc' ? 'Z–A' : 'A–Z' }}</p>
    <div class="grid">
        @forelse($restaurants as $restaurant)
            @include('partials.restaurant-card')
        @empty
            <p class="notice">Não foram encontrados restaurantes. Experimente outra pesquisa.</p>
        @endforelse
    </div>
    {{ $restaurants->links() }}
@endsection
