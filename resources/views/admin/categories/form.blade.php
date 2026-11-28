@extends('layouts.public')
@section('title', ($category->exists ? 'Editar categoria' : 'Criar categoria').' · Portal de Restaurantes')
@section('content')
    <a href="{{ route('admin.categories.index') }}">Gerir categorias</a>
    <h1>{{ $category->exists ? 'Editar categoria' : 'Criar categoria' }}</h1>
    <form method="POST" enctype="multipart/form-data" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="stack editor-form">
        @csrf
        @if($category->exists) @method('PUT') @endif
        <div><label for="name">Nome</label><input id="name" name="name" value="{{ old('name', $category->name) }}" required minlength="3" maxlength="100">@error('name')<p class="field-error">{{ $message }}</p>@enderror</div>
        <div><label for="description">Descrição</label><textarea id="description" name="description" required minlength="20" maxlength="10000" rows="5">{{ old('description', $category->description) }}</textarea>@error('description')<p class="field-error">{{ $message }}</p>@enderror</div>
        @include('admin.partials.image-field', ['record' => $category])
        <div class="actions"><button>Guardar categoria</button><a href="{{ route('admin.categories.index') }}">Cancelar</a></div>
    </form>
@endsection
