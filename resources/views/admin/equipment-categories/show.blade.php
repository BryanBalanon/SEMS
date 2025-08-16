<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Category Details') }}: {{ $category->name }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('equipment-categories.edit', $category) }}" 
                   class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition duration-200">
                    <i class="fas fa-edit mr-2"></i>Edit Category
                </a>
                <a href="{{ route('equipment-categories.index') }}" 
                   class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Categories
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Category Information -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Category Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Name:</label>
                                    <p class="text-sm text-gray-900">{{ $category->name }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Description:</label>
                                    <p class="text-sm text-gray-900">{{ $category->description ?: 'No description provided' }}</p>
                                </div>

                                <div>
                                    <label class="text-sm font-medium text-gray-500">Equipment Count:</label>
                                    <p class="text-sm text-gray-900">{{ $category->equipment->count() }} equipment</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Created:</label>
                                    <p class="text-sm text-gray-900">{{ $category->created_at->format('M d, Y \a\t g:i A') }}</p>
                                </div>
                                <div>
                                    <label class="text-sm font-medium text-gray-500">Last Updated:</label>
                                    <p class="text-sm text-gray-900">{{ $category->updated_at->format('M d, Y \a\t g:i A') }}</p>
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                            <div class="space-y-3">
                                <a href="{{ route('equipment-management.create') }}?category={{ $category->id }}" 
                                   class="block w-full px-4 py-3 bg-green-600 text-white rounded-md hover:bg-green-700 transition duration-200 text-center">
                                    <i class="fas fa-plus mr-2"></i>Add Equipment to This Category
                                </a>
                                <a href="{{ route('equipment-management.index') }}?category={{ $category->id }}" 
                                   class="block w-full px-4 py-3 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-200 text-center">
                                    <i class="fas fa-list mr-2"></i>View All Equipment in Category
                                </a>
                                @if($category->equipment->count() == 0)
                                    <button type="button" 
                                            onclick="showConfirmationModal('delete-modal-show')"
                                            class="w-full px-4 py-3 bg-red-600 text-white rounded-md hover:bg-red-700 transition duration-200">
                                        <i class="fas fa-trash mr-2"></i>Delete Category
                                    </button>
                                    
                                    <!-- Hidden form for deletion -->
                                    <form id="delete-form-show" 
                                          method="POST" 
                                          action="{{ route('equipment-categories.destroy', $category) }}" 
                                          class="hidden">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                    
                                    <!-- Confirmation Modal -->
                                    <x-confirmation-modal 
                                        id="delete-modal-show"
                                        title="Delete Category"
                                        message="Are you sure you want to delete '{{ $category->name }}'? This action cannot be undone."
                                        confirmText="Delete Category"
                                        cancelText="Cancel"
                                    />
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Equipment List -->
            @if($category->equipment->count() > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Equipment in This Category</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Brand</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Available</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($category->equipment as $equipment)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">{{ $equipment->name }}</div>
                                                @if($equipment->serial_number)
                                                    <div class="text-sm text-gray-500">SN: {{ $equipment->serial_number }}</div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ $equipment->brand ?: 'N/A' }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @if($equipment->is_active)
                                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                        Active
                                                    </span>
                                                @else
                                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                                        Inactive
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">
                                                    {{ $equipment->quantity_available }} / {{ $equipment->quantity_total }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <a href="{{ route('equipment-management.show', $equipment) }}" 
                                                       class="text-indigo-600 hover:text-indigo-900">
                                                        <i class="fas fa-eye mr-1"></i>View
                                                    </a>
                                                    <a href="{{ route('equipment-management.edit', $equipment) }}" 
                                                       class="text-blue-600 hover:text-blue-900">
                                                        <i class="fas fa-edit mr-1"></i>Edit
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No equipment in this category</h3>
                        <p class="mt-1 text-sm text-gray-500">Get started by adding equipment to this category.</p>
                        <div class="mt-6">
                            <a href="{{ route('equipment-management.create') }}?category={{ $category->id }}" 
                               class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700">
                                <i class="fas fa-plus mr-2"></i>Add Equipment
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
    
    <script>
        // Listen for confirmation events
        document.addEventListener('confirm-delete', function(event) {
            const modalId = event.detail.modalId;
            if (modalId === 'delete-modal-show') {
                const form = document.getElementById('delete-form-show');
                if (form) {
                    form.submit();
                }
            }
        });
    </script>
</x-app-layout>
