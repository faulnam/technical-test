<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Mining Vehicle System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50 flex items-center justify-center h-screen font-sans antialiased">
    <div class="w-full max-w-md bg-white rounded-xl shadow-lg p-10 border border-gray-100">
        <div class="text-center mb-8">
            <div class="mx-auto h-12 w-12 bg-blue-600 rounded-lg flex items-center justify-center shadow-md mb-4 transform rotate-3">
                 <i class="fas fa-industry text-white text-xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-900">Welcome Back</h2>
            <p class="text-sm text-gray-500 mt-1">Sign in to your account</p>
        </div>
        
        @if($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded text-sm mb-6" role="alert">
                <p class="font-bold">Error</p>
                <p>{{ $errors->first() }}</p>
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1" for="email">Email Address</label>
                <div class="relative rounded-md shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-envelope text-gray-400 text-sm"></i>
                    </div>
                    <input class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-150 ease-in-out" id="email" name="email" type="email" placeholder="admin@example.com" required>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1" for="password">Password</label>
                <div class="relative rounded-md shadow-sm">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                         <i class="fas fa-lock text-gray-400 text-sm"></i>
                    </div>
                    <input class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-md leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition duration-150 ease-in-out" id="password" name="password" type="password" placeholder="••••••••" required>
                </div>
            </div>

            <div>
                <button class="w-full flex justify-center py-2.5 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out" type="submit">
                    Sign In
                </button>
            </div>
        </form>
        
        <div class="mt-8 border-t border-gray-100 pt-6">
            <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider text-center mb-3">Demo Credentials</h4>
            <div class="bg-gray-50 rounded-md p-3 text-xs text-gray-600 space-y-1">
                <div class="flex justify-between"><span>Admin:</span> <span class="font-mono">admin@example.com / password</span></div>
                <div class="flex justify-between"><span>Approver:</span> <span class="font-mono">supervisor@example.com / password</span></div>
                <div class="flex justify-between"><span>Approver:</span> <span class="font-mono">manager@example.com / password</span></div>
            </div>
        </div>
    </div>
</body>
</html>
