<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Reservation') }} #{{ $reservation->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                                            <form method="POST" action="{{ route('reservation-management.update', $reservation) }}" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <!-- Reservation Details -->
                        <div class="border-b pb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Reservation Details</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Requested By</p>
                                    <p class="mt-1 text-sm text-gray-900">{{ $reservation->user ? $reservation->user->name : $reservation->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $reservation->user ? $reservation->user->email : $reservation->email }}</p>
                                </div>
                                
                                <div>
                                    <p class="text-sm font-medium text-gray-500">Request Date</p>
                                    <p class="mt-1 text-sm text-gray-900">{{ $reservation->created_at->format('M d, Y g:i A') }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Equipment Items -->
                        <div class="border-b pb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Equipment Items</h3>
                            <div class="space-y-4">
                                @foreach($reservation->items as $item)
                                    <div class="border rounded-lg p-4">
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <h4 class="font-medium text-gray-900">{{ $item->equipment->name }}</h4>
                                                <p class="text-sm text-gray-600">{{ $item->equipment->category->name }}</p>
                                                <p class="text-sm text-gray-500">Quantity: {{ $item->quantity_requested }}</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="text-sm text-gray-500">Available: {{ $item->equipment->quantity_available }}</p>
                                                <p class="text-sm text-gray-500">Total: {{ $item->equipment->quantity_total }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Status Update -->
                        <div class="border-b pb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Update Status</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="status" class="block text-sm font-medium text-gray-700">Status *</label>
                                    <select name="status" id="status" required
                                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                        <option value="pending" {{ $reservation->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="approved" {{ $reservation->status === 'approved' ? 'selected' : '' }}>Approved</option>
                                        <option value="denied" {{ $reservation->status === 'denied' ? 'selected' : '' }}>Denied</option>
                                        <option value="picked_up" {{ $reservation->status === 'picked_up' ? 'selected' : '' }}>Picked Up</option>
                                        <option value="returned" {{ $reservation->status === 'returned' ? 'selected' : '' }}>Returned</option>
                                        <option value="completed" {{ $reservation->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="pickup_date" class="block text-sm font-medium text-gray-700">Pickup Date</label>
                                    <input type="date" name="pickup_date" id="pickup_date" 
                                           value="{{ $reservation->pickup_date ? $reservation->pickup_date->format('Y-m-d') : '' }}"
                                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                    <p class="mt-1 text-sm text-gray-500">Set pickup date when approving reservation</p>
                                </div>
                            </div>
                        </div>

                        <!-- Remarks -->
                        <div class="border-b pb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Remarks</h3>
                            <div>
                                <label for="remarks" class="block text-sm font-medium text-gray-700">Manager Remarks</label>
                                <textarea name="remarks" id="remarks" rows="3"
                                          class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                          placeholder="Add any remarks or notes about this reservation...">{{ $reservation->remarks }}</textarea>
                                <p class="mt-1 text-sm text-gray-500">Optional remarks for the user</p>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex justify-end space-x-3">
                            <a href="{{ route('reservation-management.show', $reservation) }}" 
                               class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                                Update Reservation
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-show pickup date field when status is approved
        document.getElementById('status').addEventListener('change', function() {
            const pickupDateField = document.getElementById('pickup_date');
            if (this.value === 'approved') {
                pickupDateField.style.display = 'block';
                pickupDateField.required = true;
            } else {
                pickupDateField.style.display = 'block';
                pickupDateField.required = false;
            }
        });
    </script>
</x-app-layout>
