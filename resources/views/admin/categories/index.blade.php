@extends('layouts.public')
@section('title', 'Gerir categorias · Portal de Restaurantes')
@section('content')
    <a href="{{ route('admin.dashboard') }}">Administração</a>
    <div class="page-heading"><h1>Categorias</h1><a class="button" href="{{ route('admin.categories.create') }}">Criar categoria</a></div>
    <div class="management-list">
        @forelse($categories as $category)
            <article class="management-row">
                <div><h2><a href="{{ route('categories.show', $category) }}">{{ $category->name }}</a></h2><p>{{ $category->restaurants_count }} restaurante(s)</p></div>
                <div class="actions"><a class="button secondary" href="{{ route('admin.categories.edit', $category) }}">Editar</a><a class="danger-link" href="{{ route('admin.categories.confirm-delete', $category) }}">Apagar</a></div>
            </article>
        @empty
            <p class="notice">Ainda não existem categorias. Crie a primeira para começar.</p>
        @endforelse
    </div>
    {{ $categories->links() }}
@endsection
