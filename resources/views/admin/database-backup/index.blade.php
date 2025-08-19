@extends('layouts.app')

@section('title', 'Database Backup')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Database Backup</h1>
        <p class="text-gray-600">Download a complete backup of your database for safekeeping.</p>
    </div>

    <!-- Download Backup Section -->
    <div class="bg-white rounded-lg shadow-lg max-w-2xl mx-auto">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Download Database Backup</h2>
        </div>
        <div class="p-6">
            <form action="{{ route('admin.database-backup.create') }}" method="POST">
                @csrf
                <div class="space-y-6">
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description (Optional)</label>
                        <input type="text" name="description" id="description" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500"
                               placeholder="e.g., Before system update">
                        <p class="mt-1 text-sm text-gray-500">This will be included in the backup filename for easy identification.</p>
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" name="encrypt" id="encrypt" value="1"
                               class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                        <label for="encrypt" class="ml-2 block text-sm text-gray-900">
                            Encrypt backup file
                        </label>
                    </div>
                    
                    <div class="bg-blue-50 border border-blue-200 rounded-md p-4">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <h3 class="text-sm font-medium text-blue-800">Backup Information</h3>
                                <div class="mt-2 text-sm text-blue-700">
                                    <ul class="list-disc list-inside space-y-1">
                                        <li>The backup will be downloaded immediately to your computer</li>
                                        <li>File format: SQLite database file (.sql)</li>
                                        <li>Filename includes timestamp for easy identification</li>
                                        <li>Encryption adds an extra layer of security</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex justify-end">
                        <button type="submit" 
                                class="bg-red-600 text-white px-6 py-3 rounded-md hover:bg-red-700 transition duration-150 font-medium flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                            </svg>
                            Download Backup
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="mt-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded" role="alert">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mt-6 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded" role="alert">
            {{ session('error') }}
        </div>
    @endif
</div>
@endsection
