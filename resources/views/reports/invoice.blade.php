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
            background-color: #f5f5f5;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border: 2px solid #0f172a;
        }
        .header {
            text-align: center;
            border-bottom: 3px solid #0f172a;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        .header h1 {
            color: #0f172a;
            font-size: 24px;
            margin-bottom: 5px;
        }
        .header p {
            color: #666;
            font-size: 12px;
        }
        .invoice-number {
            background-color: #0f172a;
            color: white;
            padding: 10px;
            text-align: center;
            margin-bottom: 20px;
            border-radius: 4px;
            font-weight: bold;
            font-size: 14px;
        }
        .company-info {
            margin-bottom: 30px;
            padding: 15px;
            background-color: #f9f9f9;
            border-left: 4px solid #38bdf8;
        }
        .company-info h3 {
            color: #0f172a;
            font-size: 14px;
            margin-bottom: 10px;
            font-weight: bold;
        }
        .company-info p {
            font-size: 12px;
            margin-bottom: 5px;
            color: #555;
        }
        .company-info strong {
            font-weight: bold;
        }
        .section-title {
            background-color: #0f172a;
            color: white;
            padding: 10px 15px;
            font-size: 13px;
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 15px;
            border-radius: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th {
            background-color: #38bdf8;
            color: white;
            padding: 12px;
            text-align: left;
            font-size: 12px;
            font-weight: bold;
        }
        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            font-size: 12px;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-right {
            text-align: right;
        }
        .totals {
            margin-top: 30px;
            padding: 20px;
            background-color: #f0f4f8;
            border-radius: 4px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 13px;
        }
        .total-row.final {
            background-color: #0f172a;
            color: white;
            padding: 10px;
            border-radius: 4px;
            font-weight: bold;
            margin-top: 10px;
        }
        .footer {
            text-align: center;
            border-top: 2px solid #ddd;
            padding-top: 20px;
            margin-top: 30px;
            font-size: 11px;
            color: #999;
        }
        .note {
            background-color: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px;
            margin-top: 20px;
            font-size: 12px;
            color: #92400e;
        }
        .empty-message {
            text-align: center;
            color: #999;
            padding: 30px;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>🧾 {{ $title }}</h1>
            <p>Data: {{ $date }}</p>
        </div>

        <div class="invoice-number">
            NÚMERO: {{ $invoiceNumber }}
        </div>

        <!-- Informações da Empresa -->
        <div class="company-info">
            <h3>INFORMAÇÕES DO ESTABELECIMENTO</h3>
            <p><strong>Razão Social:</strong> {{ $company['name'] }}</p>
            <p><strong>CNPJ:</strong> {{ $company['cnpj'] }}</p>
            <p><strong>Endereço:</strong> {{ $company['address'] }}</p>
            <p><strong>Telefone:</strong> {{ $company['phone'] }}</p>
        </div>

        <!-- Itens da Venda -->
        <div class="section-title">ITENS DA VENDA</div>
        
        @if(count($items) > 0)
            <table>
                <thead>
                    <tr>
                        <th>DESCRIÇÃO</th>
                        <th>QUANTIDADE</th>
                        <th>VALOR UNITÁRIO</th>
                        <th class="text-right">VALOR TOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td>{{ $item['description'] ?? 'Produto' }}</td>
                            <td>{{ $item['quantity'] ?? 0 }}</td>
                            <td>R$ {{ number_format($item['unit_price'] ?? 0, 2, ',', '.') }}</td>
                            <td class="text-right">R$ {{ number_format($item['total'] ?? 0, 2, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="empty-message">
                Nenhum item foi adicionado a esta venda.
            </div>
        @endif

        <!-- Totalizações -->
        <div class="totals">
            <div class="total-row">
                <span>Subtotal:</span>
                <span>R$ {{ number_format($subtotal, 2, ',', '.') }}</span>
            </div>
            <div class="total-row">
                <span>Impostos (ICMS/PIS/COFINS):</span>
                <span>R$ {{ number_format($tax, 2, ',', '.') }}</span>
            </div>
            <div class="total-row final">
                <span>💰 TOTAL:</span>
                <span>R$ {{ number_format($total, 2, ',', '.') }}</span>
            </div>
        </div>

        <!-- Nota Importante -->
        <div class="note">
            ⚠️ <strong>ATENÇÃO:</strong> Este documento é válido como comprovante de venda. Guarde-o como comprovante de compra por 5 anos.
        </div>

        <!-- Rodapé -->
        <div class="footer">
            <p>Emitido por: Gestor X PDV - Sistema de Gestão</p>
            <p>Data: {{ now()->format('d/m/Y H:i:s') }}</p>
            <p>Obrigado por sua compra!</p>
        </div>
    </div>
</body>
</html>
