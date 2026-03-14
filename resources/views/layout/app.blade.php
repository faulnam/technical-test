<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Mining Vehicle System') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js" defer></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div x-data="{ sidebarOpen: false }" class="flex h-screen bg-gray-100">
        
        <!-- Mobile Sidebar Overlay -->
        <div :class="sidebarOpen ? 'block' : 'hidden'" @click="sidebarOpen = false" class="fixed z-20 inset-0 bg-black opacity-50 transition-opacity lg:hidden"></div>
    
        <!-- Sidebar -->
        <div :class="sidebarOpen ? 'translate-x-0 ease-out' : '-translate-x-full ease-in'" class="fixed z-30 inset-y-0 left-0 w-64 transition duration-300 transform bg-white border-r border-gray-200 overflow-y-auto lg:translate-x-0 lg:static lg:inset-0 flex flex-col">
            <div class="flex items-center justify-center mt-8 border-b border-gray-100 pb-4 mx-4">
                <div class="flex items-center text-gray-800">
                    <i class="fas fa-industry text-2xl mr-2 text-blue-600"></i>
                    <span class="text-xl font-bold tracking-wider">Ni-Mining</span>
                </div>
            </div>
    
            <nav class="mt-8 px-4 flex-grow">
                <a class="flex items-center mt-2 py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}" href="{{ route('dashboard') }}">
                    <i class="fas fa-tachometer-alt w-5 text-center {{ request()->routeIs('dashboard') ? 'text-blue-600' : 'text-gray-400' }}"></i>
                    <span class="mx-3 text-sm font-medium">Dashboard</span>
                </a>
    
                @if(auth()->user()->role === 'admin')
                <div class="mt-8 text-xs font-bold text-gray-400 uppercase tracking-widest pl-4 mb-3">Administration</div>
                    <a class="flex items-center mt-1 py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('vehicles.*') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}" href="{{ route('vehicles.index') }}">
                        <i class="fas fa-truck-pickup w-5 text-center {{ request()->routeIs('vehicles.*') ? 'text-blue-600' : 'text-gray-400' }}"></i>
                        <span class="mx-3 text-sm font-medium">Vehicles</span>
                    </a>
                    
                    <a class="flex items-center mt-1 py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('bookings.create') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}" href="{{ route('bookings.create') }}">
                        <i class="fas fa-plus-circle w-5 text-center {{ request()->routeIs('bookings.create') ? 'text-blue-600' : 'text-gray-400' }}"></i>
                        <span class="mx-3 text-sm font-medium">Book Vehicle</span>
                    </a>
                @endif

                <div class="mt-8 text-xs font-bold text-gray-400 uppercase tracking-widest pl-4 mb-3">Operational</div>
                <a class="flex items-center mt-1 py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('bookings.index') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}" href="{{ route('bookings.index') }}">
                    <i class="fas fa-clipboard-list w-5 text-center {{ request()->routeIs('bookings.index') ? 'text-blue-600' : 'text-gray-400' }}"></i>
                   <span class="mx-3 text-sm font-medium">Bookings & Approvals</span>
                </a>
            </nav>

            <!-- Bottom Profile Section for Sidebar -->
            <div class="p-4 border-t border-gray-200 bg-white">
                 <div class="flex items-center">
                    <img class="h-9 w-9 rounded-full object-cover mr-3 border border-gray-200" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=EBF8FF&color=3182CE" alt="avatar">
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ ucfirst(auth()->user()->role) }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden bg-gray-50">
            <!-- Top Header -->
            <header class="flex justify-between items-center py-4 px-6 bg-white shadow-sm border-b border-gray-200">
                <div class="flex items-center">
                    <button @click="sidebarOpen = true" class="text-gray-500 focus:outline-none lg:hidden mr-4">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h2 class="text-xl font-semibold text-gray-800">
                        @if(request()->routeIs('dashboard')) Dashboard 
                        @elseif(request()->routeIs('vehicles.*')) Vehicles Management
                        @elseif(request()->routeIs('bookings.create')) New Booking
                        @elseif(request()->routeIs('bookings.index')) Bookings & Approvals
                        @else Mining Vehicle System
                        @endif
                    </h2>
                </div>
    
                <div class="flex items-center space-x-4">
                    <div class="hidden md:flex items-center">
                         <div class="text-right mr-3">
                             <div class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</div>
                             <div class="text-xs text-gray-500">{{ ucfirst(auth()->user()->role) }}</div>
                         </div>
                         <img class="h-10 w-10 rounded-full border-2 border-slate-200" src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=0D8ABC&color=fff" alt="avatar">
                    </div>
                    
                    <div class="border-l pl-4 border-gray-300">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-gray-500 hover:text-red-600 transition duration-150" title="Logout">
                                <i class="fas fa-sign-out-alt text-lg"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </header>
    
            <!-- Main Content Area -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-50 p-6">
                <!-- Notifications -->
                @if(session('success'))
                    <div class="mb-6 flex items-center bg-green-50 border-l-4 border-green-500 p-4 shadow-sm rounded-r" role="alert">
                        <div class="text-green-500 mr-3">
                            <i class="fas fa-check-circle text-xl"></i>
                        </div>
                        <div>
                            <p class="font-bold text-green-800">Success</p>
                            <p class="text-sm text-green-700">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif
                @if(session('error'))
                    <div class="mb-6 flex items-center bg-red-50 border-l-4 border-red-500 p-4 shadow-sm rounded-r" role="alert">
                         <div class="text-red-500 mr-3">
                            <i class="fas fa-exclamation-circle text-xl"></i>
                        </div>
                        <div>
                            <p class="font-bold text-red-800">Error</p>
                            <p class="text-sm text-red-700">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                <!-- Page Content -->
                <div class="fade-in-up">
                    @yield('content')
                </div>
                
                <footer class="mt-10 py-6 border-t border-gray-200 text-center text-sm text-gray-500">
                    &copy; {{ date('Y') }} Nickel Mining Operations. All rights reserved.
                </footer>
            </main>
        </div>
    </div>
    
    <style>
        .fade-in-up {
            animation: fadeInUp 0.5s ease-out;
        }
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</body>
</html>
