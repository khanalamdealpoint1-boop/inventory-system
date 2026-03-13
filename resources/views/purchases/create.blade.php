<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('New Purchase') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('purchases.store') }}" method="POST">
                        @csrf
                        
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <label class="block text-gray-700">Purchase Date</label>
                                <input type="date" name="purchase_date" value="{{ date('Y-m-d') }}" class="w-full px-3 py-2 border rounded-lg" required>
                            </div>
                            <div>
                                <label class="block text-gray-700">Supplier</label>
                                <select name="supplier_id" class="w-full px-3 py-2 border rounded-lg" required>
                                    <option value="">Select Supplier</option>
                                    @foreach(\App\Models\Supplier::all() as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700">Total Cost</label>
                            <input type="number" step="0.01" name="total_cost" class="w-full px-3 py-2 border rounded-lg" required>
                        </div>

                        <button type="submit" class="bg-yellow-500 text-white px-6 py-2 rounded-lg hover:bg-yellow-600">
                            Save Purchase
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>