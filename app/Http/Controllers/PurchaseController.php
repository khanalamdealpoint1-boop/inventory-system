<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    // Purchases ki list dikhayein
    public function index()
    {
        $purchases = Purchase::with('supplier', 'purchaseItems')->latest()->get();
        return view('purchases.index', compact('purchases'));
    }

    // Naya Purchase record karein
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'purchase_date' => 'required|date',
            'total_cost' => 'required|numeric',
            'items' => 'required|array',
        ]);

        // Purchase create karein
        $purchase = Purchase::create([
            'supplier_id' => $request->supplier_id,
            'purchase_date' => $request->purchase_date,
            'total_cost' => $request->total_cost,
            'status' => 'completed',
        ]);

        // Purchase Items create karein aur Stock update karein
        foreach ($request->items as $item) {
            $product = Product::findOrFail($item['product_id']);
            
            // Stock barhayein
            $product->increment('stock_quantity', $item['quantity']);

            PurchaseItem::create([
                'purchase_id' => $purchase->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'cost' => $item['cost'],
                'total' => $item['total'],
            ]);
        }

        return redirect()->route('purchases.index')->with('success', 'Purchase recorded successfully!');
    }

    // Purchase delete karein
    public function destroy($id)
    {
        $purchase = Purchase::findOrFail($id);
        
        // Stock wapis kam karein
        foreach ($purchase->purchaseItems as $item) {
            Product::findOrFail($item->product_id)->decrement('stock_quantity', $item->quantity);
        }

        $purchase->delete();

        return redirect()->route('purchases.index')->with('success', 'Purchase deleted successfully!');
    }
}