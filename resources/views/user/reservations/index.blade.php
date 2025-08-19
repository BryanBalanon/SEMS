<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            @if(Auth::user()->isManager() || Auth::user()->isAdmin())
                {{ __('Manage Reservations') }}
            @else
                {{ __('My Reservations') }}
            @endif
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header with Create Button -->
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-900">
                    @if(Auth::user()->isManager() || Auth::user()->isAdmin())
                        Equipment Reservations Management
                    @else
                        Equipment Reservations
                    @endif
                </h1>
                @if(!Auth::user()->isManager() && !Auth::user()->isAdmin())
                    <a href="{{ route('reservations.create') }}" 
                       class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
                        Make New Reservation
                    </a>
                @endif
            </div>

            <!-- Filters -->
            <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
                <form method="GET" action="{{ route('reservations.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select name="status" id="status" class="w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                            <option value="">All Statuses</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="denied" {{ request('status') == 'denied' ? 'selected' : '' }}>Denied</option>
                            <option value="picked_up" {{ request('status') == 'picked_up' ? 'selected' : '' }}>Picked Up</option>
                            <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>Returned</option>
                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="date_from" class="block text-sm font-medium text-gray-700 mb-1">From Date</label>
                        <input type="date" name="date_from" id="date_from" value="{{ request('date_from') }}"
                               class="w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                    </div>
                    
                    <div>
                        <label for="date_to" class="block text-sm font-medium text-gray-700 mb-1">To Date</label>
                        <input type="date" name="date_to" id="date_to" value="{{ request('date_to') }}"
                               class="w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                    </div>
                    
                    <div class="flex items-end">
                        <button type="submit" class="w-full bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
                            Filter
                        </button>
                    </div>
                </form>
            </div>

            <!-- Reservations List -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden">
                @if($reservations->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    @if(Auth::user()->isManager() || Auth::user()->isAdmin())
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Borrower
                                        </th>
                                    @endif
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Equipment
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Requested Date
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Pickup Date
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($reservations as $reservation)
                                    <tr class="hover:bg-gray-50">
                                        @if(Auth::user()->isManager() || Auth::user()->isAdmin())
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $reservation->user ? $reservation->user->name : ($reservation->name ?? 'Guest User') }}
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    {{ $reservation->user ? $reservation->user->email : ($reservation->email ?? 'No email') }}
                                                </div>
                                                @if($reservation->user && $reservation->user->department)
                                                    <div class="text-xs text-gray-400">
                                                        {{ $reservation->user->department }}
                                                    </div>
                                                @endif
                                            </td>
                                        @endif
                                        
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10">
                                                    @if($reservation->items->first() && $reservation->items->first()->equipment->primary_image)
                                                        <img class="h-10 w-10 rounded-full object-cover" 
                                                             src="{{ Storage::url($reservation->items->first()->equipment->primary_image->image_path) }}" 
                                                             alt="{{ $reservation->items->first()->equipment->name }}">
                                                    @else
                                                        <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                                                            <svg class="h-6 w-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                                            </svg>
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900">
                                                        {{ $reservation->items->count() }} item(s)
                                                    </div>
                                                    <div class="text-sm text-gray-500">
                                                        @foreach($reservation->items->take(2) as $item)
                                                            {{ $item->equipment->name }}{{ !$loop->last ? ', ' : '' }}
                                                        @endforeach
                                                        @if($reservation->items->count() > 2)
                                                            +{{ $reservation->items->count() - 2 }} more
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-2 py-1 text-xs rounded-full 
                                                @if($reservation->status === 'pending') bg-yellow-100 text-yellow-800
                                                @elseif($reservation->status === 'approved') bg-green-100 text-green-800
                                                @elseif($reservation->status === 'denied') bg-red-100 text-red-800
                                                @elseif($reservation->status === 'picked_up') bg-blue-100 text-blue-800
                                                @elseif($reservation->status === 'returned') bg-purple-100 text-purple-800
                                                @else bg-gray-100 text-gray-800
                                                @endif">
                                                {{ ucfirst($reservation->status) }}
                                            </span>
                                        </td>
                                        
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $reservation->created_at->format('M d, Y') }}
                                        </td>
                                        
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            @if($reservation->pickup_date)
                                                {{ $reservation->pickup_date->format('M d, Y') }}
                                            @else
                                                <span class="text-gray-400">Not set</span>
                                            @endif
                                        </td>
                                        
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <a href="{{ route('reservations.show', $reservation) }}" 
                                               class="text-red-600 hover:text-red-900 mr-3">
                                                View
                                            </a>
                                            
                                            @if(Auth::user()->isManager() || Auth::user()->isAdmin())
                                                @if($reservation->status === 'pending')
                                                    <button type="button" 
                                                            onclick="showConfirmationModal('approve-modal-{{ $reservation->id }}')"
                                                            class="text-green-600 hover:text-green-900">
                                                        Approve
                                                    </button>
                                                    
                                                    <!-- Hidden form for approval -->
                                                    <form id="approve-form-{{ $reservation->id }}" 
                                                          method="POST" 
                                                          action="{{ route('reservations.update', $reservation) }}" 
                                                          class="hidden">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="status" value="approved">
                                                    </form>
                                                    
                                                    <!-- Confirmation Modal for Approval -->
                                                    <x-confirmation-modal 
                                                        id="approve-modal-{{ $reservation->id }}"
                                                        title="Approve Reservation"
                                                        message="Are you sure you want to approve this reservation?"
                                                        confirmText="Approve"
                                                        cancelText="Cancel"
                                                        confirmClass="bg-green-600 hover:bg-green-700"
                                                    />
                                                    
                                                    <button type="button" 
                                                            onclick="showConfirmationModal('deny-modal-{{ $reservation->id }}')"
                                                            class="text-red-600 hover:text-red-900 ml-2">
                                                        Deny
                                                    </button>
                                                    
                                                    <!-- Hidden form for denial -->
                                                    <form id="deny-form-{{ $reservation->id }}" 
                                                          method="POST" 
                                                          action="{{ route('reservations.update', $reservation) }}" 
                                                          class="hidden">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="status" value="denied">
                                                    </form>
                                                    
                                                    <!-- Confirmation Modal for Denial -->
                                                    <x-confirmation-modal 
                                                        id="deny-modal-{{ $reservation->id }}"
                                                        title="Deny Reservation"
                                                        message="Are you sure you want to deny this reservation?"
                                                        confirmText="Deny"
                                                        cancelText="Cancel"
                                                        confirmClass="bg-red-600 hover:bg-red-700"
                                                    />
                                                @elseif($reservation->status === 'approved')
                                                    <button type="button" 
                                                            onclick="showConfirmationModal('picked-up-modal-{{ $reservation->id }}')"
                                                            class="text-blue-600 hover:text-blue-900">
                                                        Picked Up
                                                    </button>
                                                    
                                                    <!-- Hidden form for picked up -->
                                                    <form id="picked-up-form-{{ $reservation->id }}" 
                                                          method="POST" 
                                                          action="{{ route('reservations.update', $reservation) }}" 
                                                          class="hidden">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="status" value="picked_up">
                                                    </form>
                                                    
                                                    <!-- Confirmation Modal for Picked Up -->
                                                    <x-confirmation-modal 
                                                        id="picked-up-modal-{{ $reservation->id }}"
                                                        title="Mark as Picked Up"
                                                        message="Are you sure you want to mark this reservation as picked up?"
                                                        confirmText="Mark as Picked Up"
                                                        cancelText="Cancel"
                                                        confirmClass="bg-blue-600 hover:bg-blue-700"
                                                    />
                                                @elseif($reservation->status === 'picked_up')
                                                    <button type="button" 
                                                            onclick="showConfirmationModal('returned-modal-{{ $reservation->id }}')"
                                                            class="text-purple-600 hover:text-purple-900">
                                                        Returned
                                                    </button>
                                                    
                                                    <!-- Hidden form for returned -->
                                                    <form id="returned-form-{{ $reservation->id }}" 
                                                          method="POST" 
                                                          action="{{ route('reservations.update', $reservation) }}" 
                                                          class="hidden">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="status" value="returned">
                                                    </form>
                                                    
                                                    <!-- Confirmation Modal for Returned -->
                                                    <x-confirmation-modal 
                                                        id="returned-modal-{{ $reservation->id }}"
                                                        title="Mark as Returned"
                                                        message="Are you sure you want to mark this reservation as returned?"
                                                        confirmText="Mark as Returned"
                                                        cancelText="Cancel"
                                                        confirmClass="bg-purple-600 hover:bg-purple-700"
                                                    />
                                                @endif
                                            @else
                                                @if($reservation->status === 'pending')
                                                    <button type="button" 
                                                            onclick="showConfirmationModal('cancel-reservation-modal-{{ $reservation->id }}')"
                                                            class="text-red-600 hover:text-red-900">
                                                        Cancel
                                                    </button>
                                                    
                                                    <!-- Hidden form for cancellation -->
                                                    <form id="cancel-reservation-form-{{ $reservation->id }}" 
                                                          method="POST" 
                                                          action="{{ route('reservations.destroy', $reservation) }}" 
                                                          class="hidden">
                                                        @csrf
                                                        @method('DELETE')
                                                    </form>
                                                    
                                                    <!-- Confirmation Modal for Cancellation -->
                                                    <x-confirmation-modal 
                                                        id="cancel-reservation-modal-{{ $reservation->id }}"
                                                        title="Cancel Reservation"
                                                        message="Are you sure you want to cancel this reservation? This action cannot be undone."
                                                        confirmText="Cancel Reservation"
                                                        cancelText="Keep Reservation"
                                                        confirmClass="bg-red-600 hover:bg-red-700"
                                                    />
                                                @endif
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Pagination -->
                    @if($reservations->hasPages())
                        <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                            {{ $reservations->links() }}
                        </div>
                    @endif
                @else
                    <div class="text-center py-12">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900">No reservations found</h3>
                        <p class="mt-1 text-sm text-gray-500">
                            @if(request('status') || request('date_from') || request('date_to'))
                                Try adjusting your filters or 
                            @endif
                            @if(Auth::user()->isManager() || Auth::user()->isAdmin())
                                There are no reservations to manage at the moment.
                            @else
                                Get started by making your first equipment reservation.
                            @endif
                        </p>
                        @if(!Auth::user()->isManager() && !Auth::user()->isAdmin())
                            <div class="mt-6">
                                <a href="{{ route('reservations.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700">
                                    Make Reservation
                                </a>
                            </div>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <script>
        // Listen for confirmation events
        document.addEventListener('confirm-delete', function(event) {
            const modalId = event.detail.modalId;
            
            // Handle approval
            if (modalId.startsWith('approve-modal-')) {
                const reservationId = modalId.replace('approve-modal-', '');
                const form = document.getElementById('approve-form-' + reservationId);
                if (form) {
                    form.submit();
                }
            }
            
            // Handle denial
            if (modalId.startsWith('deny-modal-')) {
                const reservationId = modalId.replace('deny-modal-', '');
                const form = document.getElementById('deny-form-' + reservationId);
                if (form) {
                    form.submit();
                }
            }
            
            // Handle picked up
            if (modalId.startsWith('picked-up-modal-')) {
                const reservationId = modalId.replace('picked-up-modal-', '');
                const form = document.getElementById('picked-up-form-' + reservationId);
                if (form) {
                    form.submit();
                }
            }
            
            // Handle returned
            if (modalId.startsWith('returned-modal-')) {
                const reservationId = modalId.replace('returned-modal-', '');
                const form = document.getElementById('returned-form-' + reservationId);
                if (form) {
                    form.submit();
                }
            }
            
            // Handle cancellation
            if (modalId.startsWith('cancel-reservation-modal-')) {
                const reservationId = modalId.replace('cancel-reservation-modal-', '');
                const form = document.getElementById('cancel-reservation-form-' + reservationId);
                if (form) {
                    form.submit();
                }
            }
        });
    </script>
</x-app-layout>
