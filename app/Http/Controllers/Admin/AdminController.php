<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\Purchase;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Display admin dashboard with charts and statistics
     */
    public function dashboard()
    {
        // Get current date range
        $today = now()->startOfDay();
        $weekAgo = now()->startOfDay()->subDays(7);
        $monthAgo = now()->startOfDay()->subDays(30);

        // Statistics
        $totalUsers = User::count();
        $totalSales = Sale::sum('total_amount');
        $totalProfit = Sale::sum('profit');
        $totalPurchases = Purchase::sum('total_cost');
        $lowStockCount = Product::where('stock_quantity', '<=', 5)->count();
        $totalProducts = Product::count();
        $totalCustomers = Customer::count();
        $totalSuppliers = Supplier::count();
        $totalSalesCount = Sale::count();

        // Today's Statistics
        $todaySales = Sale::whereDate('sale_date', today())->count();
        $todaySalesAmount = Sale::whereDate('sale_date', today())->sum('total_amount');
        $todayProfit = Sale::whereDate('sale_date', today())->sum('profit');

        // Last 7 Days Sales Data for Chart
        $salesData = Sale::whereBetween('sale_date', [$weekAgo, $today])
            ->selectRaw('DATE(sale_date) as date, SUM(total_amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Last 7 Days Profit Data for Chart
        $profitData = Sale::whereBetween('sale_date', [$weekAgo, $today])
            ->selectRaw('DATE(sale_date) as date, SUM(profit) as profit')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Top Selling Products
        $topProducts = SaleItem::with('product')
            ->selectRaw('product_id, SUM(quantity) as total_quantity, SUM(total) as total_sales')
            ->groupBy('product_id')
            ->orderBy('total_quantity', 'desc')
            ->limit(5)
            ->get();

        // Recent Sales
        $recentSales = Sale::with('customer', 'saleItems.product')
            ->latest()
            ->take(10)
            ->get();

        // Recent Users
        $recentUsers = User::with('role')
            ->latest()
            ->take(5)
            ->get();

        // Low Stock Products
        $lowStockProducts = Product::where('stock_quantity', '<=', 5)
            ->orderBy('stock_quantity', 'asc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalSales',
            'totalProfit',
            'totalPurchases',
            'lowStockCount',
            'totalProducts',
            'totalCustomers',
            'totalSuppliers',
            'totalSalesCount',
            'todaySales',
            'todaySalesAmount',
            'todayProfit',
            'salesData',
            'profitData',
            'topProducts',
            'recentSales',
            'recentUsers',
            'lowStockProducts'
        ));
    }

    /**
     * Display user list
     */
    public function users()
    {
        $users = User::with('role')
            ->latest()
            ->paginate(15);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show create user form
     */
    public function usersCreate()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store new user
     */
    public function usersStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => $validated['role_id'],
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully!');
    }

    /**
     * Show edit user form
     */
    public function usersEdit($id)
    {
        $user = User::findOrFail($id);
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update user
     */
    public function usersUpdate(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:8|confirmed',
            'role_id' => 'required|exists:roles,id',
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'] ? Hash::make($validated['password']) : $user->password,
            'role_id' => $validated['role_id'],
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully!');
    }

    /**
     * Delete user
     */
    public function usersDestroy($id)
    {
        $user = User::findOrFail($id);

        // Prevent deleting the current user
        if ($user->id === Auth::id()) {
            return back()->with('error', 'You cannot delete your own account!');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully!');
    }

    /**
     * Display system reports
     */
    public function reports()
    {
        $startDate = request('start_date', now()->startOfMonth()->toDateString());
        $endDate = request('end_date', now()->endOfMonth()->toDateString());

        $reportData = [
            'totalSales' => Sale::whereBetween('sale_date', [$startDate, $endDate])->sum('total_amount'),
            'totalProfit' => Sale::whereBetween('sale_date', [$startDate, $endDate])->sum('profit'),
            'totalPurchases' => Purchase::whereBetween('purchase_date', [$startDate, $endDate])->sum('total_cost'),
            'totalTransactions' => Sale::whereBetween('sale_date', [$startDate, $endDate])->count(),
            'lowStockItems' => Product::where('stock_quantity', '<=', 5)->count(),
            'totalProducts' => Product::count(),
            'totalCustomers' => Customer::count(),
            'totalSuppliers' => Supplier::count(),
        ];

        return view('admin.reports.index', compact('reportData', 'startDate', 'endDate'));
    }

    /**
     * Display system settings
     */
    public function settings()
    {
        return view('admin.settings.index');
    }

    /**
     * Update system settings
     */
    public function settingsUpdate(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'nullable|string|max:255',
            'company_email' => 'nullable|email',
            'company_phone' => 'nullable|string|max:20',
            'company_address' => 'nullable|string|max:500',
        ]);

        // Save settings to database or config
        // This is a placeholder - implement your own settings storage

        return back()->with('success', 'Settings updated successfully!');
    }

    /**
     * Display system logs
     */
    public function logs()
    {
        $logFile = storage_path('logs/laravel.log');

        if (!file_exists($logFile)) {
            return back()->with('error', 'Log file not found!');
        }

        $logs = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $logs = array_slice($logs, -100); // Get last 100 lines

        return view('admin.logs.index', compact('logs'));
    }

    /**
     * Export sales data
     */
    public function exportSales(Request $request)
    {
        $sales = Sale::with('customer', 'saleItems.product')
            ->whereBetween('sale_date', [$request->start_date, $request->end_date])
            ->get();

        $filename = 'sales_report_' . now()->format('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($sales) {
            $file = fopen('php://output', 'w');

            // Add BOM for UTF-8
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

            // Add headers
            fputcsv($file, ['ID', 'Customer', 'Date', 'Total Amount', 'Profit', 'Payment Method']);

            // Add data
            foreach ($sales as $sale) {
                fputcsv($file, [
                    $sale->id,
                    $sale->customer->name ?? 'N/A',
                    $sale->sale_date,
                    $sale->total_amount,
                    $sale->profit,
                    $sale->payment_method,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get system statistics (for AJAX)
     */
    public function getStatistics()
    {
        $stats = [
            'totalUsers' => User::count(),
            'totalSales' => Sale::sum('total_amount'),
            'totalProfit' => Sale::sum('profit'),
            'totalProducts' => Product::count(),
            'lowStockCount' => Product::where('stock_quantity', '<=', 5)->count(),
            'todaySales' => Sale::whereDate('sale_date', today())->count(),
            'todayProfit' => Sale::whereDate('sale_date', today())->sum('profit'),
        ];

        return response()->json($stats);
    }

    /**
     * Get sales chart data
     */
    public function getSalesChartData()
    {
        $salesData = Sale::whereBetween('sale_date', [now()->subDays(7), now()])
            ->selectRaw('DATE(sale_date) as date, SUM(total_amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $labels = $salesData->pluck('date')->map(function($date) {
            return \Carbon\Carbon::parse($date)->format('M d');
        });

        $data = $salesData->pluck('total');

        return response()->json([
            'labels' => $labels,
            'data' => $data,
        ]);
    }

    /**
     * Get profit chart data
     */
    public function getProfitChartData()
    {
        $profitData = Sale::whereBetween('sale_date', [now()->subDays(7), now()])
            ->selectRaw('DATE(sale_date) as date, SUM(profit) as profit')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $labels = $profitData->pluck('date')->map(function($date) {
            return \Carbon\Carbon::parse($date)->format('M d');
        });

        $data = $profitData->pluck('profit');

        return response()->json([
            'labels' => $labels,
            'data' => $data,
        ]);
    }
}