<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SEMS - Sports Equipment Management System</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 dark:bg-gray-900">
    <!-- Navigation -->
    <nav class="bg-white dark:bg-gray-800 shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-bold text-gray-900 dark:text-white">SEMS</h1>
                    <span class="ml-2 text-sm text-gray-600 dark:text-gray-300">Sports Equipment Management</span>
                </div>
                <div class="flex items-center space-x-4">
                    <!-- Reservation Cart -->
                    <div class="relative">
                        <button id="cartButton" class="flex items-center space-x-2 bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700 transition duration-150">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-2.5 5M7 13l2.5 5m6-5v6a2 2 0 01-2 2H9a2 2 0 01-2-2v-6m8 0V9a2 2 0 00-2-2H9a2 2 00-2 2v4.01"></path>
                            </svg>
                            <span>Cart</span>
                            <span id="cartCount" class="bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">0</span>
                        </button>
                        
                        <!-- Cart Dropdown -->
                        <div id="cartDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-md shadow-lg border border-gray-200 z-50">
                            <div class="p-4">
                                <h3 class="text-lg font-semibold mb-3">Reservation Cart</h3>
                                <div id="cartItems" class="space-y-3 max-h-64 overflow-y-auto">
                                    <!-- Cart items will be populated here -->
                                </div>
                                <div class="border-t pt-3 mt-3">
                                    <div class="flex justify-between items-center mb-3">
                                        <span class="font-medium">Total Items:</span>
                                        <span id="cartTotalItems" class="font-semibold">0</span>
                                    </div>
                                                                         <button id="proceedToReservation" class="w-full bg-red-600 text-white py-2 px-4 rounded-md hover:bg-red-700 transition duration-150">
                                         Proceed to Reservation
                                     </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                            Dashboard
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                            Staff Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="bg-red-600 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl font-bold mb-4">Sports Equipment Management System</h1>
            <p class="text-xl mb-8">University of Baguio Physical Education Office</p>
            <div class="flex justify-center space-x-4">
                @auth
                    <a href="{{ route('equipment.index') }}" class="bg-red-600 text-white px-6 py-3 rounded-md font-medium hover:bg-red-700">
                        Browse Equipment
                    </a>
                @else
                    <a href="{{ route('equipment.index') }}" class="bg-red-600 text-white px-6 py-3 rounded-md font-medium hover:bg-red-700">
                        Browse Equipment
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Available Equipment Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h2 class="text-3xl font-bold text-gray-900 dark:text-white mb-8">Available Equipment</h2>
        
        <!-- Search and Filter -->
        <form method="GET" action="{{ route('welcome') }}" class="mb-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <input type="text" name="search" placeholder="Search equipment..." 
                       class="border rounded-lg px-4 py-2" value="{{ request('search') }}">
                
                <select name="category" class="border rounded-lg px-4 py-2">
                    <option value="">All Categories</option>
                    @foreach(App\Models\EquipmentCategory::where('is_active', true)->get() as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <select name="availability" class="border rounded-lg px-4 py-2">
                    <option value="">All Availability</option>
                    <option value="available" {{ request('availability') == 'available' ? 'selected' : '' }}>Available</option>
                    <option value="limited" {{ request('availability') == 'limited' ? 'selected' : '' }}>Limited</option>
                    <option value="unavailable" {{ request('availability') == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                </select>

                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                    Search
                </button>
            </div>
        </form>

        @if(request('availability') == 'unavailable')
            <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-md">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-yellow-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoinjoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                    <div>
                        <h3 class="text-sm font-medium text-yellow-800">Unavailable Equipment</h3>
                        <p class="text-sm text-yellow-700 mt-1">These items are currently out of stock. You can add them to your wishlist to be notified when they become available again.</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Equipment Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($equipment as $item)
                <div class="border rounded-lg p-4 hover:shadow-lg transition">
                    <img src="{{ $item->primary_image ? Storage::url($item->primary_image->image_path) : asset('images/placeholder.jpg') }}" 
                         alt="{{ $item->name }}" class="w-full h-48 object-cover rounded mb-4">
                    
                    <h4 class="font-semibold text-lg mb-2">{{ $item->name }}</h4>
                    <p class="text-gray-600 text-sm mb-2">{{ $item->category->name }}</p>
                    
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm text-gray-500">Condition: {{ ucfirst($item->condition) }}</span>
                        <span class="text-sm font-semibold {{ $item->quantity_available > 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ $item->quantity_available > 0 ? $item->quantity_available . ' available' : 'Currently Unavailable' }}
                        </span>
                    </div>

                    <div class="flex justify-between items-center">
                        <a href="{{ route('equipment.show', $item) }}" class="text-blue-500 hover:text-blue-700">
                            View Details
                        </a>
                        @if($item->quantity_available > 0)
                            <div class="flex items-center space-x-2">
                                <input type="number" 
                                       min="1" 
                                       max="{{ $item->quantity_available }}" 
                                       value="1" 
                                       class="w-16 px-2 py-1 border rounded text-sm quantity-input"
                                       data-equipment-id="{{ $item->id }}">
                                <button onclick="addToCart({{ $item->id }}, '{{ $item->name }}', {{ $item->quantity_available }})" 
                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded text-sm">
                                    Add to Cart
                                </button>
                            </div>
                        @else
                            <button onclick="addToWishlist({{ $item->id }}, '{{ $item->name }}', event)" 
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                                </svg>
                                Add to Wishlist
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>


    </div>

    <!-- Features Section -->
    <div class="bg-gray-100 dark:bg-gray-800 py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center text-gray-900 dark:text-white mb-8">System Features</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center">
                    <div class="bg-red-100 dark:bg-red-900 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Browse Equipment</h3>
                    <p class="text-gray-600 dark:text-gray-300">View all available sports equipment with detailed information</p>
                </div>
                <div class="text-center">
                    <div class="bg-green-100 dark:bg-green-900 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a4 4 0 118 0v4m-4 8l-2-2m0 0l2-2m-2 2h12"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Make Reservations</h3>
                    <p class="text-gray-600 dark:text-gray-300">Reserve multiple items with easy online booking</p>
                </div>
                <div class="text-center">
                    <div class="bg-purple-100 dark:bg-purple-900 rounded-full w-16 h-16 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">Track Status</h3>
                    <p class="text-gray-600 dark:text-gray-300">Monitor your reservation status and history</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p>&copy; 2024 University of Baguio Physical Education Office. All rights reserved.</p>
        </div>
    </footer>

    <!-- Reservation Form Modal -->
    <div id="reservationModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Complete Your Reservation</h3>
                
                <form id="reservationForm" method="POST" action="{{ route('reservations.store') }}" class="space-y-4">
                    @csrf
                    <input type="hidden" name="cart_data" id="cartDataInput">
                    
                    <!-- Personal Details -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Full Name *</label>
                            <input type="text" name="name" id="name" required 
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                        </div>
                        
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email *</label>
                            <input type="email" name="email" id="email" required 
                                   placeholder="12345678@s.ubaguio.edu"
                                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                            <p class="mt-1 text-sm text-gray-500">Use your University of Baguio email (e.g., 12345678@s.ubaguio.edu, 87654321@t.ubaguio.edu)</p>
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
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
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
                    
                    <!-- Cart Summary -->
                    <div class="border-t pt-4">
                        <h4 class="font-medium text-gray-900 mb-2">Reservation Summary</h4>
                        <div id="modalCartItems" class="space-y-2 text-sm text-gray-600">
                            <!-- Cart items will be displayed here -->
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" onclick="closeReservationModal()" 
                                class="bg-gray-300 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-400">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
                            Submit Reservation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>



    <script>
        // Cart functionality
        let cart = [];
        

        
        // Toggle cart dropdown
        document.getElementById('cartButton').addEventListener('click', function() {
            const dropdown = document.getElementById('cartDropdown');
            dropdown.classList.toggle('hidden');
        });
        
        // Close cart dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const cartButton = document.getElementById('cartButton');
            const cartDropdown = document.getElementById('cartDropdown');
            
            if (!cartButton.contains(event.target) && !cartDropdown.contains(event.target)) {
                cartDropdown.classList.add('hidden');
            }
        });
        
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
            const cartCount = document.getElementById('cartCount');
            const cartItems = document.getElementById('cartItems');
            const cartTotalItems = document.getElementById('cartTotalItems');
            
            cartCount.textContent = cart.length;
            cartTotalItems.textContent = cart.reduce((total, item) => total + item.quantity, 0);
            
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
                    <button onclick="removeFromCart(${index})" class="text-red-500 hover:text-red-700">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                `;
                cartItems.appendChild(itemDiv);
            });
        }
        
        // Remove item from cart
        function removeFromCart(index) {
            cart.splice(index, 1);
            updateCartDisplay();
        }
        
        // Proceed to reservation
        document.getElementById('proceedToReservation').addEventListener('click', function() {
            if (cart.length === 0) {
                showNotification('Your cart is empty', 'warning');
                return;
            }
            
            // Update modal cart items
            const modalCartItems = document.getElementById('modalCartItems');
            modalCartItems.innerHTML = '';
            cart.forEach(item => {
                const itemDiv = document.createElement('div');
                itemDiv.innerHTML = `<span>${item.name} x${item.quantity}</span>`;
                modalCartItems.appendChild(itemDiv);
            });
            
            // Set cart data for form submission
            document.getElementById('cartDataInput').value = JSON.stringify(cart);
            
            // Show modal
            document.getElementById('reservationModal').classList.remove('hidden');
            document.getElementById('cartDropdown').classList.add('hidden');
        });
        
        // Close reservation modal
        function closeReservationModal() {
            document.getElementById('reservationModal').classList.add('hidden');
        }
        
        // Set minimum return date based on borrow date
        document.getElementById('borrow_date').addEventListener('change', function() {
            const borrowDate = this.value;
            const returnDateInput = document.getElementById('return_date');
            const minReturnDate = new Date(borrowDate);
            minReturnDate.setDate(minReturnDate.getDate() + 1);
            returnDateInput.min = minReturnDate.toISOString().split('T')[0];
        });



        // Wishlist functionality (tracks popularity, no user recording)
        function addToWishlist(equipmentId, equipmentName, event) {
            console.log('Adding to wishlist:', equipmentId, equipmentName);
            
            // Get CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            console.log('CSRF Token:', csrfToken);
            
            fetch(`/wishlist/add/${equipmentId}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            })
            .then(response => {
                console.log('Response status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Response data:', data);
                if (data.success) {
                    // Show success message
                    const button = event.target.closest('button');
                    const originalText = button.innerHTML;
                    button.innerHTML = '<svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 24 24"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>Added!';
                    button.classList.add('bg-green-500', 'hover:bg-green-600');
                    
                    setTimeout(() => {
                        button.innerHTML = originalText;
                        button.classList.remove('bg-green-500', 'hover:bg-green-600');
                        button.classList.add('bg-red-500', 'hover:bg-red-600');
                    }, 2000);
                    
                    showNotification('Added to wishlist successfully!', 'success');
                } else {
                    showNotification(data.message || 'Error adding to wishlist', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error adding to wishlist: ' + error.message, 'error');
            });
        }
    </script>
</body>
</html>

