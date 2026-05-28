@extends('layouts.app')

@section('title', 'Módulo Fiscal')

@section('content')
    <div class="container-fluid px-4 py-4">
        <h2 class="mb-4"><i class="fas fa-file-invoice me-2"></i>Módulo Fiscal</h2>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <h5 class="mb-4"><i class="fas fa-file-invoice-dollar me-2"></i>Emitir NF-e Rápida</h5>
                <form>
                    <div class="mb-3">
                        <label class="form-label">CPF/CNPJ do Cliente</label>
                        <input type="text" class="form-control" placeholder="000.000.000-00 ou 00.000.000/0000-00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Selecionar Venda</label>
                        <select class="form-select">
                            <option>Selecionar Última Venda</option>
                            <option>Venda #001 - R$ 120,00</option>
                            <option>Venda #002 - R$ 85,50</option>
                            <option>Venda #003 - R$ 200,00</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Natureza da Operação</label>
                        <select class="form-select">
                            <option selected>Venda</option>
                            <option>Devolução</option>
                            <option>Ajuste</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success w-100 fw-bold py-2">
                        <i class="fas fa-arrow-right me-2"></i> Gerar e Transmitir
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-warning">
                <h5 class="text-warning mb-3"><i class="fas fa-exclamation-triangle me-2"></i>⚠️ Notas Pendentes</h5>
                <p class="text-muted mb-4">Existem 2 vendas sem nota fiscal emitida.</p>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>ID VENDA</th>
                                <th>DATA</th>
                                <th>VALOR</th>
                                <th>AÇÃO</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>#001</td>
                                <td>20/03/2026</td>
                                <td>R$ 120,00</td>
                                <td><button class="btn btn-sm btn-outline-warning">Emitir</button></td>
                            </tr>
                            <tr>
                                <td>#002</td>
                                <td>20/03/2026</td>
                                <td>R$ 85,50</td>
                                <td><button class="btn btn-sm btn-outline-warning">Emitir</button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- HISTÓRICO DE NF-E -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card">
                <div class="p-4 border-bottom border-secondary">
                    <h5 class="mb-0">Histórico de Notas Fiscais Emitidas</h5>
                </div>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>NF-e</th>
                                <th>DATA</th>
                                <th>CLIENTE</th>
                                <th>VALOR</th>
                                <th>STATUS</th>
                                <th class="text-end">AÇÕES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold">123456789</td>
                                <td>18/03/2026</td>
                                <td>João Silva</td>
                                <td>R$ 250,00</td>
                                <td><span class="badge bg-success">Aprovada</span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-info">Visualizar</button>
                                    <button class="btn btn-sm btn-outline-success">Baixar XML</button>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">123456788</td>
                                <td>17/03/2026</td>
                                <td>Maria Souza</td>
                                <td>R$ 180,00</td>
                                <td><span class="badge bg-success">Aprovada</span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-info">Visualizar</button>
                                    <button class="btn btn-sm btn-outline-success">Baixar XML</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
