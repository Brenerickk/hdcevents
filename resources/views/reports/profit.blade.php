<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #0f172a;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .header h1 {
            color: #0f172a;
            font-size: 28px;
            margin-bottom: 10px;
        }
        .header p {
            color: #666;
            font-size: 12px;
        }
        .content {
            margin-bottom: 30px;
        }
        .section {
            margin-bottom: 25px;
        }
        .section-title {
            background-color: #0f172a;
            color: white;
            padding: 10px 15px;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        .metrics {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        .metric {
            display: table-cell;
            width: 25%;
            padding: 15px;
            border: 1px solid #ddd;
            text-align: center;
        }
        .metric-label {
            font-size: 12px;
            color: #666;
            font-weight: bold;
            margin-bottom: 8px;
        }
        .metric-value {
            font-size: 22px;
            color: #0f172a;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th {
            background-color: #0f172a;
            color: white;
            padding: 12px;
            text-align: left;
            font-size: 13px;
            font-weight: bold;
        }
        td {
            padding: 10px 12px;
            border-bottom: 1px solid #eee;
            font-size: 12px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .footer {
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 15px;
            font-size: 11px;
            color: #999;
            margin-top: 30px;
        }
        .summary-box {
            background-color: #f0f4f8;
            padding: 20px;
            border-radius: 4px;
            margin-top: 20px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 13px;
        }
        .summary-row.total {
            font-weight: bold;
            border-top: 2px solid #0f172a;
            padding-top: 10px;
            color: #0f172a;
        }
        .summary-label {
            font-weight: 600;
        }
        .summary-value {
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>📊 {{ $title }}</h1>
        <p>Gerado em {{ $date }}</p>
    </div>

    <div class="content">
        <!-- Métricas Principais -->
        <div class="metrics">
            <div class="metric">
                <div class="metric-label">FATURAMENTO</div>
                <div class="metric-value">R$ {{ number_format($totalRevenue, 2, ',', '.') }}</div>
            </div>
            <div class="metric">
                <div class="metric-label">CUSTOS</div>
                <div class="metric-value">R$ {{ number_format($totalCost, 2, ',', '.') }}</div>
            </div>
            <div class="metric">
                <div class="metric-label">LUCRO</div>
                <div class="metric-value" style="color: #22c55e;">R$ {{ number_format($profit, 2, ',', '.') }}</div>
            </div>
            <div class="metric">
                <div class="metric-label">VALOR ESTOQUE</div>
                <div class="metric-value">R$ {{ number_format($stockValue, 2, ',', '.') }}</div>
            </div>
        </div>

        <!-- Resumo Financeiro -->
        <div class="section">
            <div class="section-title">RESUMO FINANCEIRO</div>
            <div class="summary-box">
                <div class="summary-row">
                    <span class="summary-label">Total de Faturamento:</span>
                    <span class="summary-value">R$ {{ number_format($totalRevenue, 2, ',', '.') }}</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Total de Custos:</span>
                    <span class="summary-value">R$ {{ number_format($totalCost, 2, ',', '.') }}</span>
                </div>
                <div class="summary-row total">
                    <span class="summary-label">💰 LUCRO LÍQUIDO:</span>
                    <span class="summary-value">R$ {{ number_format($profit, 2, ',', '.') }}</span>
                </div>
            </div>
        </div>

        <!-- Informações do Estoque -->
        <div class="section">
            <div class="section-title">INFORMAÇÕES DO ESTOQUE</div>
            <table>
                <thead>
                    <tr>
                        <th>PRODUTO</th>
                        <th>CATEGORIA</th>
                        <th>PREÇO UNITÁRIO</th>
                        <th>QUANTIDADE</th>
                        <th>VALOR TOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>{{ $product->name }}</td>
                            <td>{{ $product->category }}</td>
                            <td>R$ {{ number_format($product->price, 2, ',', '.') }}</td>
                            <td>{{ $product->quantity }} unid.</td>
                            <td>R$ {{ number_format($product->price * $product->quantity, 2, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: #999;">Nenhum produto cadastrado</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Estatísticas -->
        <div class="section">
            <div class="section-title">ESTATÍSTICAS</div>
            <div class="summary-box">
                <div class="summary-row">
                    <span class="summary-label">Total de Produtos:</span>
                    <span class="summary-value">{{ $productCount }}</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Valor Total em Estoque:</span>
                    <span class="summary-value">R$ {{ number_format($stockValue, 2, ',', '.') }}</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Margem de Lucro:</span>
                    <span class="summary-value">{{ $totalRevenue > 0 ? number_format(($profit / $totalRevenue) * 100, 2, ',', '.') : '0,00' }}%</span>
                </div>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>Relatório confidencial - Gestor X PDV</p>
        <p>Data de Emissão: {{ $date }}</p>
    </div>
</body>
</html>
