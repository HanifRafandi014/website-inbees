@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')

<!-- Welcome Section -->
<div class="bg-gradient-to-r from-inbees-orange to-inbees-yellow rounded-xl p-6 mb-6 text-white shadow-lg">
    <h2 class="text-2xl font-bold mb-2">Welcome back, {{ auth()->user()->name }}! 👋</h2>
    <p class="opacity-90">Here's what's happening with INBEES today</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
    
    <!-- Total Events -->
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500">
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-gray-600 text-sm font-semibold uppercase">Total Events</h3>
            <svg class="w-8 h-8 text-blue-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
            </svg>
        </div>
        <div class="flex items-end justify-between">
            <div>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['totalEvents'] }}</p>
                <p class="text-sm text-green-600 mt-1">{{ $stats['upcomingEvents'] }} upcoming</p>
            </div>
        </div>
    </div>
    
    <!-- Total Registrations -->
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500">
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-gray-600 text-sm font-semibold uppercase">Event Registrations</h3>
            <svg class="w-8 h-8 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
            </svg>
        </div>
        <div class="flex items-end justify-between">
            <div>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['totalRegistrations'] }}</p>
                <p class="text-sm text-orange-600 mt-1">{{ $stats['pendingRegistrations'] }} pending</p>
            </div>
        </div>
    </div>
    
    <!-- Total Tenants -->
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-purple-500">
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-gray-600 text-sm font-semibold uppercase">Active Tenants</h3>
            <svg class="w-8 h-8 text-purple-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"></path>
            </svg>
        </div>
        <div class="flex items-end justify-between">
            <div>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['activeTenants'] }}</p>
                <p class="text-sm text-gray-600 mt-1">of {{ $stats['totalTenants'] }} total</p>
            </div>
        </div>
    </div>
    
    <!-- Total Products -->
    <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-yellow-500">
        <div class="flex items-center justify-between mb-2">
            <h3 class="text-gray-600 text-sm font-semibold uppercase">Total Products</h3>
            <svg class="w-8 h-8 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
            </svg>
        </div>
        <div class="flex items-end justify-between">
            <div>
                <p class="text-3xl font-bold text-gray-800">{{ $stats['totalProducts'] }}</p>
                <p class="text-sm text-gray-600 mt-1">{{ $stats['totalGalleries'] }} gallery photos</p>
            </div>
        </div>
    </div>
    
</div>

<!-- Charts Row -->
<div class="grid lg:grid-cols-2 gap-6 mb-6">
    
    <!-- Registrations Chart -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Monthly Registrations ({{ date('Y') }})</h3>
        <div style="height: 300px;">
            <canvas id="registrationsChart"></canvas>
        </div>
    </div>
    
    <!-- Registration Status Pie Chart -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Registration Status</h3>
        <div style="height: 300px;">
            <canvas id="statusChart"></canvas>
        </div>
    </div>
    
</div>

<!-- Recent Registrations & Tenant Status -->
<div class="grid lg:grid-cols-2 gap-6">
    
    <!-- Recent Registrations -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-800">Recent Registrations</h3>
            <a href="#" class="text-sm text-inbees-orange hover:text-inbees-yellow transition-colors duration-200">View All →</a>
        </div>
        
        @if($recentRegistrations->count() > 0)
        <div class="space-y-3">
            @foreach($recentRegistrations as $registration)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors duration-200">
                <div class="flex-1">
                    <p class="font-semibold text-gray-800">{{ $registration->name }}</p>
                    <p class="text-sm text-gray-600">{{ $registration->event->title }}</p>
                    <p class="text-xs text-gray-500 mt-1">{{ $registration->created_at->diffForHumans() }}</p>
                </div>
                <div>
                    @if($registration->status == 'pending')
                    <span class="px-3 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-bold">Pending</span>
                    @elseif($registration->status == 'approved')
                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold">Approved</span>
                    @else
                    <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-bold">Rejected</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="text-center py-8 text-gray-400">
            <svg class="w-16 h-16 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                <path fill-rule="evenodd" d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z" clip-rule="evenodd"></path>
            </svg>
            <p>No registrations yet</p>
        </div>
        @endif
    </div>
    
    <!-- Tenant Status Distribution -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-4">Tenant Status</h3>
        
        <div class="space-y-4">
            <!-- Active -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-semibold text-gray-700">Active</span>
                    <span class="text-sm font-bold text-green-600">{{ $tenantStatus['active'] }}</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-3">
                    <div class="bg-green-500 h-3 rounded-full" style="width: {{ $stats['totalTenants'] > 0 ? ($tenantStatus['active'] / $stats['totalTenants'] * 100) : 0 }}%"></div>
                </div>
            </div>
            
            <!-- Graduated -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-semibold text-gray-700">Graduated</span>
                    <span class="text-sm font-bold text-blue-600">{{ $tenantStatus['graduated'] }}</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-3">
                    <div class="bg-blue-500 h-3 rounded-full" style="width: {{ $stats['totalTenants'] > 0 ? ($tenantStatus['graduated'] / $stats['totalTenants'] * 100) : 0 }}%"></div>
                </div>
            </div>
            
            <!-- Inactive -->
            <div>
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm font-semibold text-gray-700">Inactive</span>
                    <span class="text-sm font-bold text-gray-600">{{ $tenantStatus['inactive'] }}</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-3">
                    <div class="bg-gray-500 h-3 rounded-full" style="width: {{ $stats['totalTenants'] > 0 ? ($tenantStatus['inactive'] / $stats['totalTenants'] * 100) : 0 }}%"></div>
                </div>
            </div>
        </div>
    </div>
    
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Monthly Registrations Chart
const registrationsCtx = document.getElementById('registrationsChart').getContext('2d');
new Chart(registrationsCtx, {
    type: 'line',
    data: {
        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
        datasets: [{
            label: 'Registrations',
            data: @json($chartData),
            borderColor: '#FF8C00',
            backgroundColor: 'rgba(255, 140, 0, 0.1)',
            tension: 0.4,
            fill: true,
            pointBackgroundColor: '#FF8C00',
            pointBorderColor: '#fff',
            pointBorderWidth: 2,
            pointRadius: 5,
            pointHoverRadius: 7
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        aspectRatio: 2,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});

// Registration Status Pie Chart
const statusCtx = document.getElementById('statusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Pending', 'Approved', 'Rejected'],
        datasets: [{
            data: [
                {{ $registrationStatus['pending'] }},
                {{ $registrationStatus['approved'] }},
                {{ $registrationStatus['rejected'] }}
            ],
            backgroundColor: [
                '#FFC107',
                '#4CAF50',
                '#F44336'
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        aspectRatio: 1.5,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    padding: 15,
                    font: {
                        size: 12
                    },
                    usePointStyle: true
                }
            }
        }
    }
});
</script>
@endpush