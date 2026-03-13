<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Supplier') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('suppliers.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="block text-gray-700">Supplier Name</label>
                            <input type="text" name="name" class="w-full px-3 py-2 border rounded-lg" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700">Phone Number</label>
                            <input type="text" name="phone" class="w-full px-3 py-2 border rounded-lg" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700">Email</label>
                            <input type="email" name="email" class="w-full px-3 py-2 border rounded-lg">
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700">Address</label>
                            <textarea name="address" rows="3" class="w-full px-3 py-2 border rounded-lg"></textarea>
                        </div>

                        <button type="submit" class="bg-yellow-500 text-white px-6 py-2 rounded-lg hover:bg-yellow-600">
                            Save Supplier
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>