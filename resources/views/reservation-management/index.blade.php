<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reservation Management') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Manage All Reservations</h3>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 gap-4 mb-6">
                <div class="bg-white p-4 rounded-lg shadow-sm">
                    <div class="text-sm font-medium text-gray-500">Total</div>
                    <div class="text-2xl font-bold text-gray-900">{{ $totalReservations }}</div>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-sm">
                    <div class="text-sm font-medium text-gray-500">Pending</div>
                    <div class="text-2xl font-bold text-yellow-600">{{ $pendingReservations }}</div>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-sm">
                    <div class="text-sm font-medium text-gray-500">Approved</div>
                    <div class="text-2xl font-bold text-green-600">{{ $approvedReservations }}</div>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-sm">
                    <div class="text-sm font-medium text-gray-500">Denied</div>
                    <div class="text-2xl font-bold text-red-600">{{ $deniedReservations }}</div>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-sm">
                    <div class="text-sm font-medium text-gray-500">Picked Up</div>
                    <div class="text-2xl font-bold text-blue-600">{{ $pickedUpReservations }}</div>
                </div>
                <div class="bg-white p-4 rounded-lg shadow-sm">
                    <div class="text-sm font-medium text-gray-500">Completed</div>
                    <div class="text-2xl font-bold text-purple-600">{{ $completedReservations }}</div>
                </div>
            </div>

            <!-- Search and Filters -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('reservation-management.index') }}" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                    <option value="">All Statuses</option>
                                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="denied" {{ request('status') === 'denied' ? 'selected' : '' }}>Denied</option>
                                    <option value="picked_up" {{ request('status') === 'picked_up' ? 'selected' : '' }}>Picked Up</option>
                                    <option value="returned" {{ request('status') === 'returned' ? 'selected' : '' }}>Returned</option>
                                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">User</label>
                                <input type="text" name="user" value="{{ request('user') }}"
                                       placeholder="Name or email..."
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Equipment</label>
                                <input type="text" name="equipment" value="{{ request('equipment') }}"
                                       placeholder="Equipment name..."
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
                                <label class="block text-sm font-medium text-gray-700 mb-1">Date From</label>
                                <input type="date" name="date_from" value="{{ request('date_from') }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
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

            <!-- Bulk Actions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4">Bulk Actions</h4>
                    <form method="POST" action="{{ route('reservation-management.bulk-update') }}" id="bulkForm">
                        @csrf
                        <div class="flex items-center space-x-4">
                            <select name="status" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                <option value="">Select Action</option>
                                <option value="approved">Approve Selected</option>
                                <option value="denied">Deny Selected</option>
                                <option value="picked_up">Mark as Picked Up</option>
                                <option value="returned">Mark as Returned</option>
                                <option value="completed">Mark as Completed</option>
                            </select>
                            <input type="text" name="remarks" placeholder="Optional remarks..."
                                   class="flex-1 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition duration-200" onclick="return validateBulkForm()">
                                Apply to Selected
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Generate Report (Date Range) -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('reservation-management.generate-pdf') }}" class="grid grid-cols-1 md:grid-cols-8 gap-4 items-end">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">From</label>
                            <input type="date" name="date_from" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">To</label>
                            <input type="date" name="date_to" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Borrow From</label>
                            <input type="date" name="borrow_date_from" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Borrow To</label>
                            <input type="date" name="borrow_date_to" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                        </div>
                        <div class="md:col-span-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Quick Range</label>
                            <select onchange="applyQuickRange(this)" class="w-full px-3 py-2 border border-gray-300 rounded-md">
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
                            const days=parseInt(sel.value||0); if(!days) return; const to=new Date(); const from=new Date(); from.setDate(to.getDate()-days);
                            document.querySelector('input[name="date_from"]').value=from.toISOString().slice(0,10);
                            document.querySelector('input[name="date_to"]').value=to.toISOString().slice(0,10);
                        }
                    </script>
                </div>
            </div>

            <!-- Reservations Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($reservations->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reservation</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Equipment</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Dates</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($reservations as $reservation)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <input type="checkbox" name="reservation_ids[]" value="{{ $reservation->id }}" 
                                                       form="bulkForm" class="reservation-checkbox rounded border-gray-300 text-red-600 focus:ring-red-500">
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">{{ $reservation->reservation_code }}</div>
                                                <div class="text-sm text-gray-500">{{ $reservation->created_at->format('M d, Y H:i') }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $reservation->user ? $reservation->user->name : ($reservation->name ?? 'Guest User') }}
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    {{ $reservation->user ? $reservation->user->email : ($reservation->email ?? 'No email') }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">{{ $reservation->items->count() }} item(s)</div>
                                                <div class="text-sm text-gray-500">
                                                    @foreach($reservation->items->take(2) as $item)
                                                        {{ $item->equipment->name }}{{ !$loop->last ? ', ' : '' }}
                                                    @endforeach
                                                    @if($reservation->items->count() > 2)
                                                        +{{ $reservation->items->count() - 2 }} more
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                                    {{ $reservation->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                                       ($reservation->status === 'approved' ? 'bg-green-100 text-green-800' : 
                                                       ($reservation->status === 'denied' ? 'bg-red-100 text-red-800' : 
                                                       ($reservation->status === 'picked_up' ? 'bg-blue-100 text-blue-800' : 
                                                       ($reservation->status === 'returned' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800')))) }}">
                                                    {{ ucfirst($reservation->status) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">
                                                    <div>From: {{ $reservation->borrow_date->format('M d, Y') }}</div>
                                                    <div>To: {{ $reservation->return_date->format('M d, Y') }}</div>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <div class="flex flex-wrap gap-2">
                                                    <a href="{{ route('reservation-management.show', $reservation) }}" 
                                                       class="inline-flex items-center px-3 py-1.5 rounded-md bg-blue-50 text-blue-700 hover:bg-blue-100 border border-blue-200 transition">
                                                        <i class="fas fa-eye mr-1.5"></i>View
                                                    </a>
                                                    <a href="{{ route('reservation-management.edit', $reservation) }}" 
                                                       class="inline-flex items-center px-3 py-1.5 rounded-md bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-200 transition">
                                                        <i class="fas fa-edit mr-1.5"></i>Edit
                                                    </a>
                                                    @if($reservation->status === 'picked_up')
                                                        <a href="{{ route('equipment-returns.return-form', $reservation) }}" 
                                                           class="inline-flex items-center px-3 py-1.5 rounded-md bg-green-50 text-green-700 hover:bg-green-100 border border-green-200 transition">
                                                            <i class="fas fa-undo mr-1.5"></i>Process Return
                                                        </a>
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
                            {{ $reservations->links() }}
                        </div>
                    @else
                        <div class="text-center py-8">
                            <svg class="mx-auto h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No reservations found</h3>
                            <p class="mt-1 text-sm text-gray-500">Try adjusting your search criteria.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        // Select all functionality
        document.getElementById('selectAll').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.reservation-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });

        // Update select all when individual checkboxes change
        document.querySelectorAll('.reservation-checkbox').forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const allChecked = document.querySelectorAll('.reservation-checkbox:checked').length;
                const totalCheckboxes = document.querySelectorAll('.reservation-checkbox').length;
                document.getElementById('selectAll').checked = allChecked === totalCheckboxes;
                document.getElementById('selectAll').indeterminate = allChecked > 0 && allChecked < totalCheckboxes;
            });
        });

        // Validate bulk form before submission
        function validateBulkForm() {
            const selectedCheckboxes = document.querySelectorAll('.reservation-checkbox:checked');
            const statusSelect = document.querySelector('select[name="status"]');
            
            if (selectedCheckboxes.length === 0) {
                alert('Please select at least one reservation to update.');
                return false;
            }
            
            if (!statusSelect.value) {
                alert('Please select an action to perform.');
                return false;
            }
            
            return true;
        }
    </script>
</x-app-layout>
