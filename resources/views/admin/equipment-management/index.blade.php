<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Equipment Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header with Create Button -->
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Manage Equipment</h3>
                <a href="{{ route('equipment-management.create') }}" 
                   class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition duration-200">
                    <i class="fas fa-plus mr-2"></i>Add Equipment
                </a>
            </div>

            <!-- Search and Filters -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('equipment-management.index') }}" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                                <input type="text" name="search" value="{{ request('search') }}"
                                       placeholder="Name, brand, or serial number..."
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                                <select name="category" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                    <option value="">All Categories</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                    <option value="">All Status</option>
                                    <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Available</option>
                                    <option value="unavailable" {{ request('status') === 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                                    <option value="maintenance" {{ request('status') === 'maintenance' ? 'selected' : '' }}>Maintenance Due</option>
                                </select>
                            </div>
                            
                            <div class="flex items-end">
                                <button type="submit" class="w-full px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition duration-200">
                                    <i class="fas fa-search mr-2"></i>Search
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Generate Report (Date Range) -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('equipment-management.generate-pdf') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">From</label>
                            <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">To</label>
                            <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Quick Range</label>
                            <select name="quick" onchange="applyQuickRange(this)" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                                <option value="">Custom</option>
                                <option value="30">Last 30 days</option>
                                <option value="90">Last 90 days</option>
                                <option value="365">Last 365 days</option>
                            </select>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition duration-200">
                                <i class="fas fa-file-pdf mr-2"></i>Generate Report
                            </button>
                        </div>
                    </form>
                    <script>
                        function applyQuickRange(sel){
                            const days = parseInt(sel.value||0); if(!days) return;
                            const to = new Date();
                            const from = new Date(); from.setDate(to.getDate()-days);
                            document.querySelector('input[name="date_from"]').value = from.toISOString().slice(0,10);
                            document.querySelector('input[name="date_to"]').value = to.toISOString().slice(0,10);
                        }
                    </script>
                </div>
            </div>

            <!-- Equipment Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($equipment->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Equipment</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Instances</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($equipment as $item)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="flex items-center">
                                                    @if($item->images->count() > 0)
                                                        <img class="h-10 w-10 rounded-lg object-cover mr-3" 
                                                             src="{{ Storage::url($item->images->first()->image_path) }}" 
                                                             alt="{{ $item->name }}"
                                                             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                                             onload="this.style.display='block';">
                                                        <div class="h-10 w-10 rounded-lg bg-gray-200 flex items-center justify-center mr-3" style="display: none;">
                                                            <i class="fas fa-image text-gray-400"></i>
                                                        </div>
                                                    @else
                                                        <div class="h-10 w-10 rounded-lg bg-gray-200 flex items-center justify-center mr-3">
                                                            <i class="fas fa-image text-gray-400"></i>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <div class="text-sm font-medium text-gray-900">{{ $item->name }}</div>
                                                        <div class="text-sm text-gray-500">{{ $item->brand ?: 'No brand' }}</div>
                                                        
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                                    {{ $item->category->name }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">
                                                    <span class="font-medium">{{ $item->quantity_available }}</span> / {{ $item->quantity_total }}
                                                </div>
                                                <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                                    @php
                                                        $percentage = $item->quantity_total > 0 ? ($item->quantity_available / $item->quantity_total) * 100 : 0;
                                                    @endphp
                                                    <div class="bg-red-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">
                                                    <span class="font-medium">{{ $item->instances->count() }}</span> instances
                                                </div>
                                                <div class="text-xs text-gray-500">
                                                    @if($item->instances->count() > 0)
                                                        @php
                                                            $availableInstances = $item->instances->where('is_available', true)->count();
                                                            $damagedInstances = $item->instances->where('condition', 'damaged')->count();
                                                            $needsRepairInstances = $item->instances->where('condition', 'needs_repair')->count();
                                                        @endphp
                                                        <div class="mt-1 space-y-1">
                                                            @if($availableInstances > 0)
                                                                <span class="inline-flex px-1 py-0.5 text-xs rounded bg-green-100 text-green-800">{{ $availableInstances }} available</span>
                                                            @endif
                                                            @if($damagedInstances > 0)
                                                                <span class="inline-flex px-1 py-0.5 text-xs rounded bg-red-100 text-red-800">{{ $damagedInstances }} damaged</span>
                                                            @endif
                                                            @if($needsRepairInstances > 0)
                                                                <span class="inline-flex px-1 py-0.5 text-xs rounded bg-yellow-100 text-yellow-800">{{ $needsRepairInstances }} needs repair</span>
                                                            @endif
                                                        </div>
                                                    @else
                                                        <span class="text-gray-400">No instances</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $item->location ?: 'Not specified' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($item->quantity_available > 0)
                                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                        Available
                                                    </span>
                                                @else
                                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                                        Unavailable
                                                    </span>
                                                @endif
                                                @if($item->next_maintenance_date && $item->next_maintenance_date <= now())
                                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800 ml-1">
                                                        Maintenance Due
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex flex-wrap gap-2">
                                                    <a href="{{ route('equipment-management.show', $item) }}" 
                                                       class="inline-flex items-center px-3 py-1.5 rounded-md bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200 transition">
                                                        <i class="fas fa-eye mr-1.5"></i>View
                                                    </a>
                                                    <a href="{{ route('equipment-management.edit', $item) }}" 
                                                       class="inline-flex items-center px-3 py-1.5 rounded-md bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200 transition">
                                                        <i class="fas fa-edit mr-1.5"></i>Edit
                                                    </a>
                                                    <a href="{{ route('equipment-management.maintenance', $item) }}" 
                                                       class="inline-flex items-center px-3 py-1.5 rounded-md bg-green-50 text-green-700 hover:bg-green-100 border border-green-200 transition">
                                                        <i class="fas fa-tools mr-1.5"></i>Maintenance
                                                    </a>
                                                    <form method="POST" action="{{ route('instances.add', $item) }}">
                                                        @csrf
                                                        <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-md bg-gray-50 text-gray-700 hover:bg-gray-100 border border-gray-200 transition">
                                                            <i class="fas fa-plus mr-1.5"></i>Add Instance
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $equipment->links() }}
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No equipment found</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by adding your first piece of equipment.</p>
                            <div class="mt-6">
                                <a href="{{ route('equipment-management.create') }}" 
                                   class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700">
                                    <i class="fas fa-plus mr-2"></i>Add Equipment
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
