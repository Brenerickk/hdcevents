<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Gestor X</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <!-- App CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <!-- Favicon SVG -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' fill='%230f172a'/><text x='50' y='70' font-size='60' font-weight='bold' text-anchor='middle' fill='%2338bdf8' font-family='Arial, sans-serif'>GX</text></svg>">>
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @stack('styles')
</head>
<body>

    <div class="sidebar">
        <h3><span style="background: linear-gradient(45deg, #38bdf8, #818cf8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">GX</span> <span style="color: #333333; font-weight: 600;">Gestor X</span></h3>

        <a href="{{ route('dashboard') }}" class="@if(Route::is('dashboard')) active @endif">
            <i class="fas fa-chart-pie"></i> Início
        </a>
        <a href="{{ route('produtos.index') }}" class="@if(Route::is('produtos.*')) active @endif">
            <i class="fas fa-box"></i> Produtos
        </a>
        <a href="{{ route('vendas.index') }}" class="@if(Route::is('vendas.*')) active @endif">
            <i class="fas fa-shopping-cart"></i> Vendas
        </a>

        {{-- Relatórios apenas para Admin --}}
        @if(auth()->user() && auth()->user()->role === 'admin')
        <a href="{{ route('relatorio.index') }}" class="@if(Route::is('relatorio.*')) active @endif">
            <i class="fas fa-file-invoice-dollar"></i> Relatórios
        </a>
        @endif

        <div style="margin-top: 100px; padding-bottom: 20px; border-top: 1px solid #dee2e6; padding-top: 20px;">
            <div style="margin-bottom: 15px; font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; font-weight: 600;">
                {{ auth()->user()->name }} <br>
                <span style="font-size: 0.65rem; color: var(--text-soft);">
                    @if(auth()->user()->role === 'admin')
                        👤 Administrador
                    @else
                        👥 Funcionário
                    @endif
                </span>
            </div>
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" style="color: var(--danger)">
                <i class="fas fa-sign-out-alt"></i> Sair
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </div>
    </div>

    <div class="content">
        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Chart.js (para gráficos) -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- AOS (para animações) -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

    <script>
        AOS.init();
    </script>

    @stack('scripts')
</body>
</html>
