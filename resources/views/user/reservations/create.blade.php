<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Reservation') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <form method="POST" action="{{ route('reservations.store') }}" class="space-y-6" id="reservationForm">
                        @csrf
                        <input type="hidden" name="cart_data" id="cartDataInput">
                        
                        <!-- Personal Details -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700">Full Name *</label>
                                <input type="text" name="name" id="name" required 
                                       value="{{ Auth::user()->name ?? '' }}"
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                            </div>
                            
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700">Email *</label>
                                <input type="email" name="email" id="email" required 
                                       value="{{ Auth::user()->email ?? '' }}"
                                       placeholder="12345678@s.ubaguio.edu"
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                                <p class="mt-1 text-sm text-gray-500">Use your University of Baguio email</p>
                            </div>
                            
                            <div>
                                <label for="contact_number" class="block text-sm font-medium text-gray-700">Contact Number</label>
                                <input type="tel" name="contact_number" id="contact_number" 
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                            </div>
                            
                            <div>
                                <label for="department" class="block text-sm font-medium text-gray-700">Department/Course</label>
                                <input type="text" name="department" id="department" 
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                            </div>
                        </div>
                        
                        <!-- Reservation Details -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="borrow_date" class="block text-sm font-medium text-gray-700">Borrow Date *</label>
                                <input type="date" name="borrow_date" id="borrow_date" required 
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                            </div>
                            
                            <div>
                                <label for="return_date" class="block text-sm font-medium text-gray-700">Return Date *</label>
                                <input type="date" name="return_date" id="return_date" required 
                                       min="{{ date('Y-m-d', strtotime('+2 days')) }}"
                                       class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                            </div>
                        </div>
                        
                        <div>
                            <label for="reason" class="block text-sm font-medium text-gray-700">Reason for Reservation *</label>
                            <textarea name="reason" id="reason" rows="3" required 
                                      placeholder="Please describe why you need this equipment..."
                                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500"></textarea>
                        </div>
                        
                        <div>
                            <label for="additional_details" class="block text-sm font-medium text-gray-700">Additional Details</label>
                            <textarea name="additional_details" id="additional_details" rows="2" 
                                      placeholder="Any additional information..."
                                      class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500"></textarea>
                        </div>
                        
                        <!-- Equipment Selection -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Select Equipment *</label>
                            <div class="space-y-3">
                                @foreach($equipment as $item)
                                    <div class="flex items-center space-x-4 p-3 border rounded-lg">
                                        <div class="flex-1">
                                            <h4 class="font-medium text-gray-900">{{ $item->name }}</h4>
                                            <p class="text-sm text-gray-600">{{ $item->category->name }}</p>
                                            <p class="text-sm text-gray-500">Available: {{ $item->quantity_available }}</p>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <input type="number" 
                                                   data-equipment-id="{{ $item->id }}"
                                                   min="1" max="{{ $item->quantity_available }}" 
                                                   value="1" class="w-16 px-2 py-1 border rounded text-sm">
                                            <button type="button" 
                                                    onclick="addToCart({{ $item->id }}, '{{ $item->name }}', {{ $item->quantity_available }})"
                                                    class="bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">
                                                Add
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Cart Summary -->
                        <div class="border-t pt-4">
                            <h4 class="font-medium text-gray-900 mb-2">Reservation Summary</h4>
                            <div id="cartItems" class="space-y-2 text-sm text-gray-600">
                                <!-- Cart items will be displayed here -->
                            </div>
                            <div id="cartEmpty" class="text-gray-500 text-sm">
                                No items selected. Please add equipment to your reservation.
                            </div>
                        </div>
                        
                        <!-- Form Actions -->
                        <div class="flex justify-end space-x-3 pt-4">
                            <a href="{{ route('reservations.index') }}" 
                               class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700"
                                    id="submitBtn" disabled>
                                Create Reservation
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Cart functionality
        let cart = [];
        
        // Add item to cart
        function addToCart(equipmentId, equipmentName, maxAvailable) {
            const quantityInput = document.querySelector(`input[data-equipment-id="${equipmentId}"]`);
            const quantity = parseInt(quantityInput.value);
            
            if (quantity < 1 || quantity > maxAvailable) {
                alert('Please enter a valid quantity');
                return;
            }
            
            // Check if item already in cart
            const existingItem = cart.find(item => item.equipment_id === equipmentId);
            if (existingItem) {
                existingItem.quantity += quantity;
            } else {
                cart.push({
                    equipment_id: equipmentId,
                    name: equipmentName,
                    quantity: quantity
                });
            }
            
            updateCartDisplay();
            quantityInput.value = 1; // Reset quantity input
            
            // Show success message
            const button = event.target;
            const originalText = button.textContent;
            button.textContent = 'Added!';
            button.classList.add('bg-green-600');
            setTimeout(() => {
                button.textContent = originalText;
                button.classList.remove('bg-green-600');
            }, 1000);
        }
        
        // Update cart display
        function updateCartDisplay() {
            const cartItems = document.getElementById('cartItems');
            const cartEmpty = document.getElementById('cartEmpty');
            const submitBtn = document.getElementById('submitBtn');
            
            if (cart.length === 0) {
                cartItems.innerHTML = '';
                cartEmpty.style.display = 'block';
                submitBtn.disabled = true;
            } else {
                cartEmpty.style.display = 'none';
                submitBtn.disabled = false;
                
                // Update cart items display
                cartItems.innerHTML = '';
                cart.forEach((item, index) => {
                    const itemDiv = document.createElement('div');
                    itemDiv.className = 'flex justify-between items-center p-2 bg-gray-50 rounded';
                    itemDiv.innerHTML = `
                        <div>
                            <span class="font-medium">${item.name}</span>
                            <span class="text-gray-500">x${item.quantity}</span>
                        </div>
                        <button type="button" onclick="removeFromCart(${index})" class="text-red-500 hover:text-red-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    `;
                    cartItems.appendChild(itemDiv);
                });
            }
        }
        
        // Remove item from cart
        function removeFromCart(index) {
            cart.splice(index, 1);
            updateCartDisplay();
        }
        
        // Form submission
        document.getElementById('reservationForm').addEventListener('submit', function(e) {
            if (cart.length === 0) {
                e.preventDefault();
                alert('Please add at least one item to your reservation');
                return;
            }
            
            // Set cart data for form submission
            document.getElementById('cartDataInput').value = JSON.stringify(cart);
        });
        
        // Set minimum return date based on borrow date
        document.getElementById('borrow_date').addEventListener('change', function() {
            const borrowDate = this.value;
            const returnDateInput = document.getElementById('return_date');
            const minReturnDate = new Date(borrowDate);
            minReturnDate.setDate(minReturnDate.getDate() + 1);
            returnDateInput.min = minReturnDate.toISOString().split('T')[0];
        });

        // Initialize cart display
        updateCartDisplay();
    </script>
</x-app-layout>
