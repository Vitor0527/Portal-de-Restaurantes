@extends('layouts.public')
@section('title', 'Criar conta · Portal de Restaurantes')
@section('content')
    <section class="auth-panel"><h1>Criar conta</h1><p>Junte-se ao Portal de Restaurantes.</p>
        <form method="POST" action="{{ route('register') }}" class="stack">
            @csrf
            <div><label for="name">Nome</label><input id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" minlength="3" maxlength="255"></div>
            <div><label for="email">Email</label><input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" maxlength="255"></div>
            <div><label for="password">Palavra-passe (mínimo de 8 caracteres)</label><input id="password" type="password" name="password" required autocomplete="new-password" minlength="8"></div>
            <div><label for="password_confirmation">Confirmar palavra-passe</label><input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"></div>
            <button>Criar conta</button>
        </form>
        <p>Já tem conta? <a href="{{ route('login') }}">Entrar</a></p>
    </section>
@endsection
