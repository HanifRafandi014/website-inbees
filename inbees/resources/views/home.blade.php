@extends('layouts.app')

@section('title', 'INBEES - Infinite Synergy, Seize Opportunity')

@section('content')

<!-- PREMIUM NAVBAR - Glassmorphism dengan Animated Effects -->
<nav class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 bg-gradient-to-r from-inbees-black/95 via-gray-900/95 to-inbees-black/95 backdrop-blur-xl shadow-xl" id="navbar">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Logo Section -->
            <div class="flex items-center space-x-3 group cursor-pointer">
                <div class="w-12 h-12 hexagon bg-gradient-to-br from-inbees-yellow via-inbees-orange to-rose-500 p-0.5 group-hover:rotate-180 transition-transform duration-500">
                    <div class="hexagon w-full h-full bg-white flex items-center justify-center">
                        <img src="{{ asset('images/logo-inbees.png') }}" alt="INBEES" class="w-8 h-8">
                    </div>
                </div>
                <span class="font-retro text-2xl text-white font-bold group-hover:text-inbees-yellow transition-colors duration-300">INBEES</span>
            </div>
            
            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-1">
                <a href="#home" class="nav-link px-4 py-2 rounded-lg text-white/90 hover:text-white hover:bg-white/10 transition-all duration-300 font-medium">Home</a>
                <a href="#about" class="nav-link px-4 py-2 rounded-lg text-white/90 hover:text-white hover:bg-white/10 transition-all duration-300 font-medium">About</a>
                <a href="{{ route('events.index') }}" class="nav-link px-4 py-2 rounded-lg text-white/90 hover:text-white hover:bg-white/10 transition-all duration-300 font-medium">Events</a>
                <a href="{{ route('tenants.index') }}" class="nav-link px-4 py-2 rounded-lg text-white/90 hover:text-white hover:bg-white/10 transition-all duration-300 font-medium">Tenants</a>
                <a href="{{ route('gallery.index') }}" class="nav-link px-4 py-2 rounded-lg text-white/90 hover:text-white hover:bg-white/10 transition-all duration-300 font-medium">Gallery</a>
                <a href="#team" class="nav-link px-4 py-2 rounded-lg text-white/90 hover:text-white hover:bg-white/10 transition-all duration-300 font-medium">Team</a>
            </div>
            
            <!-- CTA Button -->
            <div class="hidden md:block">
                <a href="#" class="relative px-6 py-2.5 bg-gradient-to-r from-inbees-yellow via-amber-400 to-inbees-orange text-inbees-black font-bold rounded-lg overflow-hidden group">
                    <span class="relative z-10">Login</span>
                    <div class="absolute inset-0 bg-gradient-to-r from-rose-500 via-pink-500 to-purple-500 transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left duration-300"></div>
                    <span class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300 z-20 text-white font-bold">Login</span>
                </a>
            </div>
            
            <!-- Mobile Menu Button -->
            <button class="md:hidden text-white p-2" id="mobile-menu-btn">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>
    
    <!-- Mobile Menu -->
    <div class="md:hidden hidden bg-black/95 backdrop-blur-xl" id="mobile-menu">
        <div class="px-4 py-6 space-y-2">
            <a href="#home" class="block px-4 py-3 rounded-lg text-white hover:bg-white/10 transition-all duration-300">Home</a>
            <a href="#about" class="block px-4 py-3 rounded-lg text-white hover:bg-white/10 transition-all duration-300">About</a>
            <a href="{{ route('events.index') }}" class="block px-4 py-3 rounded-lg text-white hover:bg-white/10 transition-all duration-300">Events</a>
            <a href="{{ route('tenants.index') }}" class="block px-4 py-3 rounded-lg text-white hover:bg-white/10 transition-all duration-300">Tenants</a>
            <a href="#team" class="block px-4 py-3 rounded-lg text-white hover:bg-white/10 transition-all duration-300">Team</a>
            <a href="#" class="block mt-4 px-6 py-3 bg-gradient-to-r from-inbees-yellow to-inbees-orange text-inbees-black font-bold rounded-lg text-center">Login</a>
        </div>
    </div>
</nav>

