@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark px-4 custom-navbar">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">🛒 Gestor X</a>

        <div class="ms-auto">
            <a href="{{ route('home') }}" class="btn btn-outline-light me-2">Voltar</a>
        </div>
    </nav>

    <!-- FUNDO COM EFEITO -->
    <div class="bg-effect"></div>

    <!-- CONTAINER DE LOGIN -->
    <div class="container d-flex justify-content-center align-items-center vh-100">

        <div class="login-card">

            <h2 class="title">Entrar</h2>
            <p class="subtitle">Acesse sua conta para continuar</p>

            <!-- Mensagens de erro -->
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    @foreach ($errors->all() as $error)
                        <div style="font-size: 12px; margin-bottom: 5px;">{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <!-- Mensagem de sucesso -->
            @if (session('status'))
                <div class="alert alert-success" role="alert" style="font-size: 12px;">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="input-group-custom">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="seu@email.com" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="input-group-custom">
                    <label for="password">Senha</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>

                <div class="form-check mb-3" style="display: flex; align-items: center; gap: 8px;">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember" style="margin: 0;">
                    <label class="form-check-label" for="remember" style="color: #000000; font-size: 13px; margin: 0;">
                        Lembrar-me
                    </label>
                </div>

                <button type="submit" class="btn-login">Entrar</button>

            </form>

            <div class="divider">ou</div>

            <a href="{{ route('google.login') }}" class="btn-google" style="display: flex; align-items: center; justify-content: center; text-decoration: none; color: #000000;">
                <i class="fab fa-google me-2"></i> Entrar com Google
            </a>

            <p class="footer-text">
                Não tem conta? <a href="{{ route('register') }}">Cadastre-se</a>
            </p>

        </div>

    </div>

    <style>
        body {
            overflow: hidden;
        }
    </style>
@endsection
