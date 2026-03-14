<?php

namespace App\Http\Controllers;

use App\Models\VehicleBooking;
use App\Models\Approval;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Driver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel; // If installed, else handle manual CSV

class BookingController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->role === 'admin') {
            $bookings = VehicleBooking::with(['vehicle', 'driver', 'approvals.approver'])->latest()->get();
        } else {
            // Approver sees bookings assigned to them for approval
            // Or just allow seeing all if requirement "Melihat daftar pemesanan" implies visibility
            $bookings = VehicleBooking::with(['vehicle', 'driver', 'approvals.approver'])
                ->whereHas('approvals', function($query) use ($user) {
                    $query->where('approver_id', $user->id);
                })
                ->orWhere('user_id', $user->id) // If they made any
                ->latest()
                ->get();
        }

        return view('bookings.index', compact('bookings'));
    }

    public function create()
    {
        $vehicles = Vehicle::where('status', 'available')->get();
        $drivers = Driver::all();
        // Get potential approvers
        $approvers = User::where('role', 'approver')->get(); // Assume role 'approver' covers both levels for simplicity or specific users

        return view('bookings.create', compact('vehicles', 'drivers', 'approvers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicle_id' => 'required|exists:vehicles,id',
            'driver_id' => 'required|exists:drivers,id',
            'start_date' => 'required|date',
            'approver_level_1' => 'required|exists:users,id',
            'approver_level_2' => 'required|exists:users,id|different:approver_level_1',
            'destination' => 'required|string|max:255',
        ]);

        $booking = VehicleBooking::create([
            'vehicle_id' => $request->vehicle_id,
            'driver_id' => $request->driver_id,
            'user_id' => Auth::id(),
            'start_date' => $request->start_date,
            'destination' => $request->destination,
            'status' => 'pending_level_1',
        ]);

        // Create Approvals
        Approval::create([
            'vehicle_booking_id' => $booking->id,
            'approver_id' => $request->approver_level_1,
            'level' => 1,
            'status' => 'pending',
        ]);

        Approval::create([
            'vehicle_booking_id' => $booking->id,
            'approver_id' => $request->approver_level_2,
            'level' => 2,
            'status' => 'pending',
        ]);

        \App\Models\ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'booking_created',
            'description' => "Booking ID {$booking->id} created.",
        ]);

        return redirect()->route('bookings.index')->with('success', 'Booking created successfully.');
    }

    // Approval Logic handled here or separately
    public function approve(Request $request, $id)
    {
        $booking = VehicleBooking::findOrFail($id);
        $user = Auth::user();

        // Find the pending approval for this user
        $approval = $booking->approvals()
            ->where('approver_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if (!$approval) {
            return back()->with('error', 'You do not have a pending approval for this booking.');
        }

        // Check if level 1 needs to be done before level 2
        if ($approval->level == 2) {
            $level1 = $booking->approvals()->where('level', 1)->first();
            if ($level1 && $level1->status !== 'approved') {
                return back()->with('error', 'Level 1 approval is required first.');
            }
        }

        $approval->update([
            'status' => 'approved',
            'action_date' => now(),
        ]);

        // Update Booking Status
        if ($approval->level == 1) {
            $booking->update(['status' => 'pending_level_2']);
        } elseif ($approval->level == 2) {
            $booking->update(['status' => 'approved']);
            // Log final approval
            \App\Models\ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'booking_approved',
                'description' => "Booking ID {$booking->id} fully approved.",
            ]);
        }

        return back()->with('success', 'Booking approved.');
    }

    public function reject(Request $request, $id)
    {
        $booking = VehicleBooking::findOrFail($id);
        $user = Auth::user();

        $approval = $booking->approvals()
            ->where('approver_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if ($approval) {
            $approval->update(['status' => 'rejected', 'action_date' => now()]);
            $booking->update(['status' => 'rejected']);
            
            \App\Models\ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'booking_rejected',
                'description' => "Booking ID {$booking->id} rejected.",
            ]);
        }

        return back()->with('success', 'Booking rejected.');
    }
    
    public function export() {
        // Simple CSV Export logic to satisfy requirement quickly without heavy Excel library config
        $bookings = VehicleBooking::with(['vehicle', 'driver'])->get();
        $filename = "bookings-export-" . date('Y-m-d') . ".csv";
        
        $handle = fopen('php://memory', 'w+');
        fputcsv($handle, ['ID', 'Vehicle', 'Driver', 'Start Date', 'Destination', 'Status']);

        foreach($bookings as $row) {
            fputcsv($handle, [
                $row->id,
                $row->vehicle->name,
                $row->driver->name,
                $row->start_date,
                $row->destination,
                $row->status
            ]);
        }

        rewind($handle);
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        return response(stream_get_contents($handle), 200, $headers);
    }
}
