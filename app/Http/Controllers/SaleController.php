<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    /**
     * Display a listing of sales.
     */
    public function index()
    {
        $sales = Sale::with('customer', 'saleItems.product')
            ->latest()
            ->paginate(15);
        
        return view('sales.index', compact('sales'));
    }

    /**
     * Show the form for creating a new sale.
     */
    public function create()
    {
        $customers = Customer::all();
        $products = Product::where('stock_quantity', '>', 0)->get();
        
        return view('sales.create', compact('customers', 'products'));
    }

    /**
     * Store a newly created sale in storage.
     */
    public function store(Request $request)
    {
        // Validate form data
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'sale_date' => 'required|date',
            'total_amount' => 'required|numeric|min:0',
            'discount' => 'required|numeric|min:0',
            'tax' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.total' => 'required|numeric|min:0',
        ]);

        // Start Database Transaction
        DB::beginTransaction();

        try {
            $totalProfit = 0;
            $items = $request->items;

            // Create Sale Record
            $sale = Sale::create([
                'customer_id' => $request->customer_id,
                'sale_date' => $request->sale_date,
                'total_amount' => $request->total_amount,
                'discount' => $request->discount,
                'tax' => $request->tax,
                'payment_method' => $request->payment_method,
                'status' => 'completed',
                'profit' => 0,
            ]);

            // Create Sale Items & Deduct Stock
            foreach ($items as $item) {
                $product = Product::findOrFail($item['product_id']);

                // Check if stock is sufficient
                if ($product->stock_quantity < $item['quantity']) {
                    throw new \Exception("Insufficient stock for {$product->name}. Available: {$product->stock_quantity}, Requested: {$item['quantity']}");
                }

                // Calculate profit for this item
                $itemProfit = ($item['price'] - $product->cost_price) * $item['quantity'];
                $totalProfit += $itemProfit;

                // Create Sale Item
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total' => $item['total'],
                    'cost_price' => $product->cost_price,
                    'profit' => $itemProfit,
                ]);

                // Deduct Stock
                $product->decrement('stock_quantity', $item['quantity']);
            }

            // Update Sale with calculated profit
            $sale->update(['profit' => $totalProfit]);

            // Commit Transaction
            DB::commit();

            return redirect()->route('sales.index')
                ->with('success', 'Sale recorded successfully!');

        } catch (\Exception $e) {
            // Rollback on Error
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Display the specified sale.
     */
    public function show($id)
    {
        $sale = Sale::with('customer', 'saleItems.product')->findOrFail($id);
        return view('sales.show', compact('sale'));
    }

    /**
     * Show the form for editing the specified sale.
     */
    public function edit($id)
    {
        $sale = Sale::findOrFail($id);
        $customers = Customer::all();
        $products = Product::where('stock_quantity', '>', 0)->get();
        
        return view('sales.edit', compact('sale', 'customers', 'products'));
    }

    /**
     * Update the specified sale in storage.
     */
    public function update(Request $request, $id)
    {
        $sale = Sale::findOrFail($id);

        $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'sale_date' => 'required|date',
            'total_amount' => 'required|numeric|min:0',
            'discount' => 'required|numeric|min:0',
            'tax' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
        ]);

        DB::beginTransaction();

        try {
            // Return stock from old items
            foreach ($sale->saleItems as $oldItem) {
                Product::findOrFail($oldItem->product_id)
                    ->increment('stock_quantity', $oldItem->quantity);
            }

            // Delete old sale items
            $sale->saleItems()->delete();

            // Update sale
            $sale->update([
                'customer_id' => $request->customer_id,
                'sale_date' => $request->sale_date,
                'total_amount' => $request->total_amount,
                'discount' => $request->discount,
                'tax' => $request->tax,
                'payment_method' => $request->payment_method,
            ]);

            // Create new sale items (if items are provided)
            if ($request->has('items')) {
                $totalProfit = 0;
                foreach ($request->items as $item) {
                    $product = Product::findOrFail($item['product_id']);

                    if ($product->stock_quantity < $item['quantity']) {
                        throw new \Exception("Insufficient stock for {$product->name}");
                    }

                    $itemProfit = ($item['price'] - $product->cost_price) * $item['quantity'];
                    $totalProfit += $itemProfit;

                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'price' => $item['price'],
                        'total' => $item['total'],
                        'cost_price' => $product->cost_price,
                        'profit' => $itemProfit,
                    ]);

                    $product->decrement('stock_quantity', $item['quantity']);
                }

                $sale->update(['profit' => $totalProfit]);
            }

            DB::commit();

            return redirect()->route('sales.index')
                ->with('success', 'Sale updated successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Remove the specified sale from storage.
     */
    public function destroy($id)
    {
        $sale = Sale::findOrFail($id);

        DB::beginTransaction();

        try {
            // Return stock to products
            foreach ($sale->saleItems as $item) {
                Product::findOrFail($item->product_id)
                    ->increment('stock_quantity', $item->quantity);
            }

            // Delete sale items
            $sale->saleItems()->delete();

            // Delete sale
            $sale->delete();

            DB::commit();

            return redirect()->route('sales.index')
                ->with('success', 'Sale deleted successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->with('error', $e->getMessage());
        }
    }

    /**
     * Display invoice for the specified sale.
     */
    public function invoice($id)
    {
        $sale = Sale::with('customer', 'saleItems.product')->findOrFail($id);
        return view('sales.invoice', compact('sale'));
    }

    /**
     * Get today's sales data (for AJAX or API)
     */
    public function getTodaySales()
    {
        $todaySales = Sale::whereDate('sale_date', today())
            ->with('saleItems.product')
            ->get();

        $todaySalesCount = $todaySales->count();
        $todaySalesAmount = $todaySales->sum('total_amount');
        $todayProfit = $todaySales->sum('profit');

        return response()->json([
            'success' => true,
            'data' => [
                'count' => $todaySalesCount,
                'amount' => $todaySalesAmount,
                'profit' => $todayProfit,
                'sales' => $todaySales,
            ]
        ]);
    }
}