<!-- EPIC HERO SECTION - Elegant Bright Theme dengan Orange Accent -->
<section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden">
    <!-- Elegant Bright Gradient Background -->
    <div class="absolute inset-0 bg-gradient-to-br from-orange-50 via-amber-50 to-yellow-50">
        <div class="absolute inset-0 bg-gradient-to-tr from-orange-100/60 via-amber-100/40 to-transparent animate-gradient"></div>
        <div class="absolute inset-0 bg-gradient-to-bl from-rose-100/30 via-pink-100/20 to-transparent animate-gradient-slow"></div>
    </div>
    
    <!-- Soft Hexagon Grid Pattern -->
    <div class="absolute inset-0 opacity-5">
        <div class="hexagon-pattern"></div>
    </div>
    
    <!-- Floating Geometric Shapes - Bright Colors -->
    <div class="absolute inset-0 overflow-hidden pointer-events-none">
        <!-- Elegant Floating Hexagons -->
        <div class="hexagon absolute top-20 left-10 w-40 h-40 bg-gradient-to-br from-orange-300/30 to-amber-300/30 animate-float backdrop-blur-sm border border-orange-200/50" style="animation-delay: 0s; animation-duration: 8s;"></div>
        <div class="hexagon absolute top-1/4 right-20 w-32 h-32 bg-gradient-to-br from-rose-300/30 to-pink-300/30 animate-float backdrop-blur-sm border border-rose-200/50" style="animation-delay: 1s; animation-duration: 10s;"></div>
        <div class="hexagon absolute bottom-20 left-1/4 w-48 h-48 bg-gradient-to-br from-amber-300/30 to-yellow-300/30 animate-float backdrop-blur-sm border border-amber-200/50" style="animation-delay: 2s; animation-duration: 12s;"></div>
        <div class="hexagon absolute bottom-1/3 right-1/3 w-36 h-36 bg-gradient-to-br from-orange-400/30 to-rose-300/30 animate-float backdrop-blur-sm border border-orange-200/50" style="animation-delay: 1.5s; animation-duration: 9s;"></div>
        
        <!-- Small Accent Hexagons -->
        <div class="hexagon absolute top-1/3 left-1/2 w-20 h-20 bg-gradient-to-br from-yellow-300/40 to-orange-300/40 animate-float backdrop-blur-sm" style="animation-delay: 0.5s; animation-duration: 7s;"></div>
        <div class="hexagon absolute top-2/3 right-1/4 w-24 h-24 bg-gradient-to-br from-pink-300/40 to-rose-300/40 animate-float backdrop-blur-sm" style="animation-delay: 2.5s; animation-duration: 11s;"></div>
    </div>
    
    <!-- Decorative Circles -->
    <div class="absolute top-10 right-10 w-64 h-64 bg-gradient-to-br from-orange-200/40 to-amber-200/40 rounded-full blur-3xl"></div>
    <div class="absolute bottom-10 left-10 w-72 h-72 bg-gradient-to-tr from-rose-200/40 to-pink-200/40 rounded-full blur-3xl"></div>
    
    <!-- Main Content -->
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center z-10 pt-20 pb-20">
        <!-- Lottie Animation - Rocket/Startup Animation -->
       <!-- <div data-aos="zoom-in" data-aos-duration="1000" class="mb-8">
            <lottie-player 
                src="https://lottie.host/5e1b47b5-3b8f-4d5d-ae7b-8c0211eb6d0e/K4Ob3RhJnD.json"
                background="transparent"
                speed="1"
                style="width: 280px; height: 280px; margin: 0 auto;"
                loop
                autoplay>
            </lottie-player>
        </div> -->
        
        <!-- Animated Logo dengan Glow Effect -->
        <div data-aos="fade-up" data-aos-duration="1200" data-aos-delay="200" class="mb-8">
            <div class="relative inline-block">
                <div class="absolute inset-0 bg-gradient-to-r from-orange-400 via-amber-400 to-yellow-400 blur-2xl opacity-30 animate-pulse"></div>
                <img src="{{ asset('images/logo-inbees.png') }}" alt="INBEES" class="relative mx-auto h-24 md:h-32 drop-shadow-2xl hover:scale-110 transition-transform duration-500 filter brightness-110">
            </div>
        </div>
        
        <!-- Main Title dengan Gradient Text -->
        <h1 class="font-retro text-6xl md:text-8xl lg:text-9xl mb-6" data-aos="fade-down" data-aos-delay="200" data-aos-duration="1000">
            <span class="bg-gradient-to-r from-orange-600 via-amber-500 to-orange-600 bg-clip-text text-transparent animate-gradient-x drop-shadow-lg">
                INBEES
            </span>
        </h1>
        
        <!-- Tagline dengan Word Animation -->
        <div class="font-modern text-2xl md:text-4xl text-gray-800 mb-4 font-bold" data-aos="fade-up" data-aos-delay="400" data-aos-duration="1000">
            <span class="inline-block hover:text-orange-600 hover:scale-110 transition-all duration-300 cursor-default">Infinite</span> 
            <span class="inline-block hover:text-amber-600 hover:scale-110 transition-all duration-300 cursor-default">Synergy,</span> 
            <span class="inline-block hover:text-orange-500 hover:scale-110 transition-all duration-300 cursor-default">Seize</span> 
            <span class="inline-block hover:text-rose-600 hover:scale-110 transition-all duration-300 cursor-default">Opportunity</span>
        </div>
        
        <!-- Description -->
        <p class="font-modern text-lg md:text-xl text-gray-700 max-w-3xl mx-auto mb-12 leading-relaxed" data-aos="fade-up" data-aos-delay="600" data-aos-duration="1000">
            Empowering startups and entrepreneurs through innovation, collaboration, and sustainable growth. Join us in building the future of business.
        </p>
        
        <!-- Premium CTA Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center mb-16" data-aos="fade-up" data-aos-delay="800" data-aos-duration="1000">
            <a href="{{ route('events.index') }}" class="group relative px-8 py-4 bg-gradient-to-r from-orange-500 via-amber-500 to-orange-500 rounded-xl font-bold text-lg text-white overflow-hidden shadow-2xl hover:shadow-orange-300 transition-all duration-300 hover:scale-105">
                <span class="relative z-10 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5 group-hover:rotate-12 transition-transform duration-300" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path>
                    </svg>
                    Explore Events
                </span>
                <div class="absolute inset-0 bg-gradient-to-r from-rose-600 to-pink-600 transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left duration-300"></div>
            </a>
            
            <a href="{{ route('tenants.index') }}" class="group relative px-8 py-4 bg-white/80 backdrop-blur-sm border-2 border-orange-300 rounded-xl font-bold text-lg text-orange-600 overflow-hidden hover:bg-white hover:border-orange-400 transition-all duration-300 shadow-lg hover:shadow-xl hover:scale-105">
                <span class="relative z-10 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5 group-hover:rotate-12 transition-transform duration-300" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"></path>
                    </svg>
                    Meet Our Tenants
                </span>
            </a>
        </div>
        
        <!-- Stats Counter dengan Premium Design -->
        <div class="grid grid-cols-3 gap-6 md:gap-8 max-w-5xl mx-auto" data-aos="fade-up" data-aos-delay="1000">
            <div class="group relative bg-white/70 backdrop-blur-lg rounded-2xl p-6 border-2 border-orange-200 hover:border-orange-400 transition-all duration-500 cursor-pointer overflow-hidden shadow-lg hover:shadow-xl">
                <div class="absolute inset-0 bg-gradient-to-br from-orange-100/50 to-amber-100/50 opacity-0 group-hover:opacity-100 transition-all duration-500"></div>
                <div class="relative text-center">
                    <div class="font-retro text-5xl md:text-7xl bg-gradient-to-r from-orange-600 to-amber-600 bg-clip-text text-transparent mb-2 group-hover:scale-110 transition-transform duration-300" data-counter="{{ $stats['totalTenants'] }}">0</div>
                    <div class="font-modern text-sm md:text-base text-gray-700 font-semibold">Active Tenants</div>
                </div>
            </div>
            
            <div class="group relative bg-white/70 backdrop-blur-lg rounded-2xl p-6 border-2 border-rose-200 hover:border-rose-400 transition-all duration-500 cursor-pointer overflow-hidden shadow-lg hover:shadow-xl">
                <div class="absolute inset-0 bg-gradient-to-br from-rose-100/50 to-pink-100/50 opacity-0 group-hover:opacity-100 transition-all duration-500"></div>
                <div class="relative text-center">
                    <div class="font-retro text-5xl md:text-7xl bg-gradient-to-r from-rose-600 to-pink-600 bg-clip-text text-transparent mb-2 group-hover:scale-110 transition-transform duration-300" data-counter="{{ $stats['totalEvents'] }}">0</div>
                    <div class="font-modern text-sm md:text-base text-gray-700 font-semibold">Events Held</div>
                </div>
            </div>
            
            <div class="group relative bg-white/70 backdrop-blur-lg rounded-2xl p-6 border-2 border-amber-200 hover:border-amber-400 transition-all duration-500 cursor-pointer overflow-hidden shadow-lg hover:shadow-xl">
                <div class="absolute inset-0 bg-gradient-to-br from-amber-100/50 to-yellow-100/50 opacity-0 group-hover:opacity-100 transition-all duration-500"></div>
                <div class="relative text-center">
                    <div class="font-retro text-5xl md:text-7xl bg-gradient-to-r from-amber-600 to-yellow-600 bg-clip-text text-transparent mb-2 group-hover:scale-110 transition-transform duration-300" data-counter="{{ $stats['totalProducts'] }}">0</div>
                    <div class="font-modern text-sm md:text-base text-gray-700 font-semibold">Products Launched</div>
                </div>
            </div>
        </div>

        @if($nextEvent)
            <div class="mt-20 mb-16 flex flex-col items-center" data-aos="fade-up">
                <h3 class="font-retro text-xl md:text-2xl text-gray-700 mb-8 uppercase tracking-wider">Event Selanjutnya Dimulai Dalam:</h3>
                
                <div class="flex space-x-4 md:space-x-10 text-center items-center">
                    <div class="flex flex-col">
                        <span id="days" class="font-retro text-5xl md:text-7xl bg-gradient-to-r from-orange-600 to-amber-600 bg-clip-text text-transparent">00</span>
                        <p class="text-gray-500 text-xs md:text-sm font-semibold uppercase mt-2">Days</p>
                    </div>
                    
                    <div class="font-retro text-4xl md:text-6xl text-orange-500 pb-6">:</div>
                    
                    <div class="flex flex-col">
                        <span id="hours" class="font-retro text-5xl md:text-7xl bg-gradient-to-r from-orange-600 to-amber-600 bg-clip-text text-transparent">00</span>
                        <p class="text-gray-500 text-xs md:text-sm font-semibold uppercase mt-2">Hours</p>
                    </div>
                    
                    <div class="font-retro text-4xl md:text-6xl text-orange-500 pb-6">:</div>
                    
                    <div class="flex flex-col">
                        <span id="minutes" class="font-retro text-5xl md:text-7xl bg-gradient-to-r from-orange-600 to-amber-600 bg-clip-text text-transparent">00</span>
                        <p class="text-gray-500 text-xs md:text-sm font-semibold uppercase mt-2">Minutes</p>
                    </div>
                    
                    <div class="font-retro text-4xl md:text-6xl text-orange-500 pb-6">:</div>
                    
                    <div class="flex flex-col">
                        <span id="seconds" class="font-retro text-5xl md:text-7xl bg-gradient-to-r from-orange-600 to-amber-600 bg-clip-text text-transparent">00</span>
                        <p class="text-gray-500 text-xs md:text-sm font-semibold uppercase mt-2">Seconds</p>
                    </div>
                </div>

                <a href="https://docs.google.com/forms/d/e/1FAIpQLSfa5dOsTOotqMVDmkdBs7Z2akhKaaezNp2nzjaz4MI9DO6Skw/viewform" class="mt-12 group relative px-10 py-4 bg-gradient-to-r from-orange-500 to-amber-500 text-white font-bold rounded-full overflow-hidden shadow-orange-200 shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-orange-300">
                    <span class="relative z-10">Daftar Sekarang</span>
                    <div class="absolute inset-0 bg-white/20 transform -skew-x-12 translate-x-full group-hover:translate-x-[-150%] transition-transform duration-700"></div>
                </a>
            </div>
        @endif
    </div>
