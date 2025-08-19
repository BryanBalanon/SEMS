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
                                        
                                    </div>
                                </div>
                            </div>

                            <!-- Instances Table -->
                            <div class="mt-8">
                                <h4 class="text-sm font-medium text-gray-900 mb-3">Instances</h4>
                                <div class="overflow-x-auto rounded-lg ring-1 ring-gray-200 shadow-sm">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50 sticky top-0 z-10">
                                            <tr>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Condition</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Available</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Active</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @forelse($equipment->instances as $instance)
                                                <tr class="hover:bg-gray-50">
                                                    <td class="px-4 py-2 text-sm text-gray-900">{{ $instance->instance_code }}</td>
                                                    <td class="px-4 py-2 text-sm">
                                                        <span class="inline-flex px-2 py-0.5 text-xs rounded-full
                                                            {{ $instance->condition === 'excellent' ? 'bg-green-100 text-green-800' :
                                                               ($instance->condition === 'good' ? 'bg-blue-100 text-blue-800' :
                                                               ($instance->condition === 'fair' ? 'bg-yellow-100 text-yellow-800' :
                                                               ($instance->condition === 'needs_repair' ? 'bg-orange-100 text-orange-800' :
                                                               ($instance->condition === 'damaged' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')))) }}">
                                                            {{ ucfirst(str_replace('_',' ', $instance->condition)) }}
                                                        </span>
                                                    </td>
                                                    <td class="px-4 py-2 text-sm">{{ $instance->is_available ? 'Yes' : 'No' }}</td>
                                                    <td class="px-4 py-2 text-sm">{{ $instance->is_active ? 'Yes' : 'No' }}</td>
                                                    <td class="px-4 py-2 text-sm">{{ $instance->location ?? '—' }}</td>
                                                    <td class="px-4 py-2 text-sm">
                                                        <div class="flex flex-wrap gap-2">
                                                            @if(!$instance->is_active)
                                                                <form method="POST" action="{{ route('instances.restore', $instance->id) }}">
                                                                    @csrf
                                                                    <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-md bg-green-50 text-green-700 hover:bg-green-100 border border-green-200 transition">
                                                                        <i class="fas fa-undo mr-1.5"></i>Restore
                                                                    </button>
                                                                </form>
                                                            @endif
                                                            <form id="delete-instance-form-{{ $instance->id }}" method="POST" action="{{ route('instances.destroy', $instance->id) }}" class="hidden">
                                                                @csrf
                                                                @method('DELETE')
                                                            </form>
                                                            <button type="button" onclick="showConfirmationModal('delete-instance-{{ $instance->id }}')" class="inline-flex items-center px-3 py-1.5 rounded-md bg-red-50 text-red-700 hover:bg-red-100 border border-red-200 transition">
                                                                <i class="fas fa-trash mr-1.5"></i>Delete
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td class="px-4 py-3 text-sm text-gray-500" colspan="6">No instances available.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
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
                                <form method="POST" action="{{ route('instances.add', $equipment) }}">
                                    @csrf
                                    <button type="submit" class="w-full px-3 py-2 bg-gray-100 text-gray-800 rounded-md hover:bg-gray-200 transition duration-200 text-sm border border-gray-200">
                                        <i class="fas fa-plus mr-2"></i>Add Instance
                                    </button>
                                </form>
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
    @foreach($equipment->instances as $instance)
        <x-confirmation-modal 
            id="delete-instance-{{ $instance->id }}"
            title="Delete Instance"
            message="Delete instance '{{ $instance->instance_code }}'? This cannot be undone."
            confirmText="Delete Instance"
            cancelText="Cancel"
        />
    @endforeach
    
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
            if (modalId.startsWith('delete-instance-')) {
                const instanceId = modalId.replace('delete-instance-', '');
                const form = document.getElementById('delete-instance-form-' + instanceId);
                if (form) {
                    form.submit();
                }
            }
        });
    </script>
</x-app-layout>
