<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    /**
     * Gerar relatório de lucro em PDF
     */
    public function profitReport()
    {
        // Dados de exemplo - em produção, seria de um banco de dados
        $totalRevenue = 0; // Total de vendas
        $totalCost = 0;    // Custo total (pode ser calculado baseado em estoque)
        $profit = $totalRevenue - $totalCost;
        $products = Product::all();

        // Calcular custo total do estoque
        $stockValue = $products->sum(function($product) {
            return $product->price * $product->quantity;
        });

        $data = [
            'title' => 'Relatório de Lucro - Gestor X',
            'date' => now()->format('d/m/Y'),
            'totalRevenue' => $totalRevenue,
            'totalCost' => $totalCost,
            'profit' => $profit,
            'stockValue' => $stockValue,
            'productCount' => $products->count(),
            'products' => $products,
        ];

        $pdf = Pdf::loadView('reports.profit', $data);
        return $pdf->download('relatorio-lucro-' . now()->format('d-m-Y') . '.pdf');
    }

    /**
     * Gerar nota fiscal de vendas
     */
    public function invoiceReport()
    {
        // Dados de exemplo para nota fiscal
        $data = [
            'title' => 'Nota Fiscal de Venda',
            'invoiceNumber' => sprintf('NF-%05d', 001),
            'date' => now()->format('d/m/Y H:i'),
            'company' => [
                'name' => 'Gestor X PDV',
                'cnpj' => '00.000.000/0001-00',
                'address' => 'Rua Exemplo, 123',
                'phone' => '(11) 9999-9999',
            ],
            'items' => [],
            'subtotal' => 0,
            'tax' => 0,
            'total' => 0,
        ];

        $pdf = Pdf::loadView('reports.invoice', $data);
        return $pdf->download('nota-fiscal-' . now()->format('d-m-Y-His') . '.pdf');
    }
}