</section>

<!-- TIMELINE KEMNAKER STYLE (DINAMIS) -->
<section class="py-20 bg-[#FAFAFA]">
    <div class="max-w-7xl mx-auto px-4">

        <!-- Header -->
        <div class="mb-12">
            <span class="inline-flex items-center gap-2 text-sm text-inbees-orange font-semibold mb-2">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M7 10h5v5H7z"></path>
                </svg>
                Batch 1
            </span>

            <h2 class="font-retro text-2xl md:text-3xl text-gray-800">
                Jadwal Pelaksanaan Pendaftaran Calon Inkubator Bisnis 2026
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Berikut rangkaian proses program pendaftaran calon inkubator bisnis 2026 yang akan dilaksanakan.
            </p>
        </div>

        @php
            $circlePx = match($timelineSize) {
                'xl' => '56px',
                'md' => '44px',
                default => '36px',
            };

            $circleClass = match($timelineSize) {
                'xl' => 'w-14 h-14',
                'md' => 'w-11 h-11',
                default => 'w-9 h-9',
            };

            $iconClass = match($timelineSize) {
                'xl' => 'w-6 h-6',
                'md' => 'w-5 h-5',
                default => 'w-4 h-4',
            };
        @endphp

        <!-- Timeline -->
        <div class="relative" style="--circle-size: {{ $circlePx }};">

            <!-- Base line -->
            <div
                class="absolute left-0 right-0 h-[2px] bg-gray-300"
                style="top: calc(var(--circle-size) / 2);">
            </div>

            <!-- Active line -->
            <div
                class="absolute left-0 h-[2px] bg-inbees-orange transition-all duration-500"
                style="
                    top: calc(var(--circle-size) / 2);
                    width: {{
                        collect($timeline)->filter(fn($s) => $s['active'])->count()
                        / $timelineCount * 100
                    }}%;
                ">
            </div>

            <!-- Steps -->
            <div
                class="grid relative"
                style="grid-template-columns: repeat({{ $timelineCount }}, minmax(0,1fr));"
            >
                @foreach($timeline as $step)
                    <div class="flex flex-col items-center text-center group cursor-pointer">

                        <!-- Circle wrapper (PATOKAN GARIS) -->
                        <div class="relative" style="height: var(--circle-size);">
                            <div class="
                                absolute left-1/2 -translate-x-1/2
                                {{ $circleClass }}
                                rounded-full flex items-center justify-center
                                transition-all duration-300
                                {{ $step['active']
                                    ? 'bg-inbees-orange text-white'
                                    : 'bg-gray-200 text-gray-400'
                                }}
                                group-hover:scale-110
                            ">
                                <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2" d="M5 7h14M5 12h14M5 17h10"/>
                                </svg>
                            </div>
                        </div>

                        <!-- Title -->
                        <p class="mt-3 text-xs font-medium text-gray-700 leading-snug max-w-[140px]">
                            {{ $step['title'] }}
                        </p>

                        <!-- Date -->
                        <p class="text-[11px] text-gray-500 mt-1">
                            {{ $step['start']->format('d M') }} – {{ $step['end']->format('d M Y') }}
                        </p>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</section>


