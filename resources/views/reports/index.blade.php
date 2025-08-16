<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Reports & Analytics') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-8">
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Reports Dashboard</h3>
                <p class="text-gray-600">Generate comprehensive reports and analyze system performance</p>
            </div>

            <!-- Report Categories Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Reservation Trends Report -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition duration-200 flex flex-col">
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="flex items-center mb-4">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-calendar-alt text-green-600 text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold text-gray-900">Reservation Trends</h4>
                                <p class="text-sm text-gray-500">Monitor booking patterns and user activity</p>
                            </div>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-gray-600 mb-4">Understand reservation patterns, popular equipment, and user engagement over time.</p>
                        </div>
                        <div class="mt-auto">
                            <a href="{{ route('reports.reservation-trends') }}" 
                               class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 transition duration-200">
                                <i class="fas fa-arrow-right mr-2"></i>Generate Report
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Most Borrowed Items Report -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition duration-200 flex flex-col">
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="flex items-center mb-4">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-chart-bar text-blue-600 text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold text-gray-900">Most Borrowed Items</h4>
                                <p class="text-sm text-gray-500">Track equipment usage and popularity</p>
                            </div>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-gray-600 mb-4">Analyze which equipment is borrowed most frequently and identify usage patterns.</p>
                        </div>
                        <div class="mt-auto">
                            <a href="{{ route('reports.most-borrowed') }}" 
                               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 transition duration-200">
                                <i class="fas fa-arrow-right mr-2"></i>Generate Report
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Maintenance Report -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition duration-200 flex flex-col">
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="flex items-center mb-4">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-tools text-yellow-600 text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold text-gray-900">Maintenance Report</h4>
                                <p class="text-sm text-gray-500">Track maintenance costs and schedules</p>
                            </div>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-gray-600 mb-4">Monitor maintenance costs, equipment reliability, and upcoming maintenance schedules.</p>
                        </div>
                        <div class="mt-auto">
                            <a href="{{ route('reports.maintenance') }}" 
                               class="inline-flex items-center px-4 py-2 bg-yellow-600 text-white text-sm font-medium rounded-md hover:bg-yellow-700 transition duration-200">
                                <i class="fas fa-arrow-right mr-2"></i>Generate Report
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Top Wishlist Report -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition duration-200 flex flex-col">
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="flex items-center mb-4">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-pink-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-heart text-pink-600 text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold text-gray-900">Top Wishlist</h4>
                                <p class="text-sm text-gray-500">Track most popular equipment</p>
                            </div>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-gray-600 mb-4">Analyze which equipment is most popular and in high demand based on wishlist activity.</p>
                        </div>
                        <div class="mt-auto">
                            <a href="{{ route('reports.top-wishlist') }}" 
                               class="inline-flex items-center px-4 py-2 bg-pink-600 text-white text-sm font-medium rounded-md hover:bg-pink-700 transition duration-200">
                                <i class="fas fa-arrow-right mr-2"></i>Generate Report
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Damaged/Missing Report -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition duration-200 flex flex-col">
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="flex items-center mb-4">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold text-gray-900">Damaged/Missing List</h4>
                                <p class="text-sm text-gray-500">Track equipment condition issues</p>
                            </div>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-gray-600 mb-4">Monitor damaged, missing, and equipment that needs repair for inventory management.</p>
                        </div>
                        <div class="mt-auto">
                            <a href="{{ route('reports.damaged-missing') }}" 
                               class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 transition duration-200">
                                <i class="fas fa-arrow-right mr-2"></i>Generate Report
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Overdue Tracking Report -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-md transition duration-200 flex flex-col">
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="flex items-center mb-4">
                            <div class="flex-shrink-0">
                                <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-clock text-orange-600 text-xl"></i>
                                </div>
                            </div>
                            <div class="ml-4">
                                <h4 class="text-lg font-semibold text-gray-900">Overdue Tracking</h4>
                                <p class="text-sm text-gray-500">Monitor overdue reservations</p>
                            </div>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-gray-600 mb-4">Track overdue equipment returns and identify users with late returns for follow-up.</p>
                        </div>
                        <div class="mt-auto">
                            <a href="{{ route('reports.overdue-tracking') }}" 
                               class="inline-flex items-center px-4 py-2 bg-orange-600 text-white text-sm font-medium rounded-md hover:bg-orange-700 transition duration-200">
                                <i class="fas fa-arrow-right mr-2"></i>Generate Report
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="mt-12">
                <h4 class="text-lg font-semibold text-gray-900 mb-4">Quick Statistics</h4>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="bg-white p-4 rounded-lg shadow-sm">
                        <div class="text-sm font-medium text-gray-500">Total Equipment</div>
                        <div class="text-2xl font-bold text-gray-900">{{ \App\Models\Equipment::count() }}</div>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-sm">
                        <div class="text-sm font-medium text-gray-500">Active Reservations</div>
                        <div class="text-2xl font-bold text-gray-900">{{ \App\Models\Reservation::whereIn('status', ['pending', 'approved', 'picked_up'])->count() }}</div>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-sm">
                        <div class="text-sm font-medium text-gray-500">Total Users</div>
                        <div class="text-2xl font-bold text-gray-900">{{ \App\Models\User::count() }}</div>
                    </div>
                    <div class="bg-white p-4 rounded-lg shadow-sm">
                        <div class="text-sm font-medium text-gray-500">Maintenance Due</div>
                        <div class="text-2xl font-bold text-gray-900">{{ \App\Models\Equipment::where('next_maintenance_date', '<=', now())->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
