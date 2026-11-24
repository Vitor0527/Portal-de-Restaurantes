<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal de Restaurantes')</title>
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ route('home') }}">Portal de Restaurantes</a>
    </header>
    <main id="main-content">@yield('content')</main>
    <footer>Projeto académico · Aplicações Centradas em Redes</footer>
</body>
</html>
