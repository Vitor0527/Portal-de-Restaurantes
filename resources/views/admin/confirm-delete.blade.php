@extends('layouts.public')
@section('title', 'Confirmar eliminação · Portal de Restaurantes')
@section('content')
    <h1>Apagar {{ $type }}</h1>
    <section class="notice">
        <h2>{{ $record->name }}</h2>
        @if($blocked)
            <p>Esta categoria tem restaurantes associados. Mova ou apague esses restaurantes antes de apagar a categoria.</p>
            <a href="{{ route('admin.restaurants.index') }}">Gerir restaurantes</a>
        @else
            <p>Tem a certeza de que pretende apagar este registo? Esta ação não pode ser desfeita.</p>
            <form method="POST" action="{{ route('admin.'.$resource.'.destroy', $record) }}" class="actions">
                @csrf @method('DELETE')
                <button class="danger">Confirmar eliminação</button>
                <a href="{{ route('admin.'.$resource.'.index') }}">Cancelar</a>
            </form>
        @endif
        @if($blocked)<p><a href="{{ route('admin.'.$resource.'.index') }}">Voltar</a></p>@endif
    </section>
@endsection
