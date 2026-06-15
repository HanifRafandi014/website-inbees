<nav x-data="{ open: false }" class="fixed w-full top-0 z-50 bg-white/95 backdrop-blur-sm shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">
            
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center space-x-3">
                <img src="{{ asset('images/logo-inbees.png') }}" alt="INBEES" class="h-12 w-auto">
            </a>
            
            <!-- Desktop Navigation -->
            <div class="hidden md:flex items-center space-x-8">
                <a href="{{ route('home') }}" class="text-inbees-black hover:text-inbees-orange font-medium transition-colors duration-300 {{ request()->routeIs('home') ? 'text-inbees-orange' : '' }}">
                    Home
                </a>
                <a href="{{ route('events.index') }}" class="text-inbees-black hover:text-inbees-orange font-medium transition-colors duration-300 {{ request()->routeIs('events.*') ? 'text-inbees-orange' : '' }}">
                    Events
                </a>
                <a href="{{ route('tenants.index') }}" class="text-inbees-black hover:text-inbees-orange font-medium transition-colors duration-300 {{ request()->routeIs('tenants.*') ? 'text-inbees-orange' : '' }}">
                    Tenants
                </a>
                <!--<a href="{{ route('products.index') }}" class="text-inbees-black hover:text-inbees-orange font-medium transition-colors duration-300 {{ request()->routeIs('products.*') ? 'text-inbees-orange' : '' }}">
                    Products
                </a>-->
                <a href="{{ route('gallery.index') }}" class="text-inbees-black hover:text-inbees-orange font-medium transition-colors duration-300 {{ request()->routeIs('gallery.*') ? 'text-inbees-orange' : '' }}">
                    Gallery
                </a>
                <a href="#team" class="text-inbees-black hover:text-inbees-orange font-medium transition-colors duration-300">
                    Team
                </a>
            </div>
            
            <!-- Mobile menu button -->
            <div class="md:hidden">
                <button @click="open = !open" class="text-inbees-black hover:text-inbees-orange focus:outline-none">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
    
    <!-- Mobile Navigation -->
    <div x-show="open" @click.away="open = false" class="md:hidden bg-white border-t border-gray-200">
        <div class="px-2 pt-2 pb-3 space-y-1">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md text-base font-medium text-inbees-black hover:bg-inbees-yellow/10 hover:text-inbees-orange">Home</a>
            <a href="{{ route('events.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-inbees-black hover:bg-inbees-yellow/10 hover:text-inbees-orange">Events</a>
            <a href="{{ route('tenants.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-inbees-black hover:bg-inbees-yellow/10 hover:text-inbees-orange">Tenants</a>
            <a href="{{ route('products.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-inbees-black hover:bg-inbees-yellow/10 hover:text-inbees-orange">Products</a>
            <a href="{{ route('gallery.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-inbees-black hover:bg-inbees-yellow/10 hover:text-inbees-orange">Gallery</a>
            <a href="#team" class="block px-3 py-2 rounded-md text-base font-medium text-inbees-black hover:bg-inbees-yellow/10 hover:text-inbees-orange">Team</a>
        </div>
    </div>
</nav>