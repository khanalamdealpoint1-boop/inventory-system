<!DOCTYPE html>
<html>
<head>
    <title>Invoice #{{ $sale->id }}</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .invoice-header { text-align: center; margin-bottom: 20px; }
        .invoice-details { display: flex; justify-content: space-between; margin-bottom: 20px; }
        .invoice-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .invoice-table th, .invoice-table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        .invoice-table th { background-color: #f5f5f5; }
        .invoice-total { text-align: right; margin-top: 20px; }
        .invoice-total td { padding: 10px; font-weight: bold; }
        .print-btn { text-align: center; margin-top: 20px; }
        @media print {
            .print-btn { display: none; }
        }
    </style>
</head>
<body>
    <div class="invoice-header">
        <h1>INVOICE</h1>
        <p>Company Name</p>
        <p>Address: 123 Main Street, City</p>
        <p>Phone: +92 300 1234567</p>
    </div>

    <div class="invoice-details">
        <div>
            <strong>Invoice #:</strong> {{ $sale->id }}<br>
            <strong>Date:</strong> {{ $sale->sale_date }}<br>
            <strong>Customer:</strong> {{ $sale->customer ? $sale->customer->name : 'Walk-in' }}
        </div>
        <div>
            <strong>Payment Method:</strong> {{ $sale->payment_method }}<br>
            <strong>Status:</strong> {{ $sale->status }}
        </div>
    </div>

    <table class="invoice-table">
        <thead>
            <tr>
                <th>Product Name</th>
                <th>SKU</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->saleItems as $item)
                <tr>
                    <td>{{ $item->product->name }}</td>
                    <td>{{ $item->product->sku }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>Rs. {{ number_format($item->price, 2) }}</td>
                    <td>Rs. {{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="invoice-total">
        <table>
            <tr>
                <td>Subtotal:</td>
                <td>Rs. {{ number_format($sale->total_amount - $sale->discount - $sale->tax, 2) }}</td>
            </tr>
            <tr>
                <td>Discount:</td>
                <td>- Rs. {{ number_format($sale->discount, 2) }}</td>
            </tr>
            <tr>
                <td>Tax:</td>
                <td>+ Rs. {{ number_format($sale->tax, 2) }}</td>
            </tr>
            <tr>
                <td><strong>Total Amount:</strong></td>
                <td><strong>Rs. {{ number_format($sale->total_amount, 2) }}</strong></td>
            </tr>
        </table>
    </div>

    <div class="print-btn">
        <button onclick="window.print()" class="btn">🖨️ Print Invoice</button>
        <a href="{{ route('sales.index') }}" class="btn">← Back to Sales</a>
    </div>
</body>
</html>