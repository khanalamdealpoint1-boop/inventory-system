<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('New Sale') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Show Success Message -->
                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Show Error Message -->
                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Show Validation Errors -->
                    @if($errors->any())
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            <ul class="list-disc list-inside">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('sales.store') }}" method="POST" id="sale-form">
                        @csrf

                        <!-- Sale Date -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Sale Date</label>
                            <input type="date" name="sale_date" value="{{ old('sale_date', date('Y-m-d')) }}" 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                        </div>

                        <!-- Customer -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Customer</label>
                            <select name="customer_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Select Customer</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Payment Method -->
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Payment Method</label>
                            <select name="payment_method" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>Cash</option>
                                <option value="card" {{ old('payment_method') == 'card' ? 'selected' : '' }}>Card</option>
                                <option value="bank" {{ old('payment_method') == 'bank' ? 'selected' : '' }}>Bank Transfer</option>
                            </select>
                        </div>

                        <!-- Products Selection Section -->
                        <div class="mb-6">
                            <h3 class="text-lg font-semibold text-gray-800 mb-4">📦 Products</h3>
                            <div id="products-container">
                                <!-- Product Row 1 -->
                                <div class="product-row mb-4 p-4 border rounded-lg bg-gray-50">
                                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                        <!-- Product Select -->
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Product</label>
                                            <select name="items[0][product_id]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 product-select" required>
                                                <option value="">Select Product</option>
                                                @foreach($products as $product)
                                                    <option value="{{ $product->id }}" 
                                                            data-price="{{ $product->sell_price }}" 
                                                            data-cost="{{ $product->cost_price }}"
                                                            data-stock="{{ $product->stock_quantity }}"
                                                            {{ old('items.0.product_id') == $product->id ? 'selected' : '' }}>
                                                        {{ $product->name }} (Stock: {{ $product->stock_quantity }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Quantity -->
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Quantity</label>
                                            <input type="number" name="items[0][quantity]" value="{{ old('items.0.quantity', 1) }}" min="1" 
                                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 quantity-input" required>
                                        </div>

                                        <!-- Price -->
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Price</label>
                                            <input type="number" name="items[0][price]" step="0.01" min="0" 
                                                   value="{{ old('items.0.price') }}" 
                                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 price-input" required>
                                        </div>

                                        <!-- Total -->
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Total</label>
                                            <input type="number" name="items[0][total]" step="0.01" min="0" readonly 
                                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100" id="total-0">
                                        </div>
                                    </div>
                                    <button type="button" class="mt-2 text-red-600 hover:text-red-800 remove-product">❌ Remove</button>
                                </div>
                            </div>

                            <!-- Add Product Button -->
                            <button type="button" id="add-product" class="mt-4 bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">
                                ➕ Add Another Product
                            </button>
                        </div>

                        <!-- Totals Section -->
                        <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Total Amount</label>
                                    <input type="number" name="total_amount" step="0.01" min="0" readonly 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100" id="grand-total" required>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Discount</label>
                                    <input type="number" name="discount" step="0.01" min="0" value="{{ old('discount', 0) }}" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 discount-input">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Tax</label>
                                    <input type="number" name="tax" step="0.01" min="0" value="{{ old('tax', 0) }}" 
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 tax-input">
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end">
                            <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 font-semibold">
                                💾 Save Sale
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for Dynamic Product Rows -->
    <script>
        let productCount = 1;

        // Function to attach event listeners to a row
        function attachRowListeners(row) {
            const productSelect = row.querySelector('.product-select');
            const quantityInput = row.querySelector('.quantity-input');
            const priceInput = row.querySelector('.price-input');
            const totalInput = row.querySelector('[name$="[total]"]');
            const removeButton = row.querySelector('.remove-product');

            // Auto-fill price when product is selected
            productSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                const price = selectedOption.getAttribute('data-price');
                
                if (price) {
                    priceInput.value = price;
                    calculateRowTotal(quantityInput, priceInput, totalInput);
                }
            });

            // Calculate total when quantity changes
            quantityInput.addEventListener('input', function() {
                calculateRowTotal(this, priceInput, totalInput);
            });

            // Calculate total when price changes
            priceInput.addEventListener('input', function() {
                calculateRowTotal(quantityInput, this, totalInput);
            });

            // Remove row
            removeButton.addEventListener('click', function() {
                row.remove();
                calculateGrandTotal();
            });
        }

        // Function to calculate row total
        function calculateRowTotal(quantityInput, priceInput, totalInput) {
            const quantity = parseFloat(quantityInput.value) || 0;
            const price = parseFloat(priceInput.value) || 0;
            
            if (quantity > 0 && price > 0) {
                const rowTotal = quantity * price;
                totalInput.value = rowTotal.toFixed(2);
                calculateGrandTotal();
            } else {
                totalInput.value = '0.00';
            }
        }

        // Function to calculate grand total
        function calculateGrandTotal() {
            let grandTotal = 0;
            const totalInputs = document.querySelectorAll('[name$="[total]"]');
            
            totalInputs.forEach(input => {
                const value = parseFloat(input.value) || 0;
                grandTotal += value;
            });
            
            document.getElementById('grand-total').value = grandTotal.toFixed(2);
        }

        // Function to add new product row
        function addProductRow() {
            const container = document.getElementById('products-container');
            const newRow = document.createElement('div');
            newRow.className = 'product-row mb-4 p-4 border rounded-lg bg-gray-50';
            newRow.id = 'product-row-' + productCount;
            
            newRow.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Product</label>
                        <select name="items[${productCount}][product_id]" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 product-select" required>
                            <option value="">Select Product</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" 
                                        data-price="{{ $product->sell_price }}" 
                                        data-cost="{{ $product->cost_price }}"
                                        data-stock="{{ $product->stock_quantity }}">
                                    {{ $product->name }} (Stock: {{ $product->stock_quantity }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Quantity</label>
                        <input type="number" name="items[${productCount}][quantity]" value="1" min="1" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 quantity-input" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Price</label>
                        <input type="number" name="items[${productCount}][price]" step="0.01" min="0" 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 price-input" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Total</label>
                        <input type="number" name="items[${productCount}][total]" step="0.01" min="0" readonly 
                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100" id="total-${productCount}">
                    </div>
                </div>
                <button type="button" class="mt-2 text-red-600 hover:text-red-800 remove-product">❌ Remove</button>
            `;
            
            container.appendChild(newRow);
            attachRowListeners(newRow);
            productCount++;
        }

        // Initialize first row
        document.addEventListener('DOMContentLoaded', function() {
            const firstRow = document.querySelector('.product-row');
            if (firstRow) {
                attachRowListeners(firstRow);
            }
            
            document.getElementById('add-product').addEventListener('click', addProductRow);
            calculateGrandTotal();
        });

        // Form validation before submit
        document.getElementById('sale-form').addEventListener('submit', function(e) {
            const totalAmount = parseFloat(document.getElementById('grand-total').value) || 0;
            const discount = parseFloat(document.querySelector('.discount-input').value) || 0;
            const tax = parseFloat(document.querySelector('.tax-input').value) || 0;
            
            // Calculate final total
            const finalTotal = totalAmount - discount + tax;
            
            // Update total_amount field
            document.querySelector('input[name="total_amount"]').value = finalTotal.toFixed(2);
            
            // Validate at least one product is selected
            const productSelects = document.querySelectorAll('.product-select');
            let hasProduct = false;
            productSelects.forEach(select => {
                if (select.value && select.value !== '') {
                    hasProduct = true;
                }
            });
            
            if (!hasProduct) {
                e.preventDefault();
                alert('Please select at least one product!');
                return false;
            }
            
            // Validate quantities
            const quantityInputs = document.querySelectorAll('.quantity-input');
            quantityInputs.forEach(input => {
                if (input.value < 1) {
                    e.preventDefault();
                    alert('Quantity must be at least 1!');
                    return false;
                }
            });
        });
    </script>
</x-app-layout>