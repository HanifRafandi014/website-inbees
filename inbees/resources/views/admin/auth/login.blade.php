<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - INBEES</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

     <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-inbees.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-inbees.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-inbees.png') }}">
</head>
<body class="bg-gradient-to-br from-inbees-orange via-inbees-yellow to-inbees-orange min-h-screen flex items-center justify-center p-4">
    
    <div class="absolute inset-0 hexagon-pattern opacity-20"></div>
    
    <div class="relative w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <img src="{{ asset('images/logo-inbees.png') }}" alt="INBEES" class="h-20 mx-auto mb-4">
            <h1 class="font-retro text-3xl text-white text-shadow mb-2">Admin Panel</h1>
            <p class="text-white/80">Login to manage your content</p>
        </div>
        
        <!-- Login Card -->
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            
            @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
            @endif
            
            @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                {{ session('error') }}
            </div>
            @endif
            
            <form action="{{ route('admin.login.post') }}" method="POST" class="space-y-6">
                @csrf
                
                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Address</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required 
                           autofocus
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent @error('email') @enderror">
                    @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Password -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">Password</label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent @error('password') @enderror">
                    @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <!-- Remember Me -->
                <div class="flex items-center">
                    <input type="checkbox" 
                           id="remember" 
                           name="remember" 
                           class="w-4 h-4 text-inbees-orange border-gray-300 rounded focus:ring-inbees-orange">
                    <label for="remember" class="ml-2 text-sm text-gray-700">Remember me</label>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" class="w-full bg-gradient-to-r from-inbees-orange to-inbees-yellow text-white font-bold py-3 px-4 rounded-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300">
                    Login to Dashboard
                </button>
            </form>
            
            <!-- Back to Website -->
            <div class="mt-6 text-center">
                <a href="{{ route('home') }}" class="text-gray-600 hover:text-inbees-orange transition-colors duration-200 text-sm flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Back to Website
                </a>
            </div>
        </div>
        
        <!-- Test Credentials (Remove in production) -->
        <div class="mt-6 bg-white/20 backdrop-blur-sm rounded-lg p-4 text-white text-sm">
            <p class="font-bold mb-2">Test Credentials:</p>
            <p>Email: <span class="font-mono">admin@inbees.id</span></p>
            <p>Password: <span class="font-mono">password</span></p>
        </div>
    </div>
    
</body>
</html>