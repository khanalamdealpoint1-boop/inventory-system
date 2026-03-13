<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    // Sales Export to CSV
    public function exportSales()
    {
        $sales = Sale::with('customer', 'saleItems')->get();
        
        $filename = 'sales_report_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($sales) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, ['ID', 'Date', 'Customer', 'Total Amount', 'Discount', 'Tax', 'Payment Method', 'Status']);
            
            // Data
            foreach ($sales as $sale) {
                fputcsv($file, [
                    $sale->id,
                    $sale->sale_date,
                    $sale->customer ? $sale->customer->name : 'Walk-in',
                    $sale->total_amount,
                    $sale->discount,
                    $sale->tax,
                    $sale->payment_method,
                    $sale->status,
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    // Purchases Export to CSV
    public function exportPurchases()
    {
        $purchases = Purchase::with('supplier', 'purchaseItems')->get();
        
        $filename = 'purchases_report_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($purchases) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, ['ID', 'Date', 'Supplier', 'Total Cost', 'Status']);
            
            // Data
            foreach ($purchases as $purchase) {
                fputcsv($file, [
                    $purchase->id,
                    $purchase->purchase_date,
                    $purchase->supplier ? $purchase->supplier->name : 'N/A',
                    $purchase->total_cost,
                    $purchase->status,
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    // Products Export to CSV
    public function exportProducts()
    {
        $products = Product::all();
        
        $filename = 'products_report_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($products) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, ['ID', 'Name', 'SKU', 'Category', 'Cost Price', 'Sell Price', 'Stock Quantity', 'Min Stock Level']);
            
            // Data
            foreach ($products as $product) {
                fputcsv($file, [
                    $product->id,
                    $product->name,
                    $product->sku,
                    $product->category,
                    $product->cost_price,
                    $product->sell_price,
                    $product->stock_quantity,
                    $product->min_stock_level,
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    // Customers Export to CSV
    public function exportCustomers()
    {
        $customers = Customer::all();
        
        $filename = 'customers_report_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($customers) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, ['ID', 'Name', 'Phone', 'Email', 'Address', 'Credit Limit']);
            
            // Data
            foreach ($customers as $customer) {
                fputcsv($file, [
                    $customer->id,
                    $customer->name,
                    $customer->phone,
                    $customer->email,
                    $customer->address,
                    $customer->credit_limit,
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    // Suppliers Export to CSV
    public function exportSuppliers()
    {
        $suppliers = Supplier::all();
        
        $filename = 'suppliers_report_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($suppliers) {
            $file = fopen('php://output', 'w');
            
            // Headers
            fputcsv($file, ['ID', 'Name', 'Phone', 'Email', 'Address']);
            
            // Data
            foreach ($suppliers as $supplier) {
                fputcsv($file, [
                    $supplier->id,
                    $supplier->name,
                    $supplier->phone,
                    $supplier->email,
                    $supplier->address,
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}