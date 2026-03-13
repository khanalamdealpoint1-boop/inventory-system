<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Product') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('products.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="block text-gray-700">Product Name</label>
                            <input type="text" name="name" class="w-full px-3 py-2 border rounded-lg" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700">SKU</label>
                            <input type="text" name="sku" class="w-full px-3 py-2 border rounded-lg" required>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-700">Cost Price</label>
                                <input type="number" step="0.01" name="cost_price" class="w-full px-3 py-2 border rounded-lg" required>
                            </div>
                            <div>
                                <label class="block text-gray-700">Sell Price</label>
                                <input type="number" step="0.01" name="sell_price" class="w-full px-3 py-2 border rounded-lg" required>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700">Stock Quantity</label>
                            <input type="number" name="stock_quantity" class="w-full px-3 py-2 border rounded-lg" required>
                        </div>

                        <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                            Save Product
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>