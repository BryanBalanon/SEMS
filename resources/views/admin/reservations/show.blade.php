<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reservation Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Back Button -->
            <div class="mb-6">
                <a href="{{ route('admin.reservations') }}" class="text-red-600 hover:text-red-800">
                    ← Back to Reservations
                </a>
            </div>

            <!-- Reservation Information -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Reservation #{{ $reservation->reservation_code }}</h3>
                            <p class="text-sm text-gray-500">Created {{ $reservation->created_at->format('M d, Y H:i') }}</p>
                        </div>
                        <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full
                            {{ $reservation->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                               ($reservation->status === 'approved' ? 'bg-green-100 text-green-800' : 
                               ($reservation->status === 'denied' ? 'bg-red-100 text-red-800' : 
                               ($reservation->status === 'picked_up' ? 'bg-blue-100 text-blue-800' : 
                               ($reservation->status === 'returned' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800')))) }}">
                            {{ ucfirst($reservation->status) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- User Information -->
                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-3">User Information</h4>
                            <div class="space-y-2">
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Name:</span>
                                    <span class="text-sm text-gray-900 ml-2">
                                        {{ $reservation->user ? $reservation->user->name : $reservation->name }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Email:</span>
                                    <span class="text-sm text-gray-900 ml-2">
                                        {{ $reservation->user ? $reservation->user->email : $reservation->email }}
                                    </span>
                                </div>
                                @if($reservation->contact_number)
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Contact:</span>
                                    <span class="text-sm text-gray-900 ml-2">{{ $reservation->contact_number }}</span>
                                </div>
                                @endif
                                @if($reservation->department)
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Department:</span>
                                    <span class="text-sm text-gray-900 ml-2">{{ $reservation->department }}</span>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Reservation Details -->
                        <div>
                            <h4 class="text-md font-medium text-gray-900 mb-3">Reservation Details</h4>
                            <div class="space-y-2">
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Borrow Date:</span>
                                    <span class="text-sm text-gray-900 ml-2">{{ $reservation->borrow_date->format('M d, Y') }}</span>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Return Date:</span>
                                    <span class="text-sm text-gray-900 ml-2">{{ $reservation->return_date->format('M d, Y') }}</span>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Reason:</span>
                                    <span class="text-sm text-gray-900 ml-2">{{ $reservation->reason }}</span>
                                </div>
                                @if($reservation->additional_details)
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Additional Details:</span>
                                    <span class="text-sm text-gray-900 ml-2">{{ $reservation->additional_details }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Equipment Items -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6">
                    <h4 class="text-md font-medium text-gray-900 mb-4">Equipment Items</h4>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Equipment</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity Requested</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity Approved</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Available</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($reservation->items as $item)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $item->equipment->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $item->equipment->model }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $item->equipment->category->name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $item->quantity_requested }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $item->quantity_approved }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            {{ $item->equipment->quantity_available }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Update Status -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h4 class="text-md font-medium text-gray-900 mb-4">Update Reservation Status</h4>
                    
                    <form method="POST" action="{{ route('admin.reservations.update', $reservation) }}" class="space-y-4">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                <select name="status" id="status" required
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                    <option value="pending" {{ $reservation->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ $reservation->status === 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="denied" {{ $reservation->status === 'denied' ? 'selected' : '' }}>Denied</option>
                                    <option value="picked_up" {{ $reservation->status === 'picked_up' ? 'selected' : '' }}>Picked Up</option>
                                    <option value="returned" {{ $reservation->status === 'returned' ? 'selected' : '' }}>Returned</option>
                                    <option value="completed" {{ $reservation->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="pickup_date" class="block text-sm font-medium text-gray-700 mb-1">Pickup Date (Optional)</label>
                                <input type="date" name="pickup_date" id="pickup_date" value="{{ $reservation->pickup_date ? $reservation->pickup_date->format('Y-m-d') : '' }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">
                            </div>
                        </div>
                        
                        <div>
                            <label for="remarks" class="block text-sm font-medium text-gray-700 mb-1">Remarks (Optional)</label>
                            <textarea name="remarks" id="remarks" rows="3" 
                                      placeholder="Add any remarks or notes about this reservation..."
                                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500">{{ $reservation->remarks }}</textarea>
                        </div>
                        
                        <div class="flex justify-end">
                            <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition duration-200">
                                Update Reservation
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
