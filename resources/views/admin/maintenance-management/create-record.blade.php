<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Maintenance Record') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <!-- Equipment Info -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Equipment Information</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="font-medium text-gray-700">Name:</span>
                                <span class="text-gray-900">{{ $equipment->name }}</span>
                            </div>
                            <div>
                                <span class="font-medium text-gray-700">Category:</span>
                                <span class="text-gray-900">{{ $equipment->category->name }}</span>
                            </div>
                            
                        </div>
                    </div>

                    <form method="POST" action="{{ route('maintenance-management.store-record', $equipment) }}" class="space-y-6">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="maintenance_type" class="block text-sm font-medium text-gray-700">Maintenance Type *</label>
                                <select name="maintenance_type" id="maintenance_type" required 
                                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                                    <option value="">Select maintenance type</option>
                                    <option value="routine" {{ old('maintenance_type') == 'routine' ? 'selected' : '' }}>Routine Maintenance</option>
                                    <option value="repair" {{ old('maintenance_type') == 'repair' ? 'selected' : '' }}>Repair</option>
                                    <option value="upgrade" {{ old('maintenance_type') == 'upgrade' ? 'selected' : '' }}>Upgrade</option>
                                    <option value="inspection" {{ old('maintenance_type') == 'inspection' ? 'selected' : '' }}>Inspection</option>
                                    <option value="calibration" {{ old('maintenance_type') == 'calibration' ? 'selected' : '' }}>Calibration</option>
                                </select>
                                @error('maintenance_type')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="performed_date" class="block text-sm font-medium text-gray-700">Performed Date *</label>
                                <input type="date" name="performed_date" id="performed_date" required 
                                       value="{{ old('performed_date', date('Y-m-d')) }}"
                                       max="{{ date('Y-m-d') }}"
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                                @error('performed_date')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">Description *</label>
                            <textarea name="description" id="description" rows="4" required 
                                      placeholder="Describe the maintenance work performed..."
                                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            
                        </div>
                        
                        <!-- Removed next maintenance, interval, and parts used per request -->
                        
                        
                        
                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700">Additional Notes</label>
                        <!-- Instances selection table -->
                        <div class="border-t border-gray-200 pt-6">
                            <h4 class="text-md font-medium text-gray-900 mb-3">Select Instances to Update</h4>
                            <div class="overflow-x-auto rounded-lg ring-1 ring-gray-200">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-2">
                                                <input type="checkbox" id="selectAllInstances" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                            </th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Current Condition</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">New Condition</th>
                                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Notes</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($equipment->instances as $inst)
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-4 py-2">
                                                    <input type="checkbox" name="instances[{{ $inst->id }}][id]" value="{{ $inst->id }}" class="instance-checkbox rounded border-gray-300 text-red-600 focus:ring-red-500">
                                                </td>
                                                <td class="px-4 py-2 text-sm text-gray-900">{{ $inst->instance_code }}</td>
                                                <td class="px-4 py-2 text-sm">
                                                    <span class="inline-flex px-2 py-0.5 text-xs rounded-full {{ $inst->condition === 'excellent' ? 'bg-green-100 text-green-800' : ($inst->condition === 'good' ? 'bg-blue-100 text-blue-800' : ($inst->condition === 'fair' ? 'bg-yellow-100 text-yellow-800' : ($inst->condition === 'needs_repair' ? 'bg-orange-100 text-orange-800' : ($inst->condition === 'damaged' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800')))) }}">{{ ucfirst(str_replace('_',' ', $inst->condition)) }}</span>
                                                </td>
                                                <td class="px-4 py-2">
                                                    <select name="instances[{{ $inst->id }}][condition]" class="w-full border-gray-300 rounded-md focus:ring-red-500 focus:border-red-500">
                                                        <option value="excellent">Excellent</option>
                                                        <option value="good">Good</option>
                                                        <option value="fair">Fair</option>
                                                        <option value="needs_repair">Needs Repair</option>
                                                        <option value="damaged">Damaged</option>
                                                    </select>
                                                </td>
                                                <td class="px-4 py-2">
                                                    <input type="text" name="instances[{{ $inst->id }}][notes]" placeholder="Optional notes" class="w-full border-gray-300 rounded-md focus:ring-red-500 focus:border-red-500">
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            <p class="mt-2 text-xs text-gray-500">Select instances to include in this maintenance and set their resulting condition.</p>
                        </div>
                            <textarea name="notes" id="notes" rows="3"
                                      placeholder="Any additional information or observations..."
                                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">{{ old('notes') }}</textarea>
                            @error('notes')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div class="flex justify-end space-x-3 pt-6">
                            <a href="{{ route('maintenance-management.show', $equipment) }}" 
                               class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
                                Create Maintenance Record
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const selectAll = document.getElementById('selectAllInstances');
        if (selectAll) {
            selectAll.addEventListener('change', function() {
                document.querySelectorAll('.instance-checkbox').forEach(cb => cb.checked = selectAll.checked);
            });
        }
    </script>
</x-app-layout>
