<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Backup & Restore') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-4">💾 Database Backup</h3>

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Backup Button -->
                    <div class="mb-6">
                        <form action="{{ route('backup.backup') }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded-lg hover:bg-blue-600">
                                📦 Create Backup
                            </button>
                        </form>
                    </div>

                    <!-- Backup List -->
                    <div>
                        <h4 class="text-lg font-bold mb-4">📁 Existing Backups</h4>
                        
                        @if(count($backups) > 0)
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Filename</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Size</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($backups as $backup)
                                        <tr>
                                            <td class="px-6 py-4">{{ $backup }}</td>
                                            <td class="px-6 py-4">{{ number_format(filesize(storage_path('app/backups/' . $backup)) / 1024, 2) }} KB</td>
                                            <td class="px-6 py-4">
                                                <a href="{{ route('backup.download', $backup) }}" class="text-blue-500 hover:text-blue-700">Download</a>
                                                <form action="{{ route('backup.restore', $backup) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit" class="text-green-500 hover:text-green-700 ml-2">Restore</button>
                                                </form>
                                                <form action="{{ route('backup.delete', $backup) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-500 hover:text-red-700 ml-2">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-gray-500">No backups found.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>