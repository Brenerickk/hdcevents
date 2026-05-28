@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="container-fluid px-4 py-4">
        <div>
            <h2 class="fw-bold mb-0">Visão Geral</h2>
            <p class="text-white small">Bem-vindo de volta ao seu painel de controle.</p>
        </div>

        <div class="d-flex gap-3">
            <input class="form-control search-input" placeholder="🔍 Pesquisar...">
            <button class="btn btn-info text-white fw-bold"><i class="fas fa-plus me-2"></i>Novo</button>
        </div>
    </div>

    <!-- CARDS DE RESUMO -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card dashboard-card">
                <div class="d-flex justify-content-between">
                    <h5>Vendas do Mês</h5>
                    <i class="fas fa-dollar-sign text-success"></i>
                </div>
                <h3>R$ 0,00</h3>
                <span class="text-muted small fw-bold"><i class="fas fa-info-circle"></i> Nenhuma venda registrada</span>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card dashboard-card">
                <div class="d-flex justify-content-between">
                    <h5>Estoque Total</h5>
                    <i class="fas fa-box-open text-info"></i>
                </div>
                <h3>0 <small class="fs-6 text-muted">unid.</small></h3>
                <span class="text-muted small fw-bold"><i class="fas fa-info-circle"></i> Adicione produtos ao estoque</span>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card dashboard-card">
                <div class="d-flex justify-content-between">
                    <h5>Clientes Ativos</h5>
                    <i class="fas fa-users text-primary"></i>
                </div>
                <h3>0</h3>
                <span class="text-muted small fw-bold"><i class="fas fa-info-circle"></i> Realize vendas para ativar clientes</span>
            </div>
        </div>
    </div>

    <!-- GESTÃO DE INVENTÁRIO - LINKS RÁPIDOS -->
    <div class="card p-4 text-center">
        <h3 class="fw-bold mb-4">Comece Adicionando Produtos</h3>
        <p class="text-muted mb-4">O estoque está vazio. Acesse a seção de produtos para começar a gerenciar seu inventário.</p>
        <a href="{{ route('produtos.index') }}" class="btn btn-info btn-lg text-white fw-bold">
            <i class="fas fa-plus-circle me-2"></i>Ir para Produtos
        </a>
    </div>
@endsection
