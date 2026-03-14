<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\VehicleBooking;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistics
        $totalVehicles = Vehicle::count();
        $activeBookings = VehicleBooking::where('status', 'approved')->count(); // Or 'in_use' status derived
        
        // Chart Data 1: Vehicle Usage (Number of completed bookings per vehicle)
        $vehicleUsage = VehicleBooking::selectRaw('vehicle_id, count(*) as total')
            ->groupBy('vehicle_id')
            ->with('vehicle')
            ->get();
            
        $vehicleLabels = $vehicleUsage->pluck('vehicle.name');
        $vehicleData = $vehicleUsage->pluck('total');

        // Chart Data 2: Booking Status Distribution
        $bookingStats = VehicleBooking::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->get();
            
        $statusLabels = $bookingStats->pluck('status')->map(function($status) {
            return ucwords(str_replace('_', ' ', $status));
        });
        $statusData = $bookingStats->pluck('total');

        return view('dashboard', compact(
            'totalVehicles', 
            'activeBookings', 
            'vehicleLabels', 
            'vehicleData',
            'statusLabels',
            'statusData'
        ));
    }
}
