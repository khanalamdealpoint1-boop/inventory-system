<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Customer') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('customers.update', $customer->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label class="block text-gray-700">Customer Name</label>
                            <input type="text" name="name" value="{{ $customer->name }}" class="w-full px-3 py-2 border rounded-lg" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700">Phone Number</label>
                            <input type="text" name="phone" value="{{ $customer->phone }}" class="w-full px-3 py-2 border rounded-lg" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700">Email</label>
                            <input type="email" name="email" value="{{ $customer->email }}" class="w-full px-3 py-2 border rounded-lg">
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700">Address</label>
                            <textarea name="address" rows="3" class="w-full px-3 py-2 border rounded-lg">{{ $customer->address }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700">Credit Limit</label>
                            <input type="number" step="0.01" name="credit_limit" value="{{ $customer->credit_limit }}" class="w-full px-3 py-2 border rounded-lg">
                        </div>

                        <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded-lg hover:bg-green-600">
                            Update Customer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>