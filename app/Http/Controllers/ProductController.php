<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Events\LowStockAlert;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Products ki list dikhayein
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    // Naya Product form dikhayein
    public function create()
    {
        return view('products.create');
    }

    // Naya Product save karein
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku',
            'cost_price' => 'required|numeric',
            'sell_price' => 'required|numeric',
            'stock_quantity' => 'required|integer',
            'min_stock_level' => 'nullable|integer',
        ]);

        $product = Product::create($request->all());

        // Low Stock Check
        if ($product->stock_quantity <= $product->min_stock_level) {
            $lowStockProducts = Product::where('stock_quantity', '<=', $product->min_stock_level)->get();
            LowStockAlert::dispatch($lowStockProducts);
        }

        return redirect()->route('products.index')->with('success', 'Product added successfully!');
    }

    // Product edit karein
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    // Product update karein
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku,' . $id,
            'cost_price' => 'required|numeric',
            'sell_price' => 'required|numeric',
            'stock_quantity' => 'required|integer',
            'min_stock_level' => 'nullable|integer',
        ]);

        $product->update($request->all());

        // Low Stock Check
        if ($product->stock_quantity <= $product->min_stock_level) {
            $lowStockProducts = Product::where('stock_quantity', '<=', $product->min_stock_level)->get();
            LowStockAlert::dispatch($lowStockProducts);
        }

        return redirect()->route('products.index')->with('success', 'Product updated successfully!');
    }

    // Product delete karein
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully!');
    }
}