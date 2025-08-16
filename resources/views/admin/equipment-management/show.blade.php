<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Equipment Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header with Actions -->
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Equipment Details</h3>
                <div class="flex space-x-2">
                    <a href="{{ route('equipment-management.edit', $equipment) }}" 
                       class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition duration-200">
                        <i class="fas fa-edit mr-2"></i>Edit
                    </a>
                    <a href="{{ route('equipment-management.maintenance', $equipment) }}" 
                       class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition duration-200">
                        <i class="fas fa-tools mr-2"></i>Maintenance
                    </a>
                    <a href="{{ route('equipment-management.index') }}" 
                       class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition duration-200">
                        <i class="fas fa-arrow-left mr-2"></i>Back
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Main Equipment Information -->
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex items-start space-x-4">
                                @if($equipment->images->count() > 0)
                                    <img class="h-24 w-24 rounded-lg object-cover" 
                                         src="{{ Storage::url($equipment->images->first()->image_path) }}" 
                                         alt="{{ $equipment->name }}">
                                @else
                                    <div class="h-24 w-24 rounded-lg bg-gray-200 flex items-center justify-center">
                                        <i class="fas fa-image text-gray-400 text-2xl"></i>
                                    </div>
                                @endif
                                <div class="flex-1">
                                    <h2 class="text-2xl font-bold text-gray-900">{{ $equipment->name }}</h2>
                                    <p class="text-gray-600">{{ $equipment->brand ?: 'No brand specified' }}</p>
                                    @if($equipment->serial_number)
                                        <p class="text-sm text-gray-500">Serial: {{ $equipment->serial_number }}</p>
                                    @endif
                                    <div class="mt-2">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                            {{ $equipment->category->name }}
                                        </span>
                                        @if($equipment->quantity_available > 0)
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800 ml-2">
                                                Available
                                            </span>
                                        @else
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800 ml-2">
                                                Unavailable
                                            </span>
                                        @endif
                                        @if($equipment->next_maintenance_date && $equipment->next_maintenance_date <= now())
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800 ml-2">
                                                Maintenance Due
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            @if($equipment->description)
                                <div class="mt-6">
                                    <h4 class="text-sm font-medium text-gray-900 mb-2">Description</h4>
                                    <p class="text-gray-700">{{ $equipment->description }}</p>
                                </div>
                            @endif

                            <!-- Equipment Details Grid -->
                            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <h4 class="text-sm font-medium text-gray-900 mb-3">Quantity Information</h4>
                                    <div class="space-y-2">
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-600">Total Quantity:</span>
                                            <span class="text-sm font-medium text-gray-900">{{ $equipment->quantity_total }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-600">Available:</span>
                                            <span class="text-sm font-medium text-gray-900">{{ $equipment->quantity_available }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-600">In Use:</span>
                                            <span class="text-sm font-medium text-gray-900">{{ $equipment->quantity_total - $equipment->quantity_available }}</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-2">
                                            @php
                                                $percentage = $equipment->quantity_total > 0 ? ($equipment->quantity_available / $equipment->quantity_total) * 100 : 0;
                                            @endphp
                                            <div class="bg-red-600 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <h4 class="text-sm font-medium text-gray-900 mb-3">Location & Status</h4>
                                    <div class="space-y-2">
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-600">Location:</span>
                                            <span class="text-sm font-medium text-gray-900">{{ $equipment->location ?: 'Not specified' }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm text-gray-600">Status:</span>
                                            <span class="text-sm font-medium text-gray-900">{{ $equipment->is_active ? 'Active' : 'Inactive' }}</span>
                                        </div>
                                        @if($equipment->purchase_date)
                                            <div class="flex justify-between">
                                                <span class="text-sm text-gray-600">Purchase Date:</span>
                                                <span class="text-sm font-medium text-gray-900">{{ $equipment->purchase_date->format('M d, Y') }}</span>
                                            </div>
                                        @endif
                                        @if($equipment->purchase_price)
                                            <div class="flex justify-between">
                                                <span class="text-sm text-gray-600">Purchase Price:</span>
                                                <span class="text-sm font-medium text-gray-900">${{ number_format($equipment->purchase_price, 2) }}</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>



                            <!-- Maintenance Information -->
                            @if($equipment->next_maintenance_date || $equipment->maintenance_interval_days)
                                <div class="mt-6">
                                    <h4 class="text-sm font-medium text-gray-900 mb-3">Maintenance Information</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                        @if($equipment->next_maintenance_date)
                                            <div>
                                                <span class="text-sm text-gray-600">Next Maintenance:</span>
                                                <span class="text-sm font-medium text-gray-900 ml-2">{{ $equipment->next_maintenance_date->format('M d, Y') }}</span>
                                            </div>
                                        @endif
                                        @if($equipment->maintenance_interval_days)
                                            <div>
                                                <span class="text-sm text-gray-600">Maintenance Interval:</span>
                                                <span class="text-sm font-medium text-gray-900 ml-2">{{ $equipment->maintenance_interval_days }} days</span>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <!-- Equipment Images -->
                    @if($equipment->images->count() > 0)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                            <div class="p-6">
                                <h4 class="text-sm font-medium text-gray-900 mb-3">Equipment Images</h4>
                                <div class="grid grid-cols-2 gap-2">
                                    @foreach($equipment->images as $image)
                                        <img class="w-full h-24 object-cover rounded-lg" 
                                             src="{{ Storage::url($image->image_path) }}" 
                                             alt="{{ $equipment->name }}">
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Recent Maintenance Records -->
                    @if($maintenanceRecords->count() > 0)
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                            <div class="p-6">
                                <h4 class="text-sm font-medium text-gray-900 mb-3">Recent Maintenance</h4>
                                <div class="space-y-3">
                                    @foreach($maintenanceRecords->take(3) as $record)
                                        <div class="border-l-4 border-green-500 pl-3">
                                            <p class="text-sm font-medium text-gray-900">{{ $record->maintenance_type }}</p>
                                            <p class="text-xs text-gray-600">{{ $record->maintenance_date->format('M d, Y') }}</p>
                                            <p class="text-xs text-gray-500">{{ Str::limit($record->description, 50) }}</p>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="mt-3">
                                    <a href="{{ route('equipment-management.maintenance', $equipment) }}" 
                                       class="text-sm text-red-600 hover:text-red-800">
                                        View all maintenance records →
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Equipment Actions -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h4 class="text-sm font-medium text-gray-900 mb-3">Equipment Actions</h4>
                            <div class="space-y-2">
                                <button type="button" 
                                        onclick="showConfirmationModal('delete-equipment-modal')"
                                        class="w-full px-3 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition duration-200 text-sm">
                                    <i class="fas fa-trash mr-2"></i>Delete Equipment
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Hidden form for equipment deletion -->
    <form id="delete-equipment-form" 
          method="POST" 
          action="{{ route('equipment-management.destroy', $equipment) }}" 
          class="hidden">
        @csrf
        @method('DELETE')
    </form>
    
    <!-- Confirmation Modal for Equipment Deletion -->
    <x-confirmation-modal 
        id="delete-equipment-modal"
        title="Delete Equipment"
        message="Are you sure you want to delete '{{ $equipment->name }}'? This action cannot be undone and will remove all associated data."
        confirmText="Delete Equipment"
        cancelText="Cancel"
    />
    
    <script>
        // Listen for confirmation events
        document.addEventListener('confirm-delete', function(event) {
            const modalId = event.detail.modalId;
            if (modalId === 'delete-equipment-modal') {
                const form = document.getElementById('delete-equipment-form');
                if (form) {
                    form.submit();
                }
            }
        });
    </script>
</x-app-layout>
