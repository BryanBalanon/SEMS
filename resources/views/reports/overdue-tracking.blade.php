<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Overdue Tracking Report') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8">
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Overdue Tracking Report</h3>
                        <p class="text-gray-600">Monitor overdue equipment returns and follow up with users</p>
                    </div>
                    <div class="flex space-x-3">
                        <a href="{{ route('reports.index') }}" 
                           class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600 transition duration-200">
                            <i class="fas fa-arrow-left mr-2"></i>Back to Reports
                        </a>
                        <a href="{{ route('reports.overdue-tracking', ['export' => 'pdf']) }}" 
                           class="bg-orange-600 text-white px-4 py-2 rounded-md hover:bg-orange-700 transition duration-200">
                            <i class="fas fa-download mr-2"></i>Export PDF
                        </a>
                    </div>
                </div>
            </div>

            <!-- Overdue Summary -->
            @if($overdueByDays->count() > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-chart-pie text-orange-600 mr-2"></i>
                            Overdue Summary by Days
                        </h4>
                        
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            @foreach($overdueByDays as $overdue)
                                <div class="bg-orange-50 rounded-lg p-4 text-center">
                                    <div class="text-sm font-medium text-orange-900">{{ $overdue->overdue_range }}</div>
                                    <div class="text-2xl font-bold text-orange-600">{{ $overdue->count }}</div>
                                    <div class="text-xs text-orange-500">overdue items</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <!-- Overdue Reservations -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                        <i class="fas fa-clock text-orange-600 mr-2"></i>
                        Overdue Reservations ({{ $overdueReservations->count() }} items)
                    </h4>
                    
                    @if($overdueReservations->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reservation Code</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Equipment</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Return Date</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Days Overdue</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($overdueReservations as $reservation)
                                        @php
                                            $daysOverdue = now()->diffInDays($reservation->return_date);
                                        @endphp
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $reservation->reservation_code }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $reservation->user->name ?? $reservation->name }}
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    {{ $reservation->user->email ?? $reservation->email }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                @foreach($reservation->items as $item)
                                                    <div class="text-sm text-gray-900">{{ $item->equipment->name }}</div>
                                                    <div class="text-sm text-gray-500">Qty: {{ $item->quantity_requested }}</div>
                                                @endforeach
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $reservation->return_date->format('M d, Y') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                                    @if($daysOverdue <= 7) bg-yellow-100 text-yellow-800
                                                    @elseif($daysOverdue <= 14) bg-orange-100 text-orange-800
                                                    @else bg-red-100 text-red-800 @endif">
                                                    {{ $daysOverdue }} days
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                                    @if($reservation->status == 'approved') bg-blue-100 text-blue-800
                                                    @else bg-green-100 text-green-800 @endif">
                                                    {{ ucfirst(str_replace('_', ' ', $reservation->status)) }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <a href="{{ route('reservation-management.show', $reservation) }}" 
                                                   class="text-blue-600 hover:text-blue-900">View</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-8">
                            <i class="fas fa-check-circle text-green-300 text-4xl mb-4"></i>
                            <p class="text-gray-500">No overdue reservations found.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Users with Overdue Items -->
            @if($usersWithOverdue->count() > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-users text-orange-600 mr-2"></i>
                            Users with Overdue Items
                        </h4>
                        
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Overdue Items</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($usersWithOverdue as $user)
                                        <tr class="hover:bg-gray-50">
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $user->email }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $user->department ?? 'N/A' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                                    {{ $user->reservations_count }} items
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                <a href="{{ route('profile-user-management.show', $user) }}" 
                                                   class="text-blue-600 hover:text-blue-900">View Profile</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Overdue Equipment -->
            @if($overdueEquipment->count() > 0)
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h4 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <i class="fas fa-box text-orange-600 mr-2"></i>
                            Equipment Currently Overdue
                        </h4>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            @foreach($overdueEquipment as $equipment)
                                <div class="border rounded-lg p-4 hover:shadow-md transition duration-200">
                                    <div class="flex justify-between items-start mb-2">
                                        <h5 class="font-medium text-gray-900">{{ $equipment->name }}</h5>
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                            {{ $equipment->reservation_items_count }} overdue
                                        </span>
                                    </div>
                                    <div class="text-sm text-gray-500 mb-2">{{ $equipment->category->name }}</div>
                                    <div class="text-sm text-gray-500 mb-2">
                                        Location: {{ $equipment->location ?? 'N/A' }}
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-xs text-gray-500">
                                            Available: {{ $equipment->quantity_available }}/{{ $equipment->quantity_total }}
                                        </span>
                                        <a href="{{ route('equipment-management.show', $equipment) }}" 
                                           class="text-xs text-blue-600 hover:text-blue-900">View Details</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
