@extends('layouts.public')

@section('content')
    <section class="intro" aria-labelledby="page-title">
        <p class="eyebrow">À mesa, começa a descoberta</p>
        <h1 id="page-title">Encontre o seu próximo restaurante.</h1>
        <p>Um espaço para descobrir restaurantes e conhecer diferentes tipos de cozinha.</p>
        <div class="actions"><a class="button" href="{{ route('restaurants.index') }}">Explorar restaurantes <span aria-hidden="true">↗</span></a><a class="button secondary" href="{{ route('categories.index') }}">Ver tipos de cozinha</a></div>
    </section>
    <section class="notice catalogue-intro" aria-labelledby="catalogue-title">
        <div><h2 id="catalogue-title">Uma cozinha para cada vontade</h2>
        <p>Da cozinha portuguesa aos sabores de outros lugares. Escolha o que lhe apetece e descubra a sua próxima mesa.</p></div>
        <a href="{{ route('categories.index') }}">Descobrir categorias <span aria-hidden="true">→</span></a>
    </section>
@endsection
