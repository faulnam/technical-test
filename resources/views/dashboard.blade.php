@extends('layout.app')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6 hover:shadow-md transition-shadow duration-200">
        <div class="flex items-center">
            <div class="p-3 rounded-full bg-blue-50 text-blue-600 mr-4">
                <i class="fas fa-truck text-xl"></i>
            </div>
            <div>
                <h3 class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Total Vehicles</h3>
                <p class="text-2xl font-bold text-gray-900">{{ $totalVehicles }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6 hover:shadow-md transition-shadow duration-200">
         <div class="flex items-center">
            <div class="p-3 rounded-full bg-green-50 text-green-600 mr-4">
                <i class="fas fa-calendar-check text-xl"></i>
            </div>
            <div>
                <h3 class="text-gray-500 text-xs font-semibold uppercase tracking-wider">Active Bookings</h3>
                <p class="text-2xl font-bold text-gray-900">{{ $activeBookings }}</p>
            </div>
        </div>
    </div>
    <!-- Add more summary cards here -->
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Vehicle Usage Chart -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
        <div class="border-b border-gray-100 pb-4 mb-4">
            <h3 class="text-lg font-semibold text-gray-800">Vehicle Usage Frequency</h3>
        </div>
        <canvas id="usageChart"></canvas>
    </div>

    <!-- Booking Status Chart -->
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm p-6">
        <div class="border-b border-gray-100 pb-4 mb-4">
             <h3 class="text-lg font-semibold text-gray-800">Booking Status Distribution</h3>
        </div>
        <div class="h-64 flex justify-center">
            <canvas id="statusChart"></canvas>
        </div>
    </div>
</div>

<script>
    // Usage Chart
    const ctxUsage = document.getElementById('usageChart').getContext('2d');
    new Chart(ctxUsage, {
        type: 'bar',
        data: {
            labels: {!! json_encode($vehicleLabels) !!},
            datasets: [{
                label: '# of Bookings',
                data: {!! json_encode($vehicleData) !!},
                backgroundColor: 'rgba(59, 130, 246, 0.5)',
                borderColor: 'rgba(59, 130, 246, 1)',
                borderWidth: 1
            }]
        },
        options: { 
            responsive: true,
            scales: { y: { beginAtZero: true } } 
        }
    });

    // Status Chart
    const ctxStatus = document.getElementById('statusChart').getContext('2d');
    new Chart(ctxStatus, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($statusLabels) !!},
            datasets: [{
                data: {!! json_encode($statusData) !!},
                backgroundColor: [
                    'rgba(251, 191, 36, 0.6)', // Amber (Pending)
                    'rgba(34, 197, 94, 0.6)',  // Green (Approved)
                    'rgba(239, 68, 68, 0.6)',  // Red (Rejected)
                    'rgba(59, 130, 246, 0.6)', // Blue (Completed)
                    'rgba(107, 114, 128, 0.6)' // Gray (Other)
                ],
                borderColor: [
                    'rgba(251, 191, 36, 1)',
                    'rgba(34, 197, 94, 1)',
                    'rgba(239, 68, 68, 1)',
                    'rgba(59, 130, 246, 1)',
                    'rgba(107, 114, 128, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: { 
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
@endsection
