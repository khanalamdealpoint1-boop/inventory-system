<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Inventory System</title>
</head>
<body>
    <h1>Dashboard</h1>
    
    <div>
        <h3>Total Products: {{ $totalProducts }}</h3>
        <h3>Total Sales: Rs. {{ number_format($totalSales, 2) }}</h3>
        <h3>Total Purchases: Rs. {{ number_format($totalPurchases, 2) }}</h3>
        <h3>Total Profit: Rs. {{ number_format($totalProfit, 2) }}</h3>
        <h3>Today's Sales: {{ $todaySales }}</h3>
        <h3>Total Customers: {{ $totalCustomers }}</h3>
        <h3>Total Suppliers: {{ $totalSuppliers }}</h3>
    </div>

    <h3>Low Stock Products</h3>
    <ul>
        @foreach($lowStockProducts as $product)
            <li>{{ $product->name }} - Stock: {{ $product->stock_quantity }}</li>
        @endforeach
    </ul>

    <a href="{{ route('products.index') }}">Products</a> |
    <a href="{{ route('sales.index') }}">Sales</a> |
    <a href="{{ route('purchases.index') }}">Purchases</a>
</body>
</html>