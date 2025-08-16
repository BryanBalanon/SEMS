<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Back Button -->
            <div class="mb-6">
                <a href="{{ route('profile-user-management.index') }}" class="text-red-600 hover:text-red-800">
                    ← Back to User Management
                </a>
            </div>

            <!-- User Profile Header -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="h-16 w-16 rounded-full bg-gray-300 flex items-center justify-center">
                                <span class="text-xl font-medium text-gray-700">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </span>
                            </div>
                            <div>
                                <h3 class="text-2xl font-bold text-gray-900">{{ $user->name }}</h3>
                                <p class="text-gray-600">{{ $user->email }}</p>
                                <div class="flex items-center space-x-4 mt-2">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                        @if($user->role === 'admin') bg-red-100 text-red-800
                                        @elseif($user->role === 'manager') bg-yellow-100 text-yellow-800
                                        @else bg-blue-100 text-blue-800
                                        @endif">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                        @if($user->is_active) bg-green-100 text-green-800 @else bg-red-100 text-red-800 @endif">
                                        {{ $user->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                        @if($user->email_verified_at) bg-green-100 text-green-800 @else bg-yellow-100 text-yellow-800 @endif">
                                        {{ $user->email_verified_at ? 'Verified' : 'Unverified' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <a href="{{ route('profile-user-management.edit', $user) }}" 
                               class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition duration-200">
                                <i class="fas fa-edit mr-2"></i>Edit User
                            </a>
                            @if($user->id !== auth()->id())
                                <button type="button" 
                                        onclick="showConfirmationModal('delete-modal')"
                                        class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition duration-200">
                                    <i class="fas fa-trash mr-2"></i>Delete User
                                </button>
                                
                                <!-- Hidden form for deletion -->
                                <form id="delete-form" 
                                      method="POST" 
                                      action="{{ route('profile-user-management.destroy', $user) }}" 
                                      class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                
                                <!-- Confirmation Modal -->
                                <x-confirmation-modal 
                                    id="delete-modal"
                                    title="Delete User"
                                    message="Are you sure you want to delete '{{ $user->name }}'? This action cannot be undone."
                                    confirmText="Delete User"
                                    cancelText="Cancel"
                                />
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Information and Statistics -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
                <!-- User Information -->
                <div class="lg:col-span-1">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4">User Information</h4>
                            <div class="space-y-3">
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Department:</span>
                                    <p class="text-sm text-gray-900">{{ $user->department ?: 'Not specified' }}</p>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Contact Number:</span>
                                    <p class="text-sm text-gray-900">{{ $user->contact_number ?: 'Not specified' }}</p>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Member Since:</span>
                                    <p class="text-sm text-gray-900">{{ $user->created_at->format('M d, Y') }}</p>
                                </div>
                                <div>
                                    <span class="text-sm font-medium text-gray-500">Last Updated:</span>
                                    <p class="text-sm text-gray-900">{{ $user->updated_at->format('M d, Y') }}</p>
                                </div>
                                @if($user->email_verified_at)
                                    <div>
                                        <span class="text-sm font-medium text-gray-500">Email Verified:</span>
                                        <p class="text-sm text-gray-900">{{ $user->email_verified_at->format('M d, Y H:i') }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Statistics -->
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h4 class="text-lg font-semibold text-gray-900 mb-4">Activity Statistics</h4>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-blue-600">{{ $stats['total_reservations'] }}</div>
                                    <div class="text-sm text-gray-600">Total Reservations</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-yellow-600">{{ $stats['pending_reservations'] }}</div>
                                    <div class="text-sm text-gray-600">Pending Reservations</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-green-600">{{ $stats['approved_reservations'] }}</div>
                                    <div class="text-sm text-gray-600">Approved Reservations</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-purple-600">{{ $stats['total_wishlists'] }}</div>
                                    <div class="text-sm text-gray-600">Wishlist Items</div>
                                </div>
                            </div>
                            <div class="mt-4 pt-4 border-t border-gray-200">
                                <div class="text-sm text-gray-600">
                                    <span class="font-medium">Last Activity:</span> 
                                    {{ $stats['last_activity']->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Reservations -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h4 class="text-lg font-semibold text-gray-900">Recent Reservations</h4>
                            <a href="{{ route('profile-user-management.activity', $user) }}" 
                               class="text-sm text-red-600 hover:text-red-800">View All</a>
                        </div>
                        @if($recentReservations->count() > 0)
                            <div class="space-y-3">
                                @foreach($recentReservations as $reservation)
                                    <div class="border rounded-lg p-3">
                                        <div class="flex justify-between items-start">
                                            <div class="flex-1">
                                                <div class="flex items-center space-x-2 mb-1">
                                                    <span class="px-2 py-1 text-xs rounded-full 
                                                        @if($reservation->status === 'pending') bg-yellow-100 text-yellow-800
                                                        @elseif($reservation->status === 'approved') bg-green-100 text-green-800
                                                        @elseif($reservation->status === 'denied') bg-red-100 text-red-800
                                                        @else bg-gray-100 text-gray-800
                                                        @endif">
                                                        {{ ucfirst($reservation->status) }}
                                                    </span>
                                                    <span class="text-xs text-gray-500">{{ $reservation->created_at->format('M d, Y') }}</span>
                                                </div>
                                                <div class="text-sm text-gray-900">
                                                    @foreach($reservation->items as $item)
                                                        <div class="flex items-center space-x-2">
                                                            <span class="text-gray-600">•</span>
                                                            <span>{{ $item->equipment->name }}</span>
                                                            <span class="text-gray-500">(Qty: {{ $item->quantity }})</span>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-4">
                                <p class="text-gray-500">No reservations found</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Recent Wishlists -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h4 class="text-lg font-semibold text-gray-900">Recent Wishlist Items</h4>
                            <a href="{{ route('profile-user-management.activity', $user) }}" 
                               class="text-sm text-red-600 hover:text-red-800">View All</a>
                        </div>
                        @if($recentWishlists->count() > 0)
                            <div class="space-y-3">
                                @foreach($recentWishlists as $wishlist)
                                    <div class="border rounded-lg p-3">
                                        <div class="flex justify-between items-start">
                                            <div class="flex-1">
                                                <div class="text-sm text-gray-500 mb-1">{{ $wishlist->created_at->format('M d, Y') }}</div>
                                                <div class="text-sm font-medium text-gray-900">{{ $wishlist->equipment->name }}</div>
                                                @if($wishlist->notes)
                                                    <div class="text-sm text-gray-600 mt-1">{{ $wishlist->notes }}</div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-4">
                                <p class="text-gray-500">No wishlist items found</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Listen for confirmation events
        document.addEventListener('confirm-delete', function(event) {
            const modalId = event.detail.modalId;
            const form = document.getElementById('delete-form');
            
            if (form) {
                form.submit();
            }
        });
    </script>
</x-app-layout>
