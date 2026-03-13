<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-2xl font-bold mb-4">📊 Inventory Dashboard</h3>
                    
                    <!-- Statistics Cards - Row 1 -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                        <div class="bg-blue-100 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold">Total Products</h4>
                            <p class="text-3xl font-bold text-blue-600">{{ $totalProducts ?? 0 }}</p>
                        </div>
                        <div class="bg-green-100 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold">Total Sales</h4>
                            <p class="text-3xl font-bold text-green-600">Rs. {{ number_format($totalSales ?? 0, 2) }}</p>
                        </div>
                        <div class="bg-yellow-100 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold">Total Purchases</h4>
                            <p class="text-3xl font-bold text-yellow-600">Rs. {{ number_format($totalPurchases ?? 0, 2) }}</p>
                        </div>
                        <div class="bg-red-100 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold">Total Profit</h4>
                            <p class="text-3xl font-bold text-red-600">Rs. {{ number_format($totalProfit ?? 0, 2) }}</p>
                        </div>
                    </div>

                    <!-- Statistics Cards - Row 2 -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                        <div class="bg-purple-100 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold">Today's Sales</h4>
                            <p class="text-3xl font-bold text-purple-600">{{ $todaySales ?? 0 }}</p>
                        </div>
                        <div class="bg-indigo-100 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold">Total Customers</h4>
                            <p class="text-3xl font-bold text-indigo-600">{{ $totalCustomers ?? 0 }}</p>
                        </div>
                        <div class="bg-pink-100 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold">Total Suppliers</h4>
                            <p class="text-3xl font-bold text-pink-600">{{ $totalSuppliers ?? 0 }}</p>
                        </div>
                        <div class="bg-orange-100 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold">Low Stock Items</h4>
                            <p class="text-3xl font-bold text-orange-600">{{ $lowStockProducts->count() ?? 0 }}</p>
                        </div>
                    </div>

                    <!-- Today's Sales Report Section -->
<div class="mt-6 border-t pt-6">
    <h4 class="text-lg font-bold mb-4 text-gray-700">📊 Today's Sales Report</h4>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
        <div class="bg-green-50 p-4 rounded-lg border border-green-200">
            <h5 class="text-sm font-semibold text-green-700">Today's Sales Count</h5>
            <p class="text-2xl font-bold text-green-600">{{ $todaySales ?? 0 }}</p>
        </div>
        <div class="bg-blue-50 p-4 rounded-lg border border-blue-200">
            <h5 class="text-sm font-semibold text-blue-700">Today's Sales Amount</h5>
            <p class="text-2xl font-bold text-blue-600">Rs. {{ number_format($todaySalesAmount ?? 0, 2) }}</p>
        </div>
        <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
            <h5 class="text-sm font-semibold text-purple-700">Today's Profit</h5>
            <p class="text-2xl font-bold text-purple-600">Rs. {{ number_format($todayProfit ?? 0, 2) }}</p>
        </div>
    </div>

    <!-- Products Sold Today Table -->
    @if($productsSoldToday->count() > 0)
    <div class="bg-white border rounded-lg p-4">
        <h5 class="text-md font-bold mb-3 text-gray-700">Products Sold Today</h5>
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Product Name</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Quantity</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Profit</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($productsSoldToday as $item)
                <tr>
                    <td class="px-4 py-2 text-sm text-gray-900">{{ $item->product_name }}</td>
                    <td class="px-4 py-2 text-sm text-gray-900">{{ $item->quantity }}</td>
                    <td class="px-4 py-2 text-sm text-gray-900">Rs. {{ number_format($item->price, 2) }}</td>
                    <td class="px-4 py-2 text-sm text-green-600 font-semibold">Rs. {{ number_format($item->profit ?? 0, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="bg-gray-50 p-4 rounded-lg text-center text-gray-500">
        📭 No sales recorded today.
    </div>
    @endif
</div>

                    <!-- Low Stock Alert -->
                    @if($lowStockProducts->count() > 0)
                    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                        <h4 class="text-lg font-bold text-red-700 mb-2">⚠️ Low Stock Alert</h4>
                        <p class="text-sm text-red-600 mb-2">The following products have low stock levels:</p>
                        <ul class="list-disc list-inside text-sm text-red-600">
                            @foreach($lowStockProducts as $product)
                                <li>{{ $product->name }} - Stock: {{ $product->stock_quantity }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <!-- Quick Actions -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <a href="{{ route('products.index') }}" class="bg-blue-500 text-white px-6 py-3 rounded-lg hover:bg-blue-600 text-center">
                            📦 Products
                        </a>
                        <a href="{{ route('sales.index') }}" class="bg-green-500 text-white px-6 py-3 rounded-lg hover:bg-green-600 text-center">
                            💰 Sales
                        </a>
                        <a href="{{ route('purchases.index') }}" class="bg-yellow-500 text-white px-6 py-3 rounded-lg hover:bg-yellow-600 text-center">
                            📥 Purchases
                        </a>
                        <a href="{{ route('customers.index') }}" class="bg-indigo-500 text-white px-6 py-3 rounded-lg hover:bg-indigo-600 text-center">
                            👥 Customers
                        </a>
                        <a href="{{ route('suppliers.index') }}" class="bg-pink-500 text-white px-6 py-3 rounded-lg hover:bg-pink-600 text-center">
                            🏢 Suppliers
                        </a>
                        <a href="{{ route('reports.daily') }}" class="bg-teal-500 text-white px-6 py-3 rounded-lg hover:bg-teal-600 text-center">
                            📊 Reports
                        </a>
                    </div>
                    <!-- Add this section after Quick Actions -->
<div class="mt-6">
    <h4 class="text-lg font-bold mb-4">⚙️ Admin Panel</h4>
    
    @if(Auth::check() && Auth::user()->role)
        @if(Auth::user()->role->name === 'admin')
            <a href="{{ route('admin.users.index') }}" class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 text-center inline-block shadow-lg">
                👥 User Management (Admin)
            </a>
        @else
            <div class="bg-gray-100 p-4 rounded-lg text-center text-gray-500">
                🔒 Admin Access Restricted
            </div>
        @endif
    @else
        <div class="bg-yellow-50 p-4 rounded-lg text-center text-yellow-700">
            ⚠️ Role Not Assigned. Please assign Admin role via Tinker.
        </div>
    @endif
</div>

<!-- Backup Section -->
<div class="mt-6 border-t pt-6">
    <h4 class="text-lg font-bold mb-4">💾 Backup & Restore</h4>
    <a href="{{ route('backup.index') }}" class="bg-orange-500 text-white px-6 py-3 rounded-lg hover:bg-orange-600 text-center inline-block">
        📦 Database Backup
    </a>
</div>
                    <!-- Admin Panel Section -->
                    <div class="mt-6 border-t pt-6">
                        <h4 class="text-lg font-bold mb-4 text-gray-700">⚙️ Admin Panel</h4>
                        
                        @if(Auth::check() && Auth::user()->role)
                            @if(Auth::user()->role->name === 'admin')
                                <a href="{{ route('admin.users.index') }}" class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 text-center inline-block shadow-lg">
                                    👥 User Management (Admin)
                                </a>
                            @else
                                <div class="bg-gray-100 p-4 rounded-lg text-center text-gray-500">
                                    🔒 Admin Access Restricted
                                </div>
                            @endif
                        @else
                            <div class="bg-yellow-50 p-4 rounded-lg text-center text-yellow-700">
                                ⚠️ Role Not Assigned. Please assign Admin role via Tinker.
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>