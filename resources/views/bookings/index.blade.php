@extends('layout.app')

@section('content')
<div class="sm:flex sm:items-center sm:justify-between mb-8">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Vehicle Bookings</h1>
        <p class="mt-1 text-sm text-gray-600">Track and manage vehicle requests and approvals.</p>
    </div>
    <div class="mt-4 sm:mt-0 sm:flex sm:space-x-3">
        <a href="{{ route('bookings.export') }}" class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150">
            <i class="fas fa-download mr-2 text-gray-500"></i> Export CSV
        </a>
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('bookings.create') }}" class="inline-flex items-center justify-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150">
                <i class="fas fa-plus mr-2"></i> New Booking
            </a>
        @endif
    </div>
</div>

<div class="flex flex-col">
    <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
            <div class="shadow overflow-hidden border-b border-gray-200 sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Booking Info
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Driver
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Schedule
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th scope="col" class="relative px-6 py-3">
                                <span class="sr-only">Actions</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($bookings as $booking)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="shrink-0 h-10 w-10 bg-blue-50 rounded-full flex items-center justify-center text-blue-600 border border-blue-100">
                                        <i class="fas fa-car text-sm"></i>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $booking->vehicle->name ?? 'Unknown Vehicle' }}
                                        </div>
                                        <div class="text-xs text-gray-500 font-mono">
                                            #{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $booking->driver->name ?? 'Unassigned' }}</div>
                                <div class="text-xs text-gray-500 truncate max-w-xs">{{ $booking->destination }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    {{ $booking->start_date ? \Carbon\Carbon::parse($booking->start_date)->format('M d, Y') : '-' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2.5 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full border 
                                    @if($booking->status === 'approved') bg-green-50 text-green-700 border-green-200 
                                    @elseif($booking->status === 'rejected') bg-red-50 text-red-700 border-red-200 
                                    @else bg-yellow-50 text-yellow-700 border-yellow-200 @endif">
                                    {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                @if(auth()->user()->role === 'approver')
                                    <!-- Check if current user is an approver for this booking and pending -->
                                     @php
                                        $approval = $booking->approvals->where('approver_id', auth()->id())->first();
                                     @endphp
                                     
                                     @if($approval && $approval->status === 'pending')
                                        <div class="flex justify-end space-x-2">
                                            <form action="{{ route('bookings.approve', $booking->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="text-white bg-green-600 hover:bg-green-700 px-3 py-1 rounded-md text-sm transition duration-150">
                                                    <i class="fas fa-check mr-1"></i> Approve
                                                </button>
                                            </form>
                                            <form action="{{ route('bookings.reject', $booking->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="text-white bg-red-600 hover:bg-red-700 px-3 py-1 rounded-md text-sm transition duration-150">
                                                    <i class="fas fa-times mr-1"></i> Reject
                                                </button>
                                            </form>
                                        </div>
                                     @else
                                        <span class="text-gray-400 italic text-xs">Reviewed</span>
                                     @endif
                                @else
                                     <button onclick="openModal('booking-modal-{{$booking->id}}')" class="text-blue-600 hover:text-blue-900 font-bold focus:outline-none">
                                         Details
                                     </button>
                                     
                                     <!-- Modal for Details -->
                                     <div id="booking-modal-{{$booking->id}}" class="fixed inset-0 z-50 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
                                        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                                            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeModal('booking-modal-{{$booking->id}}')"></div>
                                            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                                            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full border border-gray-100">
                                                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4 relative">
                                                    <!-- Header Decoration -->
                                                    <div class="absolute top-0 left-0 w-full h-2 bg-blue-600"></div>
                                                    
                                                    <div class="sm:flex sm:items-start">
                                                        <div class="mx-auto shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-50 sm:mx-0 sm:h-10 sm:w-10 border border-blue-100">
                                                            <i class="fas fa-file-invoice text-blue-600 text-lg"></i>
                                                        </div>
                                                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                                                            <h3 class="text-xl leading-6 font-bold text-gray-900 tracking-tight" id="modal-title">
                                                                Booking Reference #{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}
                                                            </h3>
                                                            <div class="mt-2">
                                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                                                    @if($booking->status === 'approved') bg-green-100 text-green-800 
                                                                    @elseif($booking->status === 'rejected') bg-red-100 text-red-800 
                                                                    @else bg-yellow-100 text-yellow-800 @endif">
                                                                    {{ strtoupper(str_replace('_', ' ', $booking->status)) }}
                                                                </span>
                                                            </div>

                                                            <div class="mt-6 border-t border-gray-200">
                                                                <dl class="divide-y divide-gray-100">
                                                                    <div class="py-3 grid grid-cols-3 gap-4 border-b border-gray-100 hover:bg-gray-50 transition-colors">
                                                                        <dt class="text-sm font-semibold text-gray-700">Vehicle</dt>
                                                                        <dd class="text-sm text-gray-900 col-span-2">{{ $booking->vehicle->name ?? '-' }}</dd>
                                                                    </div>
                                                                    <div class="py-3 grid grid-cols-3 gap-4 border-b border-gray-100 hover:bg-gray-50 transition-colors">
                                                                        <dt class="text-sm font-semibold text-gray-700">Driver</dt>
                                                                        <dd class="text-sm text-gray-900 col-span-2">{{ $booking->driver->name ?? '-' }}</dd>
                                                                    </div>
                                                                    <div class="py-3 grid grid-cols-3 gap-4 border-b border-gray-100 last:border-0 hover:bg-gray-50 transition-colors">
                                                                        <dt class="text-sm font-semibold text-gray-700">Start Date</dt>
                                                                        <dd class="text-xs text-gray-900 col-span-2 tracking-wide font-mono">
                                                                            {{ $booking->start_date ? \Carbon\Carbon::parse($booking->start_date)->format('Y-m-d H:i:s') : '-' }}
                                                                        </dd>
                                                                    </div>
                                                                    <div class="py-3 grid grid-cols-3 gap-4 border-b border-gray-100 last:border-0 hover:bg-gray-50 transition-colors">
                                                                        <dt class="text-sm font-semibold text-gray-700">Approval Date</dt>
                                                                        <dd class="text-xs text-gray-900 col-span-2 tracking-wide font-mono">
                                                                            @php
                                                                                $level2Approval = $booking->approvals->where('level', 2)->first();
                                                                            @endphp
                                                                            {{ $level2Approval && $level2Approval->status === 'approved' ? \Carbon\Carbon::parse($level2Approval->action_date)->format('d M Y H:i A') : 'Pending Approval' }}
                                                                        </dd>
                                                                    </div>
                                                                    <div class="py-3 grid grid-cols-3 gap-4 border-b border-gray-100 hover:bg-gray-50 transition-colors">
                                                                        <dt class="text-sm font-semibold text-gray-700">Destination</dt>
                                                                        <dd class="text-sm text-gray-900 col-span-2">{{ $booking->destination }}</dd>
                                                                    </div>
                                                                    
                                                                    <div class="py-4">
                                                                         <dt class="text-xs font-bold text-gray-500 uppercase tracking-widest mb-3">Approval Workflow</dt>
                                                                         <dd class="text-sm text-gray-900 bg-gray-50 rounded-lg p-3 border border-gray-100">
                                                                             <ul class="space-y-3">
                                                                                 @foreach($booking->approvals as $approval)
                                                                                     <li class="flex items-center justify-between text-sm">
                                                                                         <div class="flex items-center">
                                                                                             <div class="shrink-0 h-6 w-6 rounded-full flex items-center justify-center border mr-2 
                                                                                                {{ $approval->status == 'approved' ? 'bg-green-100 border-green-200 text-green-600' : ($approval->status == 'rejected' ? 'bg-red-100 border-red-200 text-red-600' : 'bg-yellow-50 border-yellow-200 text-yellow-600') }}">
                                                                                                 <i class="fas {{ $approval->status == 'approved' ? 'fa-check' : ($approval->status == 'rejected' ? 'fa-times' : 'fa-hourglass-half') }} text-xs"></i>
                                                                                             </div>
                                                                                             <span class="font-medium text-gray-700">Level {{ $approval->level }}</span>
                                                                                             <span class="text-gray-400 mx-2 text-xs">|</span>
                                                                                             <span class="text-gray-600">{{ $approval->approver->name }}</span>
                                                                                         </div>
                                                                                         <span class="px-2 py-0.5 rounded text-xs font-medium border {{ $approval->status == 'approved' ? 'bg-white border-green-200 text-green-700 shadow-sm' : ($approval->status == 'rejected' ? 'bg-white border-red-200 text-red-700 shadow-sm' : 'bg-gray-100 border-gray-200 text-gray-500') }}">
                                                                                             {{ ucfirst($approval->status) }}
                                                                                         </span>
                                                                                     </li>
                                                                                 @endforeach
                                                                             </ul>
                                                                         </dd>
                                                                    </div>
                                                                </dl>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse border-t border-gray-100">
                                                    <button type="button" class="w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm transition-colors" onclick="closeModal('booking-modal-{{$booking->id}}')">
                                                        Close Detail
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-4 whitespace-nowrap text-center text-gray-500">
                                No bookings found.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function openModal(id) {
        document.getElementById(id).classList.remove('hidden');
    }
    
    function closeModal(id) {
        document.getElementById(id).classList.add('hidden');
    }
</script>
@endsection
