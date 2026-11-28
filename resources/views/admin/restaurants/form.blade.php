@extends('layouts.public')
@section('title', ($restaurant->exists ? 'Editar restaurante' : 'Criar restaurante').' · Portal de Restaurantes')
@section('content')
    <a href="{{ route('admin.restaurants.index') }}">Gerir restaurantes</a>
    <h1>{{ $restaurant->exists ? 'Editar restaurante' : 'Criar restaurante' }}</h1>
    @if($categories->isEmpty())
        <p class="notice">Crie uma categoria antes de adicionar restaurantes. <a href="{{ route('admin.categories.create') }}">Criar categoria</a></p>
    @else
        <form method="POST" enctype="multipart/form-data" action="{{ $restaurant->exists ? route('admin.restaurants.update', $restaurant) : route('admin.restaurants.store') }}" class="stack editor-form">
            @csrf
            @if($restaurant->exists) @method('PUT') @endif
            <div><label for="name">Nome</label><input id="name" name="name" value="{{ old('name', $restaurant->name) }}" required minlength="3" maxlength="150">@error('name')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div><label for="category_id">Categoria</label><select id="category_id" name="category_id" required><option value="">Escolha uma categoria</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $restaurant->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select>@error('category_id')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div><label for="description">Descrição</label><textarea id="description" name="description" required minlength="20" maxlength="10000" rows="5">{{ old('description', $restaurant->description) }}</textarea>@error('description')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div><label for="address">Morada</label><input id="address" name="address" value="{{ old('address', $restaurant->address) }}" required maxlength="255">@error('address')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div><label for="city">Cidade</label><input id="city" name="city" value="{{ old('city', $restaurant->city) }}" required maxlength="100">@error('city')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div><label for="phone">Telefone (opcional)</label><input id="phone" type="tel" name="phone" value="{{ old('phone', $restaurant->phone) }}" maxlength="30">@error('phone')<p class="field-error">{{ $message }}</p>@enderror</div>
            <div><label for="price_range">Nível de preço</label><select id="price_range" name="price_range" required><option value="">Escolha o nível de preço</option>@for($price = 1; $price <= 4; $price++)<option value="{{ $price }}" @selected(old('price_range', $restaurant->price_range) == $price)>{{ str_repeat('€', $price) }} ({{ $price }} de 4)</option>@endfor</select>@error('price_range')<p class="field-error">{{ $message }}</p>@enderror</div>
            @include('admin.partials.image-field', ['record' => $restaurant])
            <div class="actions"><button>Guardar restaurante</button><a href="{{ route('admin.restaurants.index') }}">Cancelar</a></div>
        </form>
    @endif
@endsection
