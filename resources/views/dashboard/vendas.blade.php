@extends('layouts.app')

@section('title', 'Minhas Vendas')

@section('content')
    <div class="container-fluid px-4 py-4">
        <h2 class="fw-bold mb-4">Minhas Vendas</h2>

    <!-- RESUMO DE VENDAS -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card p-3 resumo-card">
                <h6>Total de Vendas</h6>
                <h4 class="mb-0 fw-bold">0</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 resumo-card">
                <h6>Faturamento</h6>
                <h4 class="mb-0 fw-bold text-success">R$ 0,00</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 resumo-card">
                <h6>Ticket Médio</h6>
                <h4 class="mb-0 fw-bold">R$ 0,00</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 resumo-card">
                <h6>Produtos Vendidos</h6>
                <h4 class="mb-0 fw-bold text-info">0</h4>
            </div>
        </div>
    </div>

    <!-- GRÁFICO E HISTÓRICO VAZIOS -->
    <div class="row g-4">
        <div class="col-md-12">
            <div class="card p-4 text-center">
                <h3 class="fw-bold mb-4">Nenhuma Venda Registrada</h3>
                <p class="text-muted mb-4">Comece a adicionar produtos ao estoque e realize suas primeiras vendas para ver o histórico aqui.</p>
                <a href="{{ route('produtos.index') }}" class="btn btn-info btn-lg text-white fw-bold me-2">
                    <i class="fas fa-plus-circle me-2"></i>Adicionar Produtos
                </a>
                <a href="#" class="btn btn-outline-info btn-lg">
                    <i class="fas fa-shopping-cart me-2"></i>Nova Venda
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const ctx = document.getElementById('graficoVendas');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'],
                datasets: [{
                    label: 'Vendas (R$)',
                    data: [500, 800, 650, 900, 1200, 1500],
                    borderColor: '#38bdf8',
                    backgroundColor: 'rgba(56, 189, 248, 0.1)',
                    fill: true,
                    borderWidth: 3,
                    tension: 0.4,
                    pointRadius: 4,
                    pointBackgroundColor: '#38bdf8'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        grid: { color: 'rgba(255, 255, 255, 0.05)' },
                        ticks: { color: '#94a3b8' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { color: '#94a3b8' }
                    }
                }
            }
        });
    </script>
@endpush