<!-- ABOUT SECTION - Redesigned dengan Bento Grid Style -->
<section id="about" class="py-24 bg-gradient-to-b from-white to-gray-50 relative overflow-hidden">
    <!-- Background Accents -->
    <div class="absolute top-0 right-0 w-1/2 h-1/2 bg-gradient-to-bl from-inbees-yellow/5 via-inbees-orange/5 to-transparent rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-1/2 h-1/2 bg-gradient-to-tr from-rose-500/5 via-pink-500/5 to-transparent rounded-full blur-3xl"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <!-- Section Header -->
        <div class="text-center mb-16" data-aos="fade-up">
            <div class="inline-block mb-4">
                <span class="px-4 py-2 bg-gradient-to-r from-inbees-yellow/20 to-inbees-orange/20 rounded-full text-inbees-orange font-bold text-sm uppercase tracking-wider">About Us</span>
            </div>
            <h2 class="font-retro text-4xl md:text-6xl bg-gradient-to-r from-inbees-black via-gray-800 to-inbees-black bg-clip-text text-transparent mb-6">
                What is INBEES?
            </h2>
            <p class="font-modern text-xl text-gray-600 max-w-3xl mx-auto">
                A premier business incubator transforming bold ideas into successful ventures
            </p>
        </div>
        
        <!-- Bento Grid Layout -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Large Feature Card -->
            <div class="lg:col-span-2 bg-gradient-to-br from-inbees-orange via-amber-500 to-inbees-yellow rounded-3xl p-8 md:p-12 text-white relative overflow-hidden group" data-aos="fade-up">
                <div class="absolute inset-0 bg-gradient-to-br from-rose-500/0 to-pink-500/0 group-hover:from-rose-500/30 group-hover:to-pink-500/30 transition-all duration-500"></div>
                <div class="relative z-10">
                    <h3 class="font-retro text-3xl md:text-4xl mb-4">Our Mission</h3>
                    <p class="font-modern text-lg mb-6 leading-relaxed text-white/95">
                        INBEES is dedicated to nurturing innovative startups and fostering entrepreneurial excellence. We provide comprehensive support, mentorship, and resources to transform your vision into reality.
                    </p>
                    <p class="font-modern text-lg leading-relaxed text-white/95">
                        Through our programs, we create infinite synergies between entrepreneurs, investors, and industry experts, helping you seize every opportunity for growth and success.
                    </p>
                    <a href="{{ route('tenants.index') }}" class="inline-flex items-center gap-2 mt-6 px-6 py-3 bg-white text-inbees-orange font-bold rounded-xl hover:bg-inbees-black hover:text-white transition-all duration-300 shadow-xl">
                        Join Our Community
                        <svg class="w-5 h-5 group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </a>
                </div>
            </div>
            
            <!-- Icon Feature Cards -->
            <div class="space-y-6" data-aos="fade-up" data-aos-delay="100">
                <div class="group bg-white rounded-3xl p-6 shadow-lg hover:shadow-2xl transition-all duration-500 border border-gray-100 hover:border-inbees-yellow/30">
                    <div class="w-16 h-16 bg-gradient-to-br from-inbees-yellow to-inbees-orange rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z"></path>
                        </svg>
                    </div>
                    <h4 class="font-bold text-xl text-inbees-black mb-2">Expert Mentorship</h4>
                    <p class="text-gray-600">Learn from industry leaders and experienced entrepreneurs</p>
                </div>
                
                <div class="group bg-white rounded-3xl p-6 shadow-lg hover:shadow-2xl transition-all duration-500 border border-gray-100 hover:border-rose-500/30">
                    <div class="w-16 h-16 bg-gradient-to-br from-rose-500 to-pink-500 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 6V5a3 3 0 013-3h2a3 3 0 013 3v1h2a2 2 0 012 2v3.57A22.952 22.952 0 0110 13a22.95 22.95 0 01-8-1.43V8a2 2 0 012-2h2zm2-1a1 1 0 011-1h2a1 1 0 011 1v1H8V5zm1 5a1 1 0 011-1h.01a1 1 0 110 2H10a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <h4 class="font-bold text-xl text-inbees-black mb-2">Funding Support</h4>
                    <p class="text-gray-600">Connect with investors and access funding opportunities</p>
                </div>
            </div>
            
            <div class="space-y-6" data-aos="fade-up" data-aos-delay="200">
                <div class="group bg-white rounded-3xl p-6 shadow-lg hover:shadow-2xl transition-all duration-500 border border-gray-100 hover:border-purple-500/30">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-indigo-500 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                        </svg>
                    </div>
                    <h4 class="font-bold text-xl text-inbees-black mb-2">Network Building</h4>
                    <p class="text-gray-600">Join a thriving community of entrepreneurs</p>
                </div>
                
                <div class="group bg-white rounded-3xl p-6 shadow-lg hover:shadow-2xl transition-all duration-500 border border-gray-100 hover:border-amber-500/30">
                    <div class="w-16 h-16 bg-gradient-to-br from-amber-400 to-orange-500 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                        <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"></path>
                        </svg>
                    </div>
                    <h4 class="font-bold text-xl text-inbees-black mb-2">Growth Acceleration</h4>
                    <p class="text-gray-600">Scale your business with proven strategies</p>
                </div>
            </div>
            
            <!-- Stats Card -->
            <div class="lg:col-span-2 bg-gradient-to-br from-inbees-black via-gray-900 to-inbees-black rounded-3xl p-8 text-white relative overflow-hidden" data-aos="fade-up" data-aos-delay="300">
                <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-bl from-inbees-yellow/20 to-transparent rounded-full blur-3xl"></div>
                <div class="relative z-10">
                    <h3 class="font-retro text-2xl md:text-3xl mb-6">Success By Numbers</h3>
                    <div class="grid grid-cols-3 gap-6">
                        <div class="text-center">
                            <div class="text-4xl font-bold text-inbees-yellow mb-2">98%</div>
                            <div class="text-sm text-gray-400">Success Rate</div>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-rose-500 mb-2">5M+</div>
                            <div class="text-sm text-gray-400">Funding Raised</div>
                        </div>
                        <div class="text-center">
                            <div class="text-4xl font-bold text-purple-500 mb-2">24/7</div>
                            <div class="text-sm text-gray-400">Support</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- UPCOMING EVENTS SECTION - Premium Card Design -->
