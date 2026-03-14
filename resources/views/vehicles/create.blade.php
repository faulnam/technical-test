@extends('layout.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white p-8 rounded shadow">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Add New Vehicle</h2>
    
    <form action="{{ route('vehicles.store') }}" method="POST" class="space-y-6">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700">Vehicle Name</label>
            <input type="text" name="name" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
        </div>
        
        <div>
            <label class="block text-sm font-medium text-gray-700">Type</label>
            <select name="type" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md border shadow-sm">
                <option value="person">Person (Angkutan Orang)</option>
                <option value="goods">Goods (Angkutan Barang)</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Ownership</label>
            <select name="ownership" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md border shadow-sm">
                <option value="company">Company Owned</option>
                <option value="rental">Rental</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">License Plate</label>
            <input type="text" name="license_plate" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">Location</label>
            <select name="location" class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md border shadow-sm">
                <option value="HQ">Headquarters</option>
                <option value="Branch">Branch Office</option>
                <option value="Mine A">Mine A</option>
                <option value="Mine B">Mine B</option>
            </select>
        </div>

        <div class="flex items-center justify-end mt-8">
            <a href="{{ route('vehicles.index') }}" class="mr-4 text-sm text-gray-600 hover:text-gray-900 font-medium">Cancel</a>
            <button class="inline-flex items-center justify-center px-6 py-2.5 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out" type="submit">
                <i class="fas fa-save mr-2"></i> Save Vehicle
            </button>
        </div>
    </form>
</div>
@endsection
