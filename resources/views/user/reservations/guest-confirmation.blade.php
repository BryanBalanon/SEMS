<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reservation Confirmation - SEMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('welcome') }}" class="flex items-center">
                        <i class="fas fa-dumbbell text-red-600 text-2xl mr-3"></i>
                        <span class="text-xl font-bold text-gray-900">SEMS</span>
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('equipment.index') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">Browse Equipment</a>
                    <a href="{{ route('reservations.track') }}" class="text-gray-700 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">Track Reservation</a>
                    <a href="{{ route('login') }}" class="bg-red-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-red-700">Staff Login</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 rounded-md p-6">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-lg font-medium text-green-800">Reservation Submitted Successfully!</h3>
                            <p class="mt-1 text-sm text-green-700">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Reservation Details Card -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Header -->
                    <div class="mb-6">
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Reservation Details</h3>
                        <p class="text-gray-600">Your equipment reservation has been submitted and is pending approval.</p>
                    </div>

                    <!-- Reservation Code -->
                    <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-md">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="font-medium text-blue-900">Reservation Code</h4>
                                <p class="text-sm text-blue-700">Use this code to track your reservation</p>
                            </div>
                            <div class="text-right">
                                <span class="text-2xl font-bold text-blue-600">{{ $reservation->reservation_code }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Status -->
                    <div class="mb-6">
                        <h4 class="font-medium text-gray-900 mb-3">Status</h4>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-yellow-100 text-yellow-800">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                            </svg>
                            Pending Approval
                        </span>
                    </div>

                    <!-- Borrower Information -->
                    <div class="mb-6">
                        <h4 class="font-medium text-gray-900 mb-3">Borrower Information</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Full Name</label>
                                <p class="text-sm text-gray-900">{{ $reservation->name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Email</label>
                                <p class="text-sm text-gray-900">{{ $reservation->email }}</p>
                            </div>
                            @if($reservation->contact_number)
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Contact Number</label>
                                    <p class="text-sm text-gray-900">{{ $reservation->contact_number }}</p>
                                </div>
                            @endif
                            @if($reservation->department)
                                <div>
                                    <label class="block text-sm font-medium text-gray-500">Department</label>
                                    <p class="text-sm text-gray-900">{{ $reservation->department }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Reservation Dates -->
                    <div class="mb-6">
                        <h4 class="font-medium text-gray-900 mb-3">Reservation Period</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Borrow Date</label>
                                <p class="text-sm text-gray-900">{{ $reservation->borrow_date->format('F d, Y') }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500">Return Date</label>
                                <p class="text-sm text-gray-900">{{ $reservation->return_date->format('F d, Y') }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Purpose -->
                    <div class="mb-6">
                        <h4 class="font-medium text-gray-900 mb-3">Purpose</h4>
                        <p class="text-sm text-gray-900">{{ $reservation->reason }}</p>
                        @if($reservation->additional_details)
                            <div class="mt-2">
                                <label class="block text-sm font-medium text-gray-500">Additional Details</label>
                                <p class="text-sm text-gray-900">{{ $reservation->additional_details }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Reserved Equipment -->
                    <div class="mb-6">
                        <h4 class="font-medium text-gray-900 mb-3">Reserved Equipment</h4>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Equipment</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity Requested</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($reservation->items as $item)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">{{ $item->equipment->name }}</div>
                                                <div class="text-sm text-gray-500">{{ $item->equipment->brand ?? 'N/A' }}</div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $item->equipment->category->name }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                {{ $item->quantity_requested }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                    Pending
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Next Steps -->
                    <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-md">
                        <h4 class="font-medium text-blue-900 mb-2">What's Next?</h4>
                        <div class="text-sm text-blue-800 space-y-2">
                            <p>• Your reservation is currently under review by our staff</p>
                            <p>• You will receive an email notification once your request is approved or denied</p>
                            <p>• You can track your reservation status using your reservation code: <strong>{{ $reservation->reservation_code }}</strong></p>
                            <p>• If approved, please pick up your equipment on the scheduled borrow date</p>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="{{ route('reservations.track') }}" 
                           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 transition duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            Track Your Reservation
                        </a>
                        
                        <a href="{{ route('equipment.index') }}" 
                           class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 transition duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            Browse More Equipment
                        </a>
                        
                        <a href="{{ route('welcome') }}" 
                           class="inline-flex items-center px-4 py-2 bg-gray-600 text-white text-sm font-medium rounded-md hover:bg-gray-700 transition duration-200">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                            </svg>
                            Back to Home
                        </a>
                    </div>

                    <!-- Important Notes -->
                    <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-md">
                        <h4 class="font-medium text-yellow-900 mb-2">Important Notes</h4>
                        <div class="text-sm text-yellow-800 space-y-1">
                            <p>• Please keep your reservation code safe - you'll need it to track your reservation</p>
                            <p>• Equipment must be returned in the same condition as borrowed</p>
                            <p>• Late returns may result in penalties or restrictions on future reservations</p>
                            <p>• Contact the Physical Education Office if you have any questions</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-12">
        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
            <div class="text-center text-gray-500 text-sm">
                <p>&copy; {{ date('Y') }} University of Baguio - Sports Equipment Management System. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
