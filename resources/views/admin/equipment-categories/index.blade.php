<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Equipment Categories') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header with Create Button -->
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Manage Equipment Categories</h3>
                <a href="{{ route('equipment-categories.create') }}" 
                   class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition duration-200">
                    <i class="fas fa-plus mr-2"></i>Add Category
                </a>
            </div>

            <!-- Categories Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($categories->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>

                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Equipment Count</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($categories as $category)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">{{ $category->name }}</div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm text-gray-900">
                                                    {{ Str::limit($category->description, 100) ?: 'No description' }}
                                                </div>
                                            </td>

                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">
                                                    {{ $category->equipment_count }} equipment
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex space-x-2">
                                                    <a href="{{ route('equipment-categories.edit', $category) }}" 
                                                       class="text-indigo-600 hover:text-indigo-900">
                                                        <i class="fas fa-edit mr-1"></i>Edit
                                                    </a>
                                                    @if($category->equipment_count == 0)
                                                        <button type="button" 
                                                                onclick="showConfirmationModal('delete-modal-{{ $category->id }}')"
                                                                class="text-red-600 hover:text-red-900 ml-2">
                                                            <i class="fas fa-trash mr-1"></i>Delete
                                                        </button>
                                                        
                                                        <!-- Hidden form for deletion -->
                                                        <form id="delete-form-{{ $category->id }}" 
                                                              method="POST" 
                                                              action="{{ route('equipment-categories.destroy', $category) }}" 
                                                              class="hidden">
                                                            @csrf
                                                            @method('DELETE')
                                                        </form>
                                                        
                                                        <!-- Confirmation Modal -->
                                                        <x-confirmation-modal 
                                                            id="delete-modal-{{ $category->id }}"
                                                            title="Delete Category"
                                                            message="Are you sure you want to delete '{{ $category->name }}'? This action cannot be undone."
                                                            confirmText="Delete Category"
                                                            cancelText="Cancel"
                                                        />
                                                    @else
                                                        <span class="text-gray-400 cursor-not-allowed ml-2" title="Cannot delete category with existing equipment">
                                                            <i class="fas fa-trash mr-1"></i>Delete
                                                        </span>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Pagination -->
                        <div class="mt-6">
                            {{ $categories->links() }}
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No categories found</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by creating your first equipment category.</p>
                            <div class="mt-6">
                                <a href="{{ route('equipment-categories.create') }}" 
                                   class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700">
                                    <i class="fas fa-plus mr-2"></i>Add Category
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Listen for confirmation events
        document.addEventListener('confirm-delete', function(event) {
            const modalId = event.detail.modalId;
            const categoryId = modalId.replace('delete-modal-', '');
            const form = document.getElementById('delete-form-' + categoryId);
            
            if (form) {
                form.submit();
            }
        });
    </script>
</x-app-layout>
