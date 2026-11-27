@extends('layouts.public')
@section('title', 'Entrar · Portal de Restaurantes')
@section('content')
    <section class="auth-panel"><h1>Entrar</h1><p>Bem-vindo de volta ao portal.</p>
        <form method="POST" action="{{ route('login') }}" class="stack">
            @csrf
            <div><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" maxlength="255"></div>
            <div><label for="password">Palavra-passe</label><input id="password" type="password" name="password" required autocomplete="current-password"></div>
            <label class="checkbox"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Manter sessão iniciada</label>
            <button>Entrar</button>
        </form>
        <p>Ainda não tem conta? <a href="{{ route('register') }}">Criar conta</a></p>
    </section>
@endsection
