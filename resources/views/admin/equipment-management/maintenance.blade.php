<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Equipment Maintenance') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header with Actions -->
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Maintenance for: {{ $equipment->name }}</h3>
                    <p class="text-sm text-gray-600">{{ $equipment->model ?: 'No model' }} • {{ $equipment->category->name }}</p>
                </div>
                <div class="flex space-x-2">
                    <a href="{{ route('maintenance-management.create-record', $equipment) }}" 
                       class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition duration-200">
                        <i class="fas fa-plus mr-2"></i>Add Record
                    </a>
                    <a href="{{ route('equipment-management.show', $equipment) }}" 
                       class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-200">
                        <i class="fas fa-eye mr-2"></i>View Equipment
                    </a>
                    <a href="{{ route('equipment-management.index') }}" 
                       class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition duration-200">
                        <i class="fas fa-arrow-left mr-2"></i>Back
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Equipment Maintenance Info -->
                <div class="lg:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h4 class="text-md font-medium text-gray-900 mb-4">Maintenance Information</h4>
                            
                            <div class="space-y-4">
                                @if($equipment->next_maintenance_date)
                                    <div>
                                        <span class="text-sm text-gray-600">Next Maintenance:</span>
                                        <div class="mt-1">
                                            @if($equipment->next_maintenance_date <= now())
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                                    Overdue: {{ $equipment->next_maintenance_date->format('M d, Y') }}
                                                </span>
                                            @else
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                    Due: {{ $equipment->next_maintenance_date->format('M d, Y') }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                @if($equipment->maintenance_interval_days)
                                    <div>
                                        <span class="text-sm text-gray-600">Maintenance Interval:</span>
                                        <p class="text-sm font-medium text-gray-900">{{ $equipment->maintenance_interval_days }} days</p>
                                    </div>
                                @endif

                                @if($equipment->warranty_expiry)
                                    <div>
                                        <span class="text-sm text-gray-600">Warranty Expiry:</span>
                                        <div class="mt-1">
                                            @if($equipment->warranty_expiry <= now())
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                                    Expired: {{ $equipment->warranty_expiry->format('M d, Y') }}
                                                </span>
                                            @else
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                    Valid until: {{ $equipment->warranty_expiry->format('M d, Y') }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                <div>
                                    <span class="text-sm text-gray-600">Total Records:</span>
                                    <p class="text-sm font-medium text-gray-900">{{ $maintenanceRecords->count() }}</p>
                                </div>
                            </div>

                            <!-- Quick Actions -->
                            <div class="mt-6 pt-4 border-t border-gray-200">
                                <h5 class="text-sm font-medium text-gray-900 mb-3">Quick Actions</h5>
                                <div class="space-y-2">
                                    <a href="{{ route('maintenance-management.create-record', $equipment) }}" 
                                       class="block w-full px-3 py-2 text-sm text-center bg-green-600 text-white rounded-md hover:bg-green-700 transition duration-200">
                                        Add Maintenance Record
                                    </a>
                                    <a href="{{ route('maintenance-management.schedule') }}" 
                                       class="block w-full px-3 py-2 text-sm text-center bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-200">
                                        View Maintenance Schedule
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Maintenance Records -->
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex justify-between items-center mb-4">
                                <h4 class="text-md font-medium text-gray-900">Maintenance Records</h4>
                                <a href="{{ route('maintenance-management.create-record', $equipment) }}" 
                                   class="text-sm text-red-600 hover:text-red-800">
                                    <i class="fas fa-plus mr-1"></i>Add Record
                                </a>
                            </div>

                            @if($maintenanceRecords->count() > 0)
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Performed</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Technician</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cost</th>
                                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach($maintenanceRecords as $record)
                                                <tr>
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <div>
                                                            <div class="text-sm font-medium text-gray-900">{{ $record->maintenance_type }}</div>
                                                            <div class="text-sm text-gray-500">{{ Str::limit($record->description, 50) }}</div>
                                                        </div>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <div class="text-sm text-gray-900">{{ $record->maintenance_date->format('M d, Y') }}</div>
                                                        <div class="text-sm text-gray-500">{{ $record->created_at->format('g:i A') }}</div>
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                        {{ $record->performedBy ? $record->performedBy->name : 'Not specified' }}
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        @if($record->cost)
                                                            <span class="text-sm font-medium text-gray-900">${{ number_format($record->cost, 2) }}</span>
                                                        @else
                                                            <span class="text-sm text-gray-500">Not specified</span>
                                                        @endif
                                                    </td>
                                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                        <div class="flex space-x-2">
                                                            <a href="{{ route('maintenance-management.edit-record', $record) }}" 
                                                               class="text-indigo-600 hover:text-indigo-900">
                                                                <i class="fas fa-edit mr-1"></i>Edit
                                                            </a>
                                                            <button type="button" 
                                                                    onclick="showConfirmationModal('delete-maintenance-modal-{{ $record->id }}')"
                                                                    class="text-red-600 hover:text-red-900">
                                                                <i class="fas fa-trash mr-1"></i>Delete
                                                            </button>
                                                            
                                                            <!-- Hidden form for deletion -->
                                                            <form id="delete-maintenance-form-{{ $record->id }}" 
                                                                  method="POST" 
                                                                  action="{{ route('maintenance-management.delete-record', $record) }}" 
                                                                  class="hidden">
                                                                @csrf
                                                                @method('DELETE')
                                                            </form>
                                                            
                                                            <!-- Confirmation Modal -->
                                                            <x-confirmation-modal 
                                                                id="delete-maintenance-modal-{{ $record->id }}"
                                                                title="Delete Maintenance Record"
                                                                message="Are you sure you want to delete this maintenance record? This action cannot be undone."
                                                                confirmText="Delete Record"
                                                                cancelText="Cancel"
                                                            />
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- Pagination -->
                                @if($maintenanceRecords->hasPages())
                                    <div class="mt-6">
                                        {{ $maintenanceRecords->links() }}
                                    </div>
                                @endif
                            @else
                                <div class="text-center py-8">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900">No maintenance records</h3>
                                    <p class="mt-1 text-sm text-gray-500">Get started by adding your first maintenance record.</p>
                                    <div class="mt-6">
                                        <a href="{{ route('maintenance-management.create-record', $equipment) }}" 
                                           class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700">
                                            <i class="fas fa-plus mr-2"></i>Add Maintenance Record
                                        </a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Listen for confirmation events
        document.addEventListener('confirm-delete', function(event) {
            const modalId = event.detail.modalId;
            if (modalId.startsWith('delete-maintenance-modal-')) {
                const recordId = modalId.replace('delete-maintenance-modal-', '');
                const form = document.getElementById('delete-maintenance-form-' + recordId);
                if (form) {
                    form.submit();
                }
            }
        });
    </script>
</x-app-layout>
