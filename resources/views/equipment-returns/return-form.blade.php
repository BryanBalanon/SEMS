<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Process Equipment Return') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Reservation Details</h3>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="font-medium">Reservation Code:</span> {{ $reservation->reservation_code }}
                            </div>
                            <div>
                                <span class="font-medium">User:</span> {{ $reservation->user ? $reservation->user->name : ($reservation->name ?? 'Guest User') }}
                            </div>
                            <div>
                                <span class="font-medium">Borrow Date:</span> {{ $reservation->borrow_date->format('M d, Y') }}
                            </div>
                            <div>
                                <span class="font-medium">Return Date:</span> {{ $reservation->return_date->format('M d, Y') }}
                            </div>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('equipment-returns.process', $reservation) }}">
                        @csrf
                        
                        <div class="space-y-6">
                            @foreach($reservation->items as $item)
                                @if($item->equipment)
                                    <div class="border-2 border-blue-200 rounded-lg p-6 bg-gradient-to-r from-blue-50 to-indigo-50 shadow-sm">
                                        <div class="flex items-center justify-between mb-4">
                                            <h4 class="text-lg font-semibold text-blue-900">{{ $item->equipment->name }}</h4>
                                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm font-medium rounded-full">
                                                {{ $item->equipment->category->name ?? 'No Category' }}
                                            </span>
                                        </div>
                                        @if($item->instances && $item->instances->isNotEmpty())
                                            @foreach($item->instances as $assigned)
                                                <?php $instance = $assigned->equipmentInstance; ?>
                                        <div class="ml-4 mb-6 p-4 bg-white rounded-lg border border-gray-200 shadow-sm">
                                            <div class="flex items-center justify-between mb-3 p-3 bg-gray-100 rounded-lg">
                                                <div class="flex items-center space-x-3">
                                                    <span class="text-sm font-bold text-gray-700">Instance: {{ $instance?->instance_code }}</span>
                                                    <span class="px-2 py-1 text-xs font-medium rounded-full 
                                                        {{ $instance->condition === 'excellent' ? 'bg-green-100 text-green-800' : 
                                                           ($instance->condition === 'good' ? 'bg-blue-100 text-blue-800' : 
                                                           ($instance->condition === 'fair' ? 'bg-yellow-100 text-yellow-800' : 
                                                           ($instance->condition === 'needs_repair' ? 'bg-orange-100 text-orange-800' : 
                                                           ($instance->condition === 'damaged' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')))) }}">
                                                        Current: {{ ucfirst($instance->condition) }}
                                                    </span>
                                                </div>
                                                <div class="text-xs text-gray-500">
                                                    Location: {{ $instance?->location ?? 'Not specified' }}
                                                </div>
                                            </div>
                                            <input type="hidden" name="returns[{{ $instance?->id }}][equipment_instance_id]" value="{{ $instance?->id }}">
                                            
                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                                <div class="bg-green-50 p-3 rounded-lg border border-green-200">
                                                    <label class="block text-sm font-medium text-green-800 mb-1">Returned Condition</label>
                                                    <select name="returns[{{ $instance->id }}][returned_condition]" 
                                                            class="w-full px-3 py-2 border border-green-300 rounded-md focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 bg-white">
                                                        <option value="excellent">Excellent</option>
                                                        <option value="good">Good</option>
                                                        <option value="fair">Fair</option>
                                                        <option value="needs_repair">Needs Repair</option>
                                                        <option value="damaged">Damaged</option>
                                                        <option value="lost">Lost</option>
                                                    </select>
                                                </div>
                                                
                                                <!-- Per-instance return: quantities are implicit (1), so we remove quantity fields -->
                                                
                                                <div class="md:col-span-2 bg-gray-50 p-3 rounded-lg border border-gray-200">
                                                    <label class="block text-sm font-medium text-gray-800 mb-1">Condition Notes</label>
                                                    <textarea name="returns[{{ $instance->id }}][condition_notes]" rows="2"
                                                              placeholder="Describe the current condition..."
                                                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-500 focus:border-gray-500 bg-white"></textarea>
                                                </div>
                                                
                                                <div class="md:col-span-2 bg-red-50 p-3 rounded-lg border border-red-200">
                                                    <label class="block text-sm font-medium text-red-800 mb-1">Damage Description (if applicable)</label>
                                                    <textarea name="returns[{{ $instance->id }}][damage_description]" rows="2"
                                                              placeholder="Describe any damage..."
                                                              class="w-full px-3 py-2 border border-red-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 bg-white"></textarea>
                                                </div>
                                                
                                                <!-- Penalty fields removed as requested -->
                                            </div>
                                        </div>
                                            @endforeach
                                        @else
                                            <div class="ml-4 mb-4 p-3 bg-yellow-50 rounded border border-yellow-200">
                                                <p class="text-sm text-yellow-800">No assigned instances to return for this item.</p>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        <div class="flex justify-end mt-6">
                            <button type="submit" 
                                    class="px-6 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 transition duration-200">
                                Process Return
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
