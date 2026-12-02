<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal de Restaurantes')</title>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ hash_file('sha256', public_path('css/site.css')) }}">
</head>
<body>
    <a class="skip-link" href="#main-content">Saltar para o conteúdo</a>
    <header class="site-header">
        <a class="brand" href="{{ route('home') }}"><svg class="brand-mark" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="12" cy="12" r="5"/><path d="M3 3v6m3-6v6M3 6h3M4.5 9v12M20 3v18m0-18c-3 3-3 8 0 8"/></svg>Portal de Restaurantes</a>
        <nav aria-label="Navegação principal">
            <a href="{{ route('restaurants.index') }}" @if(request()->routeIs('restaurants.*')) aria-current="{{ request()->routeIs('restaurants.index') ? 'page' : 'true' }}" @endif>Restaurantes</a>
            <a href="{{ route('categories.index') }}" @if(request()->routeIs('categories.*')) aria-current="{{ request()->routeIs('categories.index') ? 'page' : 'true' }}" @endif>Categorias</a>
            <a href="{{ route('contact') }}" @if(request()->routeIs('contact')) aria-current="page" @endif>Contactos</a>
            @auth
                <a href="{{ route('dashboard') }}">{{ auth()->user()->name }}</a>
                @if(auth()->user()->is_admin)<a href="{{ route('admin.dashboard') }}">Administração</a>@endif
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="nav-button">Sair</button></form>
            @else
                <a href="{{ route('login') }}">Entrar</a>
                <a class="nav-cta" href="{{ route('register') }}">Criar conta</a>
            @endauth
        </nav>
    </header>
    <main id="main-content">
        @if(session('status'))<p class="notice success" role="status">{{ session('status') }}</p>@endif
        @if(session('warning'))<p class="notice warning" role="alert">{{ session('warning') }}</p>@endif
        @if($errors->any())
            <div class="errors" role="alert"><p>Verifique os seguintes campos:</p><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        @yield('content')
        @if($featuredRestaurant && request()->routeIs('home', 'restaurants.*', 'categories.*', 'contact'))
            <aside class="featured" aria-labelledby="featured-title">
                @if($featuredRestaurant->image_url)<img class="featured-image" src="{{ $featuredRestaurant->image_url }}" alt="" loading="lazy">@endif
                <div class="featured-copy"><p class="eyebrow">Uma sugestão para descobrir</p><h2 id="featured-title">{{ $featuredRestaurant->name }}</h2><p>{{ $featuredRestaurant->category->name }} · {{ $featuredRestaurant->city }}</p></div>
                <a class="button" href="{{ route('restaurants.show', $featuredRestaurant) }}">Conhecer restaurante</a>
            </aside>
        @endif
    </main>
    <footer>Projeto académico · Aplicações Centradas em Redes</footer>
</body>
</html>
