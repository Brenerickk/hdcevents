<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->get();
        return view('dashboard.produtos', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:Alimentos,Bebidas,Limpeza,Higiene',
            'price' => 'required|numeric|min:0.01',
            'quantity' => 'required|integer|min:0',
        ]);

        Product::create($validated);

        return redirect()->route('produtos.index')->with('success', 'Produto adicionado com sucesso!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        \Log::info('ProductController@update called', [
            'request_method' => $request->method(),
            'request_all' => $request->all(),
            'ajax' => $request->ajax(),
            'id_param' => $id,
            'route_params' => $request->route()->parameters()
        ]);

        $product = Product::findOrFail($id);

        \Log::info('Product found', ['product' => $product->toArray()]);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|in:Alimentos,Bebidas,Limpeza,Higiene',
            'price' => 'required|numeric|min:0.01',
            'quantity' => 'required|integer|min:0',
        ]);

        $product->update($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'product' => $product,
                'message' => 'Produto atualizado com sucesso!'
            ]);
        }

        return redirect()->route('produtos.index')->with('success', 'Produto atualizado com sucesso!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        try {
            $product = Product::findOrFail($id);
            $productName = $product->name;
            $product->delete();

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => "Produto '$productName' deletado com sucesso!"
                ]);
            }

            return redirect()->route('produtos.index')->with('success', "Produto '$productName' deletado com sucesso!");
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Erro ao deletar produto: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->route('produtos.index')->with('error', 'Erro ao deletar produto: ' . $e->getMessage());
        }
    }
}
