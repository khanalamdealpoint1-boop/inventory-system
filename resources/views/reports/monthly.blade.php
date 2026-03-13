<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Monthly Report') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Month Filter -->
                    <form action="{{ route('reports.monthly') }}" method="GET" class="mb-6">
                        <div class="flex gap-4">
                            <select name="month" class="px-4 py-2 border rounded-lg">
                                @for($i = 1; $i <= 12; $i++)
                                    <option value="{{ $i }}" {{ $month == $i ? 'selected' : '' }}>
                                        {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                                    </option>
                                @endfor
                            </select>
                            <input type="number" name="year" value="{{ $year }}" min="2020" max="2030" class="px-4 py-2 border rounded-lg" required>
                            <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                                View Report
                            </button>
                        </div>
                    </form>

                    <!-- Summary Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="bg-green-100 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold">Total Sales</h4>
                            <p class="text-2xl font-bold text-green-600">Rs. {{ number_format($totalSales, 2) }}</p>
                        </div>
                        <div class="bg-yellow-100 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold">Total Purchases</h4>
                            <p class="text-2xl font-bold text-yellow-600">Rs. {{ number_format($totalPurchases, 2) }}</p>
                        </div>
                        <div class="bg-red-100 p-4 rounded-lg">
                            <h4 class="text-lg font-semibold">Net Profit</h4>
                            <p class="text-2xl font-bold text-red-600">Rs. {{ number_format($profit, 2) }}</p>
                        </div>
                    </div>

                    <!-- Sales Table -->
                    <div class="mb-6">
                        <h3 class="text-xl font-bold mb-4">💰 Sales for {{ date('F', mktime(0, 0, 0, $month, 1)) }} {{ $year }}</h3>
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($sales as $sale)
                                    <tr>
                                        <td class="px-6 py-4">{{ $sale->id }}</td>
                                        <td class="px-6 py-4">{{ $sale->sale_date }}</td>
                                        <td class="px-6 py-4">{{ $sale->customer ? $sale->customer->name : 'Walk-in' }}</td>
                                        <td class="px-6 py-4">Rs. {{ number_format($sale->total_amount, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-center">No sales for this month</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Purchases Table -->
                    <div>
                        <h3 class="text-xl font-bold mb-4">📥 Purchases for {{ date('F', mktime(0, 0, 0, $month, 1)) }} {{ $year }}</h3>
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Supplier</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total Cost</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($purchases as $purchase)
                                    <tr>
                                        <td class="px-6 py-4">{{ $purchase->id }}</td>
                                        <td class="px-6 py-4">{{ $purchase->purchase_date }}</td>
                                        <td class="px-6 py-4">{{ $purchase->supplier ? $purchase->supplier->name : 'N/A' }}</td>
                                        <td class="px-6 py-4">Rs. {{ number_format($purchase->total_cost, 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-4 text-center">No purchases for this month</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>