@if($upcomingEvents->count() > 0)
<section class="py-24 bg-gradient-to-b from-gray-50 to-white relative overflow-hidden">
    <!-- Background Effects -->
    <div class="absolute top-1/4 left-0 w-96 h-96 bg-gradient-to-r from-inbees-yellow/10 to-inbees-orange/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-1/4 right-0 w-96 h-96 bg-gradient-to-l from-rose-500/10 to-pink-500/10 rounded-full blur-3xl"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <!-- Section Header -->
        <div class="text-center mb-16" data-aos="fade-up">
            <div class="inline-block mb-4">
                <span class="px-4 py-2 bg-gradient-to-r from-rose-500/20 to-pink-500/20 rounded-full text-rose-600 font-bold text-sm uppercase tracking-wider">Events</span>
            </div>
            <h2 class="font-retro text-4xl md:text-6xl bg-gradient-to-r from-inbees-black via-gray-800 to-inbees-black bg-clip-text text-transparent mb-6">
                Upcoming Events
            </h2>
            <p class="font-modern text-xl text-gray-600 max-w-3xl mx-auto">
                Don't miss out on our exciting programs and workshops
            </p>
        </div>
        
        <!-- Events Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($upcomingEvents as $event)
            <div class="group bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 border border-gray-100 hover:border-inbees-yellow/30" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <!-- Image Container -->
                <div class="relative overflow-hidden h-56">
                    @if($event->thumbnail)
                    <img src="{{ asset('storage/' . $event->thumbnail) }}" alt="{{ $event->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                    @else
                    <div class="w-full h-full bg-gradient-to-br from-inbees-orange via-amber-500 to-inbees-yellow flex items-center justify-center">
                        <svg class="w-20 h-20 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    @endif
                    <!-- Gradient Overlay -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <!-- Date Badge -->
                    <div class="absolute top-4 right-4 bg-white rounded-2xl px-4 py-2 shadow-lg backdrop-blur-sm">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-inbees-orange">{{ $event->start_date->format('d') }}</div>
                            <div class="text-xs font-semibold text-gray-600">{{ $event->start_date->format('M') }}</div>
                        </div>
                    </div>
                </div>
                
                <!-- Content -->
                <div class="p-6">
                    <h3 class="font-bold text-xl text-inbees-black mb-3 group-hover:text-inbees-orange transition-colors duration-300 line-clamp-2">
                        {{ $event->title }}
                    </h3>
                    <p class="text-gray-600 mb-4 line-clamp-2 text-sm leading-relaxed">
                        {{ Str::limit($event->description, 100) }}
                    </p>
                    
                    <!-- Location -->
                    <div class="flex items-center text-sm text-gray-500 mb-6">
                        <svg class="w-4 h-4 mr-2 text-inbees-orange" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $event->location }}
                    </div>
                    
                    <!-- CTA Button -->
                    <a href="{{ route('events.show', $event->slug) }}" class="block w-full text-center px-6 py-3 bg-gradient-to-r from-inbees-yellow to-inbees-orange text-inbees-black font-bold rounded-xl hover:shadow-lg transition-all duration-300 group-hover:scale-105">
                        View Details
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- View All Button -->
        <div class="text-center mt-16" data-aos="fade-up">
            <a href="{{ route('events.index') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-white border-2 border-gray-300 text-inbees-black font-bold rounded-xl hover:border-inbees-orange hover:text-inbees-orange transition-all duration-300 shadow-lg hover:shadow-xl">
                View All Events
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </div>
</section>
@endif

