<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-lg font-semibold text-gray-900">Admin Dashboard</h3>
                <div class="text-sm text-gray-600">Welcome, {{ Auth::user()->name }}</div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center">
                                    <svg class="h-5 w-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Total Equipment</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $totalEquipment }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center">
                                    <svg class="h-5 w-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Total Instances</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $totalInstances }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                                    <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Available Instances</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $availableInstances }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                                    <svg class="h-5 w-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Damaged Instances</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $damagedInstances }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center">
                                    <svg class="h-5 w-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Pending Requests</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $pendingReservations }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-5 bg-red-100 rounded-lg flex items-center justify-center">
                                    <svg class="h-5 w-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Instances Needing Repair</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $instancesNeedingMaintenance }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Total Users</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $totalUsers }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <svg class="h-5 w-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Total Reservations</p>
                                <p class="text-2xl font-bold text-gray-900">{{ $totalReservations }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 mb-8">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <a href="{{ route('equipment-management.index') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-200">
                            <div class="w-8 h-8 bg-indigo-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="h-5 w-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Equipment Management</p>
                                <p class="text-xs text-gray-500">Manage equipment inventory</p>
                            </div>
                        </a>

                        <a href="{{ route('equipment-categories.index') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-200">
                            <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="h-5 w-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Equipment Categories</p>
                                <p class="text-xs text-gray-500">Organize equipment types</p>
                            </div>
                        </a>

                        <a href="{{ route('maintenance-management.index') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-200">
                            <div class="w-8 h-8 bg-teal-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="h-5 w-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Maintenance</p>
                                <p class="text-xs text-gray-500">Schedule maintenance</p>
                            </div>
                        </a>

                        <a href="{{ route('profile-user-management.index') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-200">
                            <div class="w-8 h-8 bg-cyan-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="h-5 w-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">User Management</p>
                                <p class="text-xs text-gray-500">Manage system users</p>
                            </div>
                        </a>

                        <a href="{{ route('admin.database-backup.index') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-200">
                            <div class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="h-5 w-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Database Backup</p>
                                <p class="text-xs text-gray-500">Manage system backups</p>
                            </div>
                        </a>

                        <a href="{{ route('reservations.index', ['status' => 'overdue']) }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition duration-200">
                            <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                                <svg class="h-5 w-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">Overdue Reservations</p>
                                <p class="text-xs text-gray-500">View overdue items</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <!-- Recent Reservations -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">Recent Reservations</h3>
                            <a href="{{ route('reservations.index') }}" class="text-red-600 hover:text-red-800 text-sm font-medium">View All</a>
                        </div>
                        @if($recentReservations->count() > 0)
                            <div class="space-y-3">
                                @foreach($recentReservations->take(5) as $reservation)
                                    <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-b-0">
                                        <div class="flex items-center">
                                            <div class="w-2 h-2 bg-red-500 rounded-full mr-3"></div>
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">{{ $reservation->user ? $reservation->user->name : 'Guest User' }}</p>
                                                <p class="text-xs text-gray-500">{{ $reservation->items->count() }} items • {{ $reservation->created_at->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                        <span class="text-xs px-2 py-1 rounded-full {{ $reservation->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : ($reservation->status === 'approved' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800') }}">
                                            {{ ucfirst($reservation->status) }}
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-4">No recent reservations</p>
                        @endif
                    </div>
                </div>

                <!-- Equipment by Category -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                    <div class="p-6">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-semibold text-gray-900">Equipment by Category</h3>
                            <a href="{{ route('equipment-management.index') }}" class="text-red-600 hover:text-red-800 text-sm font-medium">View All</a>
                        </div>
                        @if($equipmentByCategory->count() > 0)
                            <div class="space-y-3">
                                @foreach($equipmentByCategory->take(5) as $category)
                                    <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-b-0">
                                        <div class="flex items-center">
                                            <div class="w-2 h-2 bg-blue-500 rounded-full mr-3"></div>
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">{{ $category->name }}</p>
                                                <p class="text-xs text-gray-500">{{ $category->equipment_count }} equipment • {{ $category->instance_count }} instances</p>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 text-center py-4">No equipment categories found</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Analytics Section (Graphs) -->
            <div class="mt-8">
                <h3 class="text-lg font-semibold text-gray-900 mb-6">Analytics Overview</h3>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <!-- Equipment Status Distribution (Pie Chart) -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                        <div class="p-6">
                            <h4 class="text-md font-semibold text-gray-900 mb-4">Equipment Status Distribution</h4>
                            <div class="relative" style="height: 360px;">
                                <canvas id="equipmentStatusChart" class="absolute inset-0 w-full h-full"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Monthly Reservation Trends (Line Chart) -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                        <div class="p-6">
                            <h4 class="text-md font-semibold text-gray-900 mb-4">Monthly Reservation Trends</h4>
                            <div class="relative" style="height: 360px;">
                                <canvas id="reservationTrendsChart" class="absolute inset-0 w-full h-full"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mt-8">
                    <!-- Top Borrowed Equipment (Bar Chart) -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                        <div class="p-6">
                            <h4 class="text-md font-semibold text-gray-900 mb-4">Most Borrowed Equipment</h4>
                            <div class="relative" style="height: 360px;">
                                <canvas id="topBorrowedChart" class="absolute inset-0 w-full h-full"></canvas>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Equipment by Category (Bar Chart) -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                        <div class="p-6">
                            <h4 class="text-md font-semibold text-gray-900 mb-4">Equipment by Category</h4>
                            <div class="relative" style="height: 360px;">
                                <canvas id="categoryChart" class="absolute inset-0 w-full h-full"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @push('scripts')
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
            document.addEventListener('DOMContentLoaded', () => {
                // Equipment Status Distribution (Pie Chart)
                const statusCtx = document.getElementById('equipmentStatusChart');
                if (statusCtx) {
                    new Chart(statusCtx, {
                        type: 'doughnut',
                        data: {
                            labels: @json(array_keys($equipmentStatusData)),
                            datasets: [{
                                data: @json(array_values($equipmentStatusData)),
                                backgroundColor: [
                                    '#10b981', // Available - Green
                                    '#6b7280', // Unavailable - Gray
                                    '#f59e0b', // Damaged - Yellow
                                    '#ef4444', // Needs Repair - Red
                                    '#8b5cf6'  // Lost - Purple
                                ],
                                borderWidth: 2,
                                borderColor: '#ffffff'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        padding: 20,
                                        usePointStyle: true
                                    }
                                }
                            }
                        }
                    });
                }

                // Monthly Reservation Trends (Line Chart)
                const trendsCtx = document.getElementById('reservationTrendsChart');
                if (trendsCtx) {
                    const reservationLabels = @json($monthlyReservations->pluck('month')->map(function($month) {
                        return \Carbon\Carbon::createFromFormat('Y-m', $month)->format('M Y');
                    }));
                    const reservationCounts = @json($monthlyReservations->pluck('count'));
                    const resMax = Math.max(1, ...reservationCounts);
                    const resStep = Math.max(1, Math.ceil(resMax / 6));
                    new Chart(trendsCtx, {
                        type: 'line',
                        data: {
                            labels: reservationLabels,
                            datasets: [{
                                label: 'Reservations (last 6 months)',
                                data: reservationCounts,
                                borderColor: '#3b82f6',
                                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                tension: 0.4,
                                fill: true,
                                pointBackgroundColor: '#3b82f6',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 2
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: true, position: 'bottom' },
                                tooltip: { callbacks: { label: (ctx) => ` ${ctx.parsed.y} reservations` } }
                            },
                            scales: {
                                x: {
                                    ticks: {
                                        maxTicksLimit: 6,
                                        autoSkip: true,
                                    }
                                },
                                y: {
                                    beginAtZero: true,
                                    ticks: { stepSize: resStep },
                                    suggestedMax: resMax + resStep
                                }
                            }
                        }
                    });
                }

                // Top Borrowed Equipment (Bar Chart)
                const borrowedCtx = document.getElementById('topBorrowedChart');
                if (borrowedCtx) {
                    const borrowedLabels = @json($topBorrowed->pluck('name'));
                    const borrowedCounts = @json($topBorrowed->pluck('total_borrowed'));
                    const borMax = Math.max(1, ...borrowedCounts);
                    const borStep = Math.max(1, Math.ceil(borMax / 6));
                    new Chart(borrowedCtx, {
                        type: 'bar',
                        data: {
                            labels: borrowedLabels,
                            datasets: [{
                                label: 'Times Borrowed (top 8)',
                                data: borrowedCounts,
                                backgroundColor: '#8b5cf6',
                                borderRadius: 4,
                                borderSkipped: false
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: true, position: 'bottom' },
                                tooltip: { callbacks: { label: (ctx) => ` ${ctx.parsed.y} borrows` } }
                            },
                            scales: {
                                x: {
                                    ticks: { autoSkip: true, maxTicksLimit: 8 }
                                },
                                y: {
                                    beginAtZero: true,
                                    ticks: { stepSize: borStep },
                                    suggestedMax: borMax + borStep
                                }
                            }
                        }
                    });
                }

                // Equipment by Category (Bar Chart)
                const categoryCtx = document.getElementById('categoryChart');
                if (categoryCtx) {
                    const catLabels = @json($equipmentByCategory->pluck('name'));
                    const catEquipCounts = @json($equipmentByCategory->pluck('equipment_count'));
                    const catInstCounts = @json($equipmentByCategory->pluck('instance_count'));
                    const catMax = Math.max(1, ...catEquipCounts, ...catInstCounts);
                    const catStep = Math.max(1, Math.ceil(catMax / 6));
                    new Chart(categoryCtx, {
                        type: 'bar',
                        data: {
                            labels: catLabels,
                            datasets: [{
                                label: 'Equipment Count',
                                data: catEquipCounts,
                                backgroundColor: '#06b6d4',
                                borderRadius: 4,
                                borderSkipped: false
                            }, {
                                label: 'Instance Count',
                                data: catInstCounts,
                                backgroundColor: '#f97316',
                                borderRadius: 4,
                                borderSkipped: false
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                }
                            },
                            scales: {
                                x: {
                                    ticks: { autoSkip: true, maxTicksLimit: 8 }
                                },
                                y: {
                                    beginAtZero: true,
                                    ticks: { stepSize: catStep },
                                    suggestedMax: catMax + catStep
                                }
                            }
                        }
                    });
                }
            });
            </script>
            @endpush
        </div>
    </div>
</x-app-layout>
