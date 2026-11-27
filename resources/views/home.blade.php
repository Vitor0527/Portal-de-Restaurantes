@extends('layouts.public')

@section('content')
    <section class="intro" aria-labelledby="page-title">
        <p class="eyebrow">À mesa, começa a descoberta</p>
        <h1 id="page-title">Encontre o seu próximo restaurante.</h1>
        <p>Um espaço para descobrir restaurantes e conhecer diferentes tipos de cozinha.</p>
    </section>
    <section class="notice" aria-labelledby="catalogue-title">
        <h2 id="catalogue-title">Uma cozinha para cada vontade</h2>
        <p>Explore o catálogo, descubra os tipos de cozinha e encontre um restaurante para a sua próxima refeição.</p>
        <div class="actions"><a class="button" href="{{ route('restaurants.index') }}">Explorar restaurantes</a><a class="button secondary" href="{{ route('categories.index') }}">Ver tipos de cozinha</a></div>
    </section>
@endsection
