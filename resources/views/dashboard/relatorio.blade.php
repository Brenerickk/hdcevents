@extends('layouts.app')

@section('title', 'Relatórios Financeiros')

@section('content')
    <div class="container-fluid px-4 py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Relatórios & Insights</h2>
            <div class="d-flex gap-2">
                <a href="{{ route('report.profit.pdf') }}" class="btn btn-primary shadow-sm" target="_blank">
                    <i class="fas fa-file-pdf me-2"></i>Lucro (PDF)
                </a>
                <a href="{{ route('report.invoice.pdf') }}" class="btn btn-info text-white shadow-sm" target="_blank">
                    <i class="fas fa-receipt me-2"></i>Nota Fiscal (PDF)
                </a>
            </div>
        </div>

        <!-- CARD DE BOAS VINDAS RELATÓRIOS -->
        <div class="card p-4 text-center mb-4">
            <h3 class="fw-bold mb-3">📊 Gerador de Relatórios</h3>
            <p class="text-muted mb-4">Clique nos botões acima para gerar e baixar relatórios em PDF:</p>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="card p-3">
                        <h5 class="text-info mb-2"><i class="fas fa-chart-bar me-2"></i>Relatório de Lucro</h5>
                        <p class="text-muted small mb-3">Gera um relatório completo com análise de faturamento, custos, lucro e valor do estoque.</p>
                        <a href="{{ route('report.profit.pdf') }}" class="btn btn-info btn-sm text-white" target="_blank">
                            Gerar PDF
                        </a>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card p-3">
                        <h5 class="text-success mb-2"><i class="fas fa-file-invoice me-2"></i>Nota Fiscal</h5>
                        <p class="text-muted small mb-3">Gera uma nota fiscal modelo com as informações da empresa e espaço para itens de venda.</p>
                        <a href="{{ route('report.invoice.pdf') }}" class="btn btn-success btn-sm" target="_blank">
                            Gerar PDF
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- MÉTRICAS ZERADAS -->
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card">
                    <span class="metric-label">Faturamento Mensal</span>
                    <div class="metric-value text-success">R$ 0,00</div>
                    <small class="text-muted"><i class="fas fa-info-circle me-1"></i> Nenhuma venda registrada</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <span class="metric-label">Ticket Médio</span>
                    <div class="metric-value">R$ 0,00</div>
                    <div class="progress mt-2">
                        <div class="progress-bar bg-info" style="width: 0%"></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <span class="metric-label">Lucro Líquido</span>
                    <div class="metric-value text-info">R$ 0,00</div>
                    <small class="text-muted">Margem de 0%</small>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card">
                    <span class="metric-label">Vendas Realizadas</span>
                    <div class="metric-value text-warning">0</div>
                    <small class="text-muted">Média de 0 vendas/dia</small>
                </div>
            </div>
        </div>

        <!-- TABELA DE DESEMPENHO VAZIA -->
        <div class="report-table card p-0 shadow-lg mt-4">
            <div class="p-4 border-bottom border-secondary d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Desempenho por Categoria</h5>
                <select class="form-select bg-dark text-white border-secondary w-25 shadow-none">
                    <option>Últimos 30 dias</option>
                    <option>Últimos 7 dias</option>
                    <option>Hoje</option>
                </select>
            </div>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>CATEGORIA</th>
                            <th>TOTAL VENDIDO</th>
                            <th>REPRESENTATIVIDADE</th>
                            <th>CRESCIMENTO</th>
                            <th class="text-end">AÇÕES</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="fas fa-inbox me-2"></i>Nenhuma venda registrada. Comece a vender para ver dados aqui!
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
@endsection