<!-- TEAM SECTION - Hexagon Gallery Design -->
<section id="team" class="py-24 bg-gradient-to-br from-inbees-black via-gray-900 to-inbees-black relative overflow-hidden">
    <!-- Animated Background -->
    <div class="absolute inset-0 hexagon-pattern opacity-5"></div>
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-gradient-to-br from-inbees-yellow/10 to-inbees-orange/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-gradient-to-tl from-rose-500/10 to-pink-500/10 rounded-full blur-3xl"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <!-- Section Header -->
        <div class="text-center mb-16" data-aos="fade-up">
            <div class="inline-block mb-4">
                <span class="px-4 py-2 bg-gradient-to-r from-purple-500/20 to-indigo-500/20 rounded-full text-purple-400 font-bold text-sm uppercase tracking-wider">Our Team</span>
            </div>
            <h2 class="font-retro text-4xl md:text-6xl bg-gradient-to-r from-white via-gray-300 to-white bg-clip-text text-transparent mb-6">
                Meet Our Team
            </h2>
            <p class="font-modern text-xl text-gray-400 max-w-3xl mx-auto">
                The brilliant minds behind INBEES innovation
            </p>
        </div>
        
        <!-- Team Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($teams as $member)
            <div class="group" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <!-- Hexagon Photo -->
                <div class="relative mb-6">
                    <div class="relative w-52 h-52 mx-auto">
                        <!-- Static Border (no rotation) -->
                        <div class="hexagon w-full h-full bg-gradient-to-br from-inbees-yellow via-inbees-orange to-rose-500 p-1 transition-all duration-300">
                            <div class="hexagon w-full h-full overflow-hidden bg-gray-900">
                                @if($member->photo)
                                <img src="{{ asset('storage/' . $member->photo) }}" alt="{{ $member->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                                @else
                                <div class="w-full h-full bg-gradient-to-br from-gray-700 to-gray-800 flex items-center justify-center">
                                    <svg class="w-24 h-24 text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                    </svg>
                                </div>
                                @endif
                            </div>
                        </div>
                        <!-- Glow Effect -->
                        <div class="absolute inset-0 bg-gradient-to-br from-inbees-yellow/0 to-inbees-orange/0 group-hover:from-inbees-yellow/20 group-hover:to-inbees-orange/20 rounded-full blur-2xl transition-all duration-500"></div>
                    </div>
                </div>
                
                <!-- Member Info -->
                <div class="text-center">
                    <h3 class="font-bold text-xl text-white mb-1 group-hover:text-inbees-yellow transition-colors duration-300">
                        {{ $member->name }}
                    </h3>
                    <p class="text-inbees-orange font-semibold mb-3">
                        {{ $member->position }}
                    </p>
                    
                    @if($member->bio)
                    <p class="text-gray-400 text-sm mb-4 line-clamp-3 px-2">
                        {{ $member->bio }}
                    </p>
                    @endif
                    
                    <!-- Social Links -->
                    <div class="flex justify-center space-x-3">
                        @if($member->email)
                        <a href="mailto:{{ $member->email }}" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-gray-400 hover:text-inbees-yellow hover:bg-white/20 transition-all duration-300">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                            </svg>
                        </a>
                        @endif
                        
                        @if($member->linkedin)
                        <a href="{{ $member->linkedin }}" target="_blank" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-gray-400 hover:text-inbees-yellow hover:bg-white/20 transition-all duration-300">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.338 16.338H13.67V12.16c0-.995-.017-2.277-1.387-2.277-1.39 0-1.601 1.086-1.601 2.207v4.248H8.014v-8.59h2.559v1.174h.037c.356-.675 1.227-1.387 2.526-1.387 2.703 0 3.203 1.778 3.203 4.092v4.711zM5.005 6.575a1.548 1.548 0 11-.003-3.096 1.548 1.548 0 01.003 3.096zm-1.337 9.763H6.34v-8.59H3.667v8.59zM17.668 1H2.328C1.595 1 1 1.581 1 2.298v15.403C1 18.418 1.595 19 2.328 19h15.34c.734 0 1.332-.582 1.332-1.299V2.298C19 1.581 18.402 1 17.668 1z" clip-rule="evenodd"></path>
                            </svg>
                        </a>
                        @endif
                        
                        @if($member->instagram)
                        <a href="https://instagram.com/{{ $member->instagram }}" target="_blank" class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-gray-400 hover:text-inbees-yellow hover:bg-white/20 transition-all duration-300">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"></path>
                            </svg>
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- FEATURED TENANTS SECTION -->
@if($featuredTenants->count() > 0)
<section class="py-24 bg-gradient-to-b from-white to-gray-50 relative overflow-hidden">
    <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-br from-inbees-yellow/5 via-transparent to-rose-500/5"></div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <!-- Section Header -->
        <div class="text-center mb-16" data-aos="fade-up">
            <div class="inline-block mb-4">
                <span class="px-4 py-2 bg-gradient-to-r from-amber-500/20 to-orange-500/20 rounded-full text-orange-600 font-bold text-sm uppercase tracking-wider">Success Stories</span>
            </div>
            <h2 class="font-retro text-4xl md:text-6xl bg-gradient-to-r from-inbees-black via-gray-800 to-inbees-black bg-clip-text text-transparent mb-6">
                Featured Tenants
            </h2>
            <p class="font-modern text-xl text-gray-600 max-w-3xl mx-auto">
                Success stories from our incubation program
            </p>
        </div>
        
        <!-- Tenants Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($featuredTenants as $tenant)
            <div class="group bg-white rounded-3xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-500 border border-gray-100 hover:border-inbees-orange/30" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="p-8">
                    <!-- Logo & Name -->
                    <div class="flex items-center mb-6">
                        @if($tenant->logo)
                        <div class="w-16 h-16 rounded-2xl overflow-hidden bg-gray-50 flex items-center justify-center mr-4 group-hover:scale-110 transition-transform duration-300">
                            <img src="{{ asset('storage/' . $tenant->logo) }}" alt="{{ $tenant->name }}" class="w-full h-full object-contain p-2">
                        </div>
                        @else
                        <div class="w-16 h-16 hexagon bg-gradient-to-br from-inbees-orange via-amber-500 to-inbees-yellow flex items-center justify-center mr-4 group-hover:rotate-12 transition-transform duration-300">
                            <span class="text-white font-bold text-2xl">{{ substr($tenant->name, 0, 1) }}</span>
                        </div>
                        @endif
                        <div>
                            <h3 class="font-bold text-xl text-inbees-black group-hover:text-inbees-orange transition-colors duration-300">
                                {{ $tenant->name }}
                            </h3>
                            <div class="flex items-center gap-2 text-sm text-gray-500">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
                                </svg>
                                {{ $tenant->products->count() }} Products
                            </div>
                        </div>
                    </div>
                    
                    <!-- Description -->
                    <p class="text-gray-600 mb-6 line-clamp-3 leading-relaxed">
                        {{ $tenant->description }}
                    </p>
                    
                    <!-- CTA Button -->
                    <a href="{{ route('tenants.show', $tenant->slug) }}" class="block w-full text-center px-6 py-3 bg-gradient-to-r from-inbees-black to-gray-800 text-white font-bold rounded-xl hover:shadow-lg transition-all duration-300 group-hover:scale-105">
                        View Details
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- View All Button -->
        <div class="text-center mt-16" data-aos="fade-up">
            <a href="{{ route('tenants.index') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-white border-2 border-gray-300 text-inbees-black font-bold rounded-xl hover:border-inbees-orange hover:text-inbees-orange transition-all duration-300 shadow-lg hover:shadow-xl">
                View All Tenants
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                </svg>
            </a>
        </div>
    </div>
