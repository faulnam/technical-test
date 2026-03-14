@extends('layout.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded shadow">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Create New Vehicle Booking</h2>
    
    <form action="{{ route('bookings.store') }}" method="POST" class="space-y-6">
        @csrf
        
        <div>
            <label class="block text-sm font-medium text-gray-700">Select Vehicle</label>
            <select name="vehicle_id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md border shadow-sm">
                @foreach($vehicles as $vehicle)
                    <option value="{{ $vehicle->id }}">{{ $vehicle->name }} ({{ $vehicle->location }})</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Select Driver</label>
            <select name="driver_id" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md border shadow-sm">
                @foreach($drivers as $driver)
                    <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Start Date</label>
            <input type="text" name="start_date" placeholder="YYYY-MM-DD" onfocus="(this.type='date')" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Destination</label>
            <input type="text" name="destination" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="e.g. Mine Site B, Operational Office" required>
        </div>

        <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-2">
            <div>
                <label class="block text-sm font-medium text-gray-700">Approver Level 1</label>
                <select name="approver_level_1" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md border shadow-sm">
                    @foreach($approvers as $approver)
                        <option value="{{ $approver->id }}">{{ $approver->name }} ({{ $approver->email }})</option>
                    @endforeach
                </select>
            </div>
    
            <div>
                <label class="block text-sm font-medium text-gray-700">Approver Level 2</label>
                <select name="approver_level_2" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md border shadow-sm">
                    @foreach($approvers as $approver)
                        <option value="{{ $approver->id }}">{{ $approver->name }} ({{ $approver->email }})</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex items-center justify-end mt-8">
            <a href="{{ route('bookings.index') }}" class="mr-4 text-sm text-gray-600 hover:text-gray-900 font-medium">Cancel</a>
            <button class="inline-flex items-center justify-center px-6 py-2.5 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out" type="submit">
                <i class="fas fa-check mr-2"></i> Create Booking
            </button>
        </div>
    </form>
</div>
@endsection
