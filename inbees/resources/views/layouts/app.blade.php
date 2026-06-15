<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'INBEES - Infinite Synergy, Seize Opportunity')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- AOS Animation -->
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />

     <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/logo-inbees.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/logo-inbees.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-inbees.png') }}">
    
    @stack('styles')
</head>
<body class="antialiased">
    
    <!-- Navbar -->
    @include('partials.navbar')
    
    <!-- Main Content -->
    <main>
        @yield('content')
    </main>
    
    <!-- Footer -->
    @include('partials.footer')
    
    <!-- Scripts -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <script>
        AOS.init({
            duration: 1000,
            once: true,
            offset: 100
        });
    </script>
    
    @stack('scripts')
</body>
</html>