</section>
@endif

<!-- View Testimoni -->
<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Testimonials</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
            @foreach($testimonials as $item)
            <div class="flex flex-col items-center text-center">
                <div class="w-28 h-28 mb-6 shadow-lg rounded-full overflow-hidden border-4 border-gray-100">
                    @if($item->photo)
                        <img src="{{ asset('storage/' . $item->photo) }}" class="w-full h-full object-cover">
                    @else
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($item->registration->name) }}&background=random" class="w-full h-full object-cover">
                    @endif
                </div>

                <h4 class="text-xl font-bold text-gray-800 leading-tight">{{ $item->registration->name }}</h4>
                <p class="text-blue-600 font-semibold text-sm mb-4">{{ $item->registration->institution }}</p>

                <div class="mb-6 relative">
                    <p class="text-gray-600 italic px-4">
                        <span class="text-l font-serif text-black-400">"{{ $item->testimoni }}"</span>
                    </p>
                </div>

                <div class="flex text-yellow-400 space-x-1">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= $item->bintang)
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                        @else
                            <svg class="w-5 h-5 fill-current text-gray-300" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                        @endif
                    @endfor
                </div>
            </div>
            @endforeach
        </div>


    </div>
</section>

<!-- View QnA -->
<section id="why-us" class="py-24 bg-white relative overflow-hidden">
    <div class="absolute top-0 right-0 w-96 h-96 bg-inbees-orange/5 rounded-full blur-3xl -mr-48 -mt-48"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-inbees-yellow/10 rounded-full blur-3xl -ml-48 -mb-48"></div>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16" data-aos="fade-up">
            <div class="inline-block mb-4">
                <span class="px-4 py-2 bg-gradient-to-r from-inbees-yellow/20 to-inbees-orange/20 rounded-full text-inbees-orange font-bold text-sm uppercase tracking-wider">
                    Mengapa Harus Kami?
                </span>
            </div>
            <h2 class="font-retro text-3xl md:text-5xl bg-gradient-to-r from-inbees-black via-gray-700 to-inbees-black bg-clip-text text-transparent mb-6">
                Frequently Asked Questions
            </h2>
            <p class="font-modern text-lg text-gray-600 max-w-2xl mx-auto">
                Temukan alasan mengapa ratusan startup memilih INBEES sebagai partner pertumbuhan bisnis mereka.
            </p>
        </div>

        <div class="space-y-4" x-data="{ openIndex: 0 }">
            @foreach($whyUsData as $index => $item)
            <div 
                class="group border-2 transition-all duration-300 rounded-2xl overflow-hidden"
                :class="openIndex === {{ $index }} ? 'border-inbees-orange shadow-lg' : 'border-gray-100 hover:border-inbees-yellow/50'"
                data-aos="fade-up" 
                data-aos-delay="{{ $index * 100 }}"
            >
                <button
                    @click="openIndex = (openIndex === {{ $index }} ? null : {{ $index }})"
                    class="w-full px-6 py-5 flex items-center justify-between text-left focus:outline-none"
                >
                    <span 
                        class="font-bold text-lg md:text-xl transition-colors duration-300"
                        :class="openIndex === {{ $index }} ? 'text-inbees-orange' : 'text-inbees-black group-hover:text-inbees-orange'"
                    >
                        {{ $item['question'] }}
                    </span>
                    <span 
                        class="flex-shrink-0 ml-4 transition-transform duration-300"
                        :class="openIndex === {{ $index }} ? 'rotate-180' : ''"
                    >
                        <svg class="w-6 h-6" :class="openIndex === {{ $index }} ? 'text-inbees-orange' : 'text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </span>
                </button>
                
                <div 
                    class="transition-all duration-500 ease-in-out overflow-hidden"
                    x-show="openIndex === {{ $index }}"
                    x-collapse
                    style="display: none;" 
                >
                    <div class="py-6 px-6 bg-gray-50/50 border-t border-gray-100">
                        <p class="text-gray-600 leading-relaxed text-lg">
                            {{ $item['answer'] }}
                        </p>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-16 p-8 bg-gradient-to-br from-inbees-black to-gray-900 rounded-3xl text-center shadow-2xl" data-aos="zoom-in">
            <h3 class="text-white font-retro text-xl mb-4">Siap untuk mulai?</h3>
            <p class="text-gray-400 mb-8">Dapatkan akses ke ekosistem startup terbesar dan mulai perjalanan bisnismu hari ini.</p>
            <a href="https://docs.google.com/forms/d/e/1FAIpQLSfa5dOsTOotqMVDmkdBs7Z2akhKaaezNp2nzjaz4MI9DO6Skw/viewform" class="inline-block px-8 py-3 bg-inbees-orange text-white font-bold rounded-xl hover:bg-inbees-yellow hover:text-inbees-black transition-all duration-300">
                Daftar Sekarang
            </a>
        </div>
    </div>
</section>

