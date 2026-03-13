<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\BackupController;

// Home Page
Route::get('/', function () {
    return view('welcome');
});

// Authenticated Routes Group
Route::middleware(['auth'])->group(function () {
    
    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Products Management
    Route::resource('products', ProductController::class);

    // Sales Management
    Route::resource('sales', SaleController::class);
    Route::get('/sales/{id}/invoice', [SaleController::class, 'invoice'])->name('sales.invoice');

    // Purchases Management
    Route::resource('purchases', PurchaseController::class);

    // Customers Management
    Route::resource('customers', CustomerController::class);

    // Suppliers Management
    Route::resource('suppliers', SupplierController::class);

    // Reports
    Route::get('/reports/daily', [ReportController::class, 'dailyReport'])->name('reports.daily');
    Route::get('/reports/monthly', [ReportController::class, 'monthlyReport'])->name('reports.monthly');
    Route::get('/reports/best-selling', [ReportController::class, 'bestSellingProducts'])->name('reports.best-selling');
    Route::get('/reports/stock', [ReportController::class, 'stockReport'])->name('reports.stock');

    // Export (CSV)
    Route::get('/export/sales', [ExportController::class, 'exportSales'])->name('export.sales');
    Route::get('/export/purchases', [ExportController::class, 'exportPurchases'])->name('export.purchases');
    Route::get('/export/products', [ExportController::class, 'exportProducts'])->name('export.products');
    Route::get('/export/customers', [ExportController::class, 'exportCustomers'])->name('export.customers');
    Route::get('/export/suppliers', [ExportController::class, 'exportSuppliers'])->name('export.suppliers');

    // Admin Routes
    Route::prefix('admin')->name('admin.')->group(function () {
        // Admin Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        
        // User Management
        Route::get('/users', [AdminController::class, 'users'])->name('users.index');
        Route::get('/users/create', [AdminController::class, 'usersCreate'])->name('users.create');
        Route::post('/users', [AdminController::class, 'usersStore'])->name('users.store');
        Route::get('/users/{id}/edit', [AdminController::class, 'usersEdit'])->name('users.edit');
        Route::put('/users/{id}', [AdminController::class, 'usersUpdate'])->name('users.update');
        Route::delete('/users/{id}', [AdminController::class, 'usersDestroy'])->name('users.destroy');
        
        // Reports
        Route::get('/reports', [AdminController::class, 'reports'])->name('reports');
        Route::get('/export/sales', [AdminController::class, 'exportSales'])->name('export.sales');
        
        // Settings
        Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
        Route::post('/settings', [AdminController::class, 'settingsUpdate'])->name('settings.update');
        
        // Logs
        Route::get('/logs', [AdminController::class, 'logs'])->name('logs');
        
        // AJAX Endpoints
        Route::get('/api/statistics', [AdminController::class, 'getStatistics'])->name('api.statistics');
        Route::get('/api/sales-chart', [AdminController::class, 'getSalesChartData'])->name('api.sales-chart');
        Route::get('/api/profit-chart', [AdminController::class, 'getProfitChartData'])->name('api.profit-chart');
    });

    // Backup Routes
    Route::prefix('backup')->name('backup.')->group(function () {
        Route::get('/', [BackupController::class, 'index'])->name('index');
        Route::post('/backup', [BackupController::class, 'backup'])->name('backup');
        Route::post('/restore/{filename}', [BackupController::class, 'restore'])->name('restore');
        Route::get('/download/{filename}', [BackupController::class, 'download'])->name('download');
        Route::delete('/delete/{filename}', [BackupController::class, 'delete'])->name('delete');
    });
});

// Auth Routes (Login, Register, Logout)
require __DIR__.'/auth.php';