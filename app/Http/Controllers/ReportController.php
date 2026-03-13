<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Purchase;
use App\Models\SaleItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Daily Report
     */
    public function dailyReport(Request $request)
    {
        $date = $request->input('date', now()->toDateString());

        // Get Sales Data
        $sales = Sale::whereDate('sale_date', $date)
            ->with('customer', 'saleItems.product')
            ->get();

        // Get Purchases Data
        $purchases = Purchase::whereDate('purchase_date', $date)
            ->get();

        // ✅ Calculate Net Profit Correctly
        $totalSales = $sales->sum('total_amount');
        $totalPurchases = $purchases->sum('total_cost');
        $netProfit = $sales->sum('profit'); // Use profit column, not Sales - Purchases

        return view('reports.daily', compact(
            'date',
            'sales',
            'purchases',
            'totalSales',
            'totalPurchases',
            'netProfit'
        ));
    }

    /**
     * Monthly Report
     */
    public function monthlyReport(Request $request)
    {
        $month = $request->input('month', now()->month);
        $year = $request->input('year', now()->year);

        $sales = Sale::whereYear('sale_date', $year)
            ->whereMonth('sale_date', $month)
            ->with('customer', 'saleItems.product')
            ->get();

        $purchases = Purchase::whereYear('purchase_date', $year)
            ->whereMonth('purchase_date', $month)
            ->get();

        // ✅ Calculate Net Profit Correctly
        $totalSales = $sales->sum('total_amount');
        $totalPurchases = $purchases->sum('total_cost');
        $netProfit = $sales->sum('profit');

        return view('reports.monthly', compact(
            'month',
            'year',
            'sales',
            'purchases',
            'totalSales',
            'totalPurchases',
            'netProfit'
        ));
    }

    /**
     * Best Selling Products
     */
    public function bestSellingProducts(Request $request)
    {
        $products = SaleItem::with('product')
            ->selectRaw('product_id, SUM(quantity) as total_quantity, SUM(total) as total_sales')
            ->groupBy('product_id')
            ->orderBy('total_quantity', 'desc')
            ->limit(10)
            ->get();

        return view('reports.best-selling', compact('products'));
    }

    /**
     * Stock Report
     */
    public function stockReport(Request $request)
    {
        $lowStock = Product::where('stock_quantity', '<=', 5)
            ->orderBy('stock_quantity', 'asc')
            ->get();

        $outOfStock = Product::where('stock_quantity', 0)
            ->get();

        return view('reports.stock', compact('lowStock', 'outOfStock'));
    }
}