<!-- PREMIUM CTA SECTION -->
<section class="py-24 bg-gradient-to-br from-inbees-black via-gray-900 to-inbees-black relative overflow-hidden">
    <!-- Animated Background -->
    <div class="absolute inset-0">
        <div class="absolute top-0 left-1/4 w-96 h-96 bg-gradient-to-br from-inbees-yellow/20 to-inbees-orange/20 rounded-full blur-3xl animate-pulse"></div>
        <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-gradient-to-tl from-rose-500/20 to-pink-500/20 rounded-full blur-3xl animate-pulse" style="animation-delay: 1s;"></div>
    </div>
    <div class="absolute inset-0 hexagon-pattern opacity-10"></div>
    
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10" data-aos="zoom-in">
        <!-- Icon -->
        <div class="w-20 h-20 mx-auto mb-8 bg-gradient-to-br from-inbees-yellow via-inbees-orange to-rose-500 rounded-3xl flex items-center justify-center shadow-2xl">
            <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
            </svg>
        </div>
        
        <!-- Heading -->
        <h2 class="font-retro text-4xl md:text-6xl lg:text-7xl bg-gradient-to-r from-white via-gray-200 to-white bg-clip-text text-transparent mb-6">
            Ready to Start Your Journey?
        </h2>
        
        <!-- Subheading -->
        <p class="font-modern text-xl md:text-2xl text-gray-300 mb-12 max-w-3xl mx-auto leading-relaxed">
            Join INBEES and transform your innovative ideas into successful businesses. Let's create infinite synergies together.
        </p>
        
        <!-- CTA Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('events.index') }}" class="group relative px-10 py-5 bg-gradient-to-r from-inbees-yellow via-amber-400 to-inbees-orange rounded-2xl font-bold text-xl text-inbees-black overflow-hidden shadow-2xl hover:shadow-inbees-yellow/50 transition-all duration-300">
                <span class="relative z-10 flex items-center justify-center gap-2">
                    Get Started Today
                    <svg class="w-6 h-6 group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </span>
                <div class="absolute inset-0 bg-gradient-to-r from-rose-500 to-pink-500 transform scale-x-0 group-hover:scale-x-100 transition-transform origin-left duration-300"></div>
            </a>
            
            <a href="{{ route('tenants.index') }}" class="group px-10 py-5 bg-white/10 backdrop-blur-sm border-2 border-white/30 rounded-2xl font-bold text-xl text-white hover:bg-white/20 hover:border-white/50 transition-all duration-300 shadow-xl flex items-center justify-center gap-2">
                Learn More
                <svg class="w-6 h-6 group-hover:translate-x-2 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
/* Custom Animations */
@keyframes float {
    0%, 100% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(5deg); }
}

@keyframes scroll {
    0% { transform: translateY(0); }
    30% { transform: translateY(10px); }
}

@keyframes gradient {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

@keyframes gradient-x {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}

.animate-float { animation: float 6s ease-in-out infinite; }
.animate-scroll { animation: scroll 1.5s ease-in-out infinite; }
.animate-gradient { background-size: 200% 200%; animation: gradient 8s ease infinite; }
.animate-gradient-slow { background-size: 200% 200%; animation: gradient 15s ease infinite; }
.animate-gradient-x { background-size: 200% auto; animation: gradient-x 3s linear infinite; }

/* Hexagon Shape */
.hexagon { clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%); }

/* Hexagon Pattern Background */
.hexagon-pattern {
    background-image: 
        repeating-linear-gradient(90deg, transparent, transparent 50px, rgba(255,255,255,.03) 50px, rgba(255,255,255,.03) 51px),
        repeating-linear-gradient(0deg, transparent, transparent 50px, rgba(255,255,255,.03) 50px, rgba(255,255,255,.03) 51px);
}

/* Text Shadow Effects */
.text-shadow { text-shadow: 0 0 40px rgba(251, 191, 36, 0.5), 0 0 80px rgba(251, 191, 36, 0.3); }
.text-retro-shadow { text-shadow: 4px 4px 0px rgba(251, 191, 36, 0.5); }

/* Custom Scrollbar */
::-webkit-scrollbar { width: 10px; }
::-webkit-scrollbar-track { background: #000; }
::-webkit-scrollbar-thumb {
    background: linear-gradient(to bottom, #FBB040, #F7931E);
    border-radius: 5px;
}
::-webkit-scrollbar-thumb:hover { background: linear-gradient(to bottom, #F7931E, #FBB040); }
</style>
@endpush

@push('scripts')
<script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
<script defer src="https://unpkg.com/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

<script>
// Navbar Scroll Effect
window.addEventListener('scroll', function() {
    const navbar = document.getElementById('navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('shadow-2xl');
        navbar.classList.remove('shadow-xl');
    } else {
        navbar.classList.add('shadow-xl');
        navbar.classList.remove('shadow-2xl');
    }
});

// Mobile Menu Toggle
const mobileMenuBtn = document.getElementById('mobile-menu-btn');
const mobileMenu = document.getElementById('mobile-menu');

if (mobileMenuBtn) {
    mobileMenuBtn.addEventListener('click', function() {
        mobileMenu.classList.toggle('hidden');
    });
}

document.addEventListener('DOMContentLoaded', function() {
    // --- Logika Counter Animation ---
    const counters = document.querySelectorAll('[data-counter]');
    
    const animateCounter = (counter) => {
        const target = parseInt(counter.getAttribute('data-counter'));
        const duration = 2000;
        const increment = target / (duration / 16);
        let current = 0;
        
        const updateCounter = () => {
            current += increment;
            if (current < target) {
                counter.textContent = Math.floor(current);
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target;
            }
        };
        updateCounter();
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    });
    
    counters.forEach(counter => observer.observe(counter));

    // --- Logika Countdown Event ---
    @if(isset($nextEvent))
    const targetDate = new Date("{{ $nextEvent->start_date->format('Y-m-d H:i:s') }}").getTime();

    const countdown = setInterval(function() {
        const now = new Date().getTime();
        const distance = targetDate - now;

        if (distance < 0) {
            clearInterval(countdown);
            return; // Elemen akan tetap 00 sesuai inisialisasi HTML
        }

        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);

        // Update elemen secara aman (cek jika ID ada)
        const dEl = document.getElementById("days");
        const hEl = document.getElementById("hours");
        const mEl = document.getElementById("minutes");
        const sEl = document.getElementById("seconds");

        if(dEl) dEl.innerText = days.toString().padStart(2, '0');
        if(hEl) hEl.innerText = hours.toString().padStart(2, '0');
        if(mEl) mEl.innerText = minutes.toString().padStart(2, '0');
        if(sEl) sEl.innerText = seconds.toString().padStart(2, '0');
    }, 1000);
    @endif
});

// Smooth Scroll for Nav Links
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
            if (mobileMenu) mobileMenu.classList.add('hidden');
        }
    });
});
</script>
@endpush
