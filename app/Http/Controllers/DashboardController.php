<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Purchase;
use App\Models\Customer;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Total Products
        $totalProducts = Product::count();
        
        // Total Sales (Revenue)
        $totalSales = Sale::sum('total_amount');
        
        // Total Purchases (Cost from suppliers)
        $totalPurchases = Purchase::sum('total_cost');
        
        // ✅ Total Profit (Sum of all sale profits)
        $totalProfit = Sale::sum('profit');
        
        // Low Stock Products
        $lowStockProducts = Product::where('stock_quantity', '<=', 5)->get();
        
        // Today's Sales Count
        $todaySales = Sale::whereDate('sale_date', today())->count();
        
        // Today's Sales Amount
        $todaySalesAmount = Sale::whereDate('sale_date', today())->sum('total_amount');
        
        // Today's Profit
        $todayProfit = Sale::whereDate('sale_date', today())->sum('profit');
        
        // Products Sold Today
        $productsSoldToday = SaleItem::join('sales', 'sale_items.sale_id', '=', 'sales.id')
            ->join('products', 'sale_items.product_id', '=', 'products.id')
            ->whereDate('sales.sale_date', today())
            ->select('sale_items.*', 'products.name as product_name')
            ->get();
        
        // Total Customers
        $totalCustomers = Customer::count();
        
        // Total Suppliers
        $totalSuppliers = Supplier::count();

        return view('dashboard', compact(
            'totalProducts',
            'totalSales',
            'totalPurchases',
            'totalProfit',
            'lowStockProducts',
            'todaySales',
            'todaySalesAmount',
            'todayProfit',
            'productsSoldToday',
            'totalCustomers',
            'totalSuppliers'
        ));
    }
}









