@extends('layouts.guest')

@section('title', 'Registre-se')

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

    <!-- CONTAINER DE REGISTRO -->
    <div class="container d-flex justify-content-center align-items-center vh-100">

        <div class="login-card">

            <h2 class="title">Criar Conta</h2>
            <p class="subtitle">Comece a usar o Gestor X agora</p>

            <!-- Mensagens de erro -->
            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    @foreach ($errors->all() as $error)
                        <div style="font-size: 12px; margin-bottom: 5px;">{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="input-group-custom">
                    <label for="name">Nome Completo</label>
                    <input type="text" id="name" name="name" placeholder="Seu nome" value="{{ old('name') }}" required autofocus>
                </div>

                <div class="input-group-custom">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="seu@email.com" value="{{ old('email') }}" required>
                </div>

                <div class="input-group-custom">
                    <label for="password">Senha</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>

                <div class="input-group-custom">
                    <label for="password_confirmation">Confirmar Senha</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-login">Criar Conta</button>

            </form>

            <p class="footer-text" style="margin-top: 20px;">
                Já tem conta? <a href="{{ route('login') }}">Faça login</a>
            </p>

        </div>

    </div>

    <style>
        body {
            overflow: hidden;
        }
    </style>
@endsection
