@extends('layouts.app')

@section('title', $event->title . ' - INBEES')

@section('content')

<!-- Event Header -->
<section class="relative pt-32 pb-12 bg-gradient-to-br from-inbees-orange to-inbees-yellow">
    <div class="absolute inset-0 hexagon-pattern opacity-20"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl">
            <div class="mb-6" data-aos="fade-right">
                <a href="{{ route('events.index') }}" class="inline-flex items-center text-white hover:text-inbees-black transition-colors duration-300">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Back to Events
                </a>
            </div>
            
            <h1 class="font-retro text-4xl md:text-6xl text-white mb-4 text-shadow" data-aos="fade-right" data-aos-delay="100">
                {{ $event->title }}
            </h1>
            
            <div class="flex flex-wrap gap-3" data-aos="fade-right" data-aos-delay="200">
                @if($event->is_registration_open)
                <span class="bg-green-500 text-white px-4 py-2 rounded-full text-sm font-bold">
                    ✓ Registration Open
                </span>
                @else
                <span class="bg-red-500 text-white px-4 py-2 rounded-full text-sm font-bold">
                    ✗ Registration Closed
                </span>
                @endif
                
                @if($event->isFull())
                <span class="bg-red-600 text-white px-4 py-2 rounded-full text-sm font-bold">
                    Event Full
                </span>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Event Details -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-12">
            
            <!-- Main Content -->
            <div class="lg:col-span-2">
                <!-- Event Image -->
                @if($event->thumbnail)
                <div class="mb-8 rounded-xl overflow-hidden shadow-lg" data-aos="fade-up">
                    <img src="{{ asset('storage/' . $event->thumbnail) }}" alt="{{ $event->title }}" class="w-full h-96 object-cover">
                </div>
                @endif
                
                <!-- Description -->
                <div class="prose prose-lg max-w-none mb-8" data-aos="fade-up" data-aos-delay="100">
                    <h2 class="font-bold text-3xl text-inbees-black mb-4">About This Event</h2>
                    <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $event->description }}</p>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="lg:col-span-1">
                <div class="sticky top-24">
                    
                    <!-- Event Info Card -->
                    <div class="card mb-6" data-aos="fade-left">
                        <div class="p-6">
                            <h3 class="font-bold text-2xl text-inbees-black mb-6">Event Details</h3>
                            
                            <div class="space-y-4">
                                <!-- Date -->
                                <div class="flex items-start">
                                    <svg class="w-6 h-6 text-inbees-orange mr-3 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                                    </svg>
                                    <div>
                                        <div class="font-semibold text-gray-700">Date & Time</div>
                                        <div class="text-gray-600">{{ $event->start_date->format('l, F d, Y') }}</div>
                                        <div class="text-sm text-gray-500">{{ $event->start_date->format('H:i') }} - {{ $event->end_date->format('H:i') }} WIB</div>
                                    </div>
                                </div>
                                
                                <!-- Location -->
                                <div class="flex items-start">
                                    <svg class="w-6 h-6 text-inbees-orange mr-3 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                    </svg>
                                    <div>
                                        <div class="font-semibold text-gray-700">Location</div>
                                        <div class="text-gray-600">{{ $event->location }}</div>
                                    </div>
                                </div>
                                
                                <!-- Capacity -->
                                @if($event->max_participants)
                                <div class="flex items-start">
                                    <svg class="w-6 h-6 text-inbees-orange mr-3 flex-shrink-0 mt-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                                    </svg>
                                    <div>
                                        <div class="font-semibold text-gray-700">Capacity</div>
                                        <div class="text-gray-600">
                                            @if($event->isFull())
                                            <span class="text-red-500 font-bold">Event Full</span>
                                            @else
                                            <span class="text-green-600 font-bold">{{ $event->availableSlots() }} slots remaining</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Registration Form Card -->
                    @if($event->is_registration_open && !$event->isFull())
                    <div class="card" data-aos="fade-left" data-aos-delay="100">
                        <div class="p-6">
                            <h3 class="font-bold text-2xl text-inbees-black mb-6">Register Now</h3>
                            
                            @if(session('success'))
                            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                                {{ session('success') }}
                            </div>
                            @endif
                            
                            @if(session('error'))
                            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                                {{ session('error') }}
                            </div>
                            @endif
                            
                            <form action="{{ route('events.register', $event->slug) }}" method="POST" class="space-y-4">
                                @csrf
                                
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name *</label>
                                    <input type="text" name="name" value="{{ old('name') }}" required 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent @error('name') @enderror">
                                    @error('name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email *</label>
                                    <input type="email" name="email" value="{{ old('email') }}" required 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent @error('email') @enderror">
                                    @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Phone Number *</label>
                                    <input type="tel" name="phone" value="{{ old('phone') }}" required 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent @error('phone') @enderror">
                                    @error('phone')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Institution/Organization *</label>
                                    <input type="text" name="institution" value="{{ old('institution') }}" required 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent @error('institution') @enderror">
                                    @error('institution')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                
                                <button type="submit" class="btn-primary w-full">
                                    Submit Registration
                                </button>
                            </form>
                        </div>
                    </div>
                    @else
                    <div class="card" data-aos="fade-left" data-aos-delay="100">
                        <div class="p-6 text-center">
                            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"></path>
                            </svg>
                            <h3 class="font-bold text-xl text-gray-700 mb-2">Registration Closed</h3>
                            <p class="text-gray-500">This event is no longer accepting registrations.</p>
                        </div>
                    </div>
                    @endif
                    
                </div>
            </div>
            
        </div>
    </div>
</section>

@endsection