<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'SEMS') }} - Track Reservation</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('welcome') }}" class="flex items-center">
                        <div class="bg-red-600 p-2 rounded mr-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                        </div>
                        <h1 class="text-xl font-bold text-gray-900">SEMS</h1>
                        <span class="ml-2 text-sm text-gray-600">Sports Equipment Management</span>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('equipment.index') }}" class="text-red-600 hover:text-red-800 px-3 py-2 rounded-md text-sm font-medium">
                        Equipment
                    </a>
                    <a href="{{ route('reservations.track') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                        Track Reservation
                    </a>
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">
                            Staff Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-2xl font-bold mb-6">Track Your Reservation</h2>
                    
                    @if (session('success'))
                        <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded" role="alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Search Form -->
                    <form method="GET" action="{{ route('reservations.track') }}" class="mb-8">
                        <div class="flex space-x-4">
                            <div class="flex-1">
                                <label for="reservation_code" class="block text-sm font-medium text-gray-700 mb-2">
                                    Reservation Code
                                </label>
                                <input type="text" 
                                       name="reservation_code" 
                                       id="reservation_code" 
                                       value="{{ request('reservation_code') }}"
                                       placeholder="e.g., RES-ABC12345"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-red-500 focus:border-red-500">
                                <p class="mt-1 text-sm text-gray-500">
                                    Enter the reservation code you received when you submitted your reservation.
                                </p>
                            </div>
                            <div class="flex items-end">
                                <button type="submit" 
                                        class="bg-red-600 text-white px-6 py-2 rounded-md hover:bg-red-700 transition duration-150">
                                    Track
                                </button>
                            </div>
                        </div>
                    </form>

                    @if($error)
                        <div class="bg-red-50 border border-red-200 rounded-md p-4 mb-6">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-red-800">Reservation Not Found</h3>
                                    <div class="mt-2 text-sm text-red-700">
                                        {{ $error }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if($reservation)
                        <!-- Reservation Details -->
                        <div class="bg-gray-50 rounded-lg p-6">
                            <div class="flex justify-between items-start mb-6">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">
                                        Reservation #{{ $reservation->reservation_code }}
                                    </h3>
                                    <p class="text-sm text-gray-600">
                                        Submitted on {{ $reservation->created_at->format('M d, Y \a\t g:i A') }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                        @if($reservation->status === 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($reservation->status === 'approved') bg-green-100 text-green-800
                                        @elseif($reservation->status === 'denied') bg-red-100 text-red-800
                                        @elseif($reservation->status === 'picked_up') bg-blue-100 text-blue-800
                                        @elseif($reservation->status === 'returned') bg-gray-100 text-gray-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst(str_replace('_', ' ', $reservation->status)) }}
                                    </span>
                                </div>
                            </div>

                            <!-- Borrower Information -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <h4 class="font-medium text-gray-900 mb-2">Borrower Information</h4>
                                    <div class="space-y-2 text-sm text-gray-600">
                                        <p><strong>Name:</strong> {{ $reservation->user->name }}</p>
                                        <p><strong>Email:</strong> {{ $reservation->user->email }}</p>
                                        @if($reservation->user->contact_number)
                                            <p><strong>Contact:</strong> {{ $reservation->user->contact_number }}</p>
                                        @endif
                                        @if($reservation->user->department)
                                            <p><strong>Department:</strong> {{ $reservation->user->department }}</p>
                                        @endif
                                    </div>
                                </div>
                                
                                <div>
                                    <h4 class="font-medium text-gray-900 mb-2">Reservation Details</h4>
                                    <div class="space-y-2 text-sm text-gray-600">
                                        <p><strong>Borrow Date:</strong> {{ $reservation->borrow_date->format('M d, Y') }}</p>
                                        <p><strong>Return Date:</strong> {{ $reservation->return_date->format('M d, Y') }}</p>
                                        <p><strong>Reason:</strong> {{ $reservation->reason }}</p>
                                        @if($reservation->additional_details)
                                            <p><strong>Additional Details:</strong> {{ $reservation->additional_details }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Equipment Items -->
                            <div class="mb-6">
                                <h4 class="font-medium text-gray-900 mb-3">Equipment Requested</h4>
                                <div class="space-y-3">
                                    @foreach($reservation->items as $item)
                                        <div class="flex justify-between items-center p-3 bg-white rounded border">
                                            <div>
                                                <p class="font-medium text-gray-900">{{ $item->equipment->name }}</p>
                                                <p class="text-sm text-gray-600">{{ $item->equipment->category->name }}</p>
                                            </div>
                                            <div class="text-right">
                                                <p class="font-medium text-gray-900">Qty: {{ $item->quantity_requested }}</p>
                                                <p class="text-sm text-gray-600">
                                                    @if($item->equipment->quantity_available >= $item->quantity_requested)
                                                        <span class="text-green-600">Available</span>
                                                    @else
                                                        <span class="text-red-600">Limited</span>
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- Status Timeline -->
                            <div>
                                <h4 class="font-medium text-gray-900 mb-3">Status Timeline</h4>
                                <div class="space-y-4">
                                    <div class="flex items-start">
                                        <div class="flex-shrink-0">
                                            <div class="w-3 h-3 bg-green-400 rounded-full mt-2"></div>
                                        </div>
                                        <div class="ml-3">
                                            <p class="text-sm font-medium text-gray-900">Reservation Submitted</p>
                                            <p class="text-sm text-gray-600">{{ $reservation->created_at->format('M d, Y \a\t g:i A') }}</p>
                                        </div>
                                    </div>

                                    @if($reservation->approved_at)
                                        <div class="flex items-start">
                                            <div class="flex-shrink-0">
                                                <div class="w-3 h-3 
                                                    @if($reservation->status === 'approved') bg-green-400
                                                    @else bg-red-400 @endif rounded-full mt-2"></div>
                                            </div>
                                            <div class="ml-3">
                                                <p class="text-sm font-medium text-gray-900">
                                                    {{ ucfirst($reservation->status) }}
                                                    @if($reservation->approvedBy)
                                                        by {{ $reservation->approvedBy->name }}
                                                    @endif
                                                </p>
                                                <p class="text-sm text-gray-600">{{ $reservation->approved_at->format('M d, Y \a\t g:i A') }}</p>
                                                @if($reservation->remarks)
                                                    <p class="text-sm text-gray-600 mt-1">{{ $reservation->remarks }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                    @if($reservation->pickup_date)
                                        <div class="flex items-start">
                                            <div class="flex-shrink-0">
                                                <div class="w-3 h-3 bg-blue-400 rounded-full mt-2"></div>
                                            </div>
                                            <div class="ml-3">
                                                <p class="text-sm font-medium text-gray-900">Pickup Date Set</p>
                                                <p class="text-sm text-gray-600">{{ $reservation->pickup_date->format('M d, Y') }}</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Next Steps -->
                            @if($reservation->status === 'pending')
                                <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-md">
                                    <h4 class="font-medium text-blue-900 mb-2">What's Next?</h4>
                                    <p class="text-sm text-blue-800">
                                        Your reservation is currently under review. Staff will review your request and notify you of the decision via email. 
                                        You can check back here anytime using your reservation code to see the latest status.
                                    </p>
                                </div>
                            @elseif($reservation->status === 'approved')
                                <div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-md">
                                    <h4 class="font-medium text-green-900 mb-2">Reservation Approved!</h4>
                                    <p class="text-sm text-green-800">
                                        Congratulations! Your reservation has been approved. Please pick up your equipment on the scheduled date. 
                                        Remember to return all items by the return date to avoid any penalties.
                                    </p>
                                </div>
                            @elseif($reservation->status === 'denied')
                                <div class="mt-6 p-4 bg-red-50 border border-red-200 rounded-md">
                                    <h4 class="font-medium text-red-900 mb-2">Reservation Denied</h4>
                                    <p class="text-sm text-red-800">
                                        Unfortunately, your reservation request has been denied. If you have any questions, 
                                        please contact the Physical Education Office directly.
                                    </p>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Help Section -->
                    <div class="mt-8 bg-gray-50 rounded-lg p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-3">Need Help?</h3>
                        <div class="text-sm text-gray-600 space-y-2">
                            <p>• <strong>Lost your reservation code?</strong> Contact the Physical Education Office</p>
                            <p>• <strong>Need to modify your reservation?</strong> Contact staff at least 24 hours before your borrow date</p>
                            <p>• <strong>Questions about equipment availability?</strong> Browse our equipment catalog</p>
                            <p>• <strong>Staff login issues?</strong> Contact the system administrator</p>
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('equipment.index') }}" 
                               class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-blue-700 bg-blue-100 hover:bg-blue-200">
                                Browse Equipment
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
