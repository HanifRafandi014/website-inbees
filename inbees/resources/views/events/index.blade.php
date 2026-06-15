@extends('layouts.app')

@section('title', 'Events - INBEES')

@section('content')

<!-- Hero Section -->
<section class="relative min-h-[40vh] flex items-center justify-center bg-gradient-to-r from-inbees-orange to-inbees-yellow pt-32 pb-20">
    <div class="absolute inset-0 hexagon-pattern opacity-20"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="font-retro text-4xl md:text-6xl text-white mb-6 text-shadow" data-aos="fade-down">
            Our Events
        </h1>
        <p class="text-xl text-white/90 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="200">
            Join our workshops, seminars, and networking events to grow your business
        </p>
    </div>
</section>

<!-- Events Grid -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if($events->count() > 0)
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($events as $event)
            <div class="card group" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <!-- Event Thumbnail -->
                <div class="relative overflow-hidden h-56">
                    @if($event->thumbnail)
                    <img src="{{ asset('storage/' . $event->thumbnail) }}" alt="{{ $event->title }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                    <div class="w-full h-full bg-gradient-to-br from-inbees-orange to-inbees-yellow flex items-center justify-center">
                        <svg class="w-24 h-24 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    @endif
                    
                    <!-- Date Badge -->
                    <div class="absolute top-4 right-4 bg-white text-inbees-black px-4 py-2 rounded-lg shadow-lg text-center">
                        <div class="font-bold text-2xl">{{ $event->start_date->format('d') }}</div>
                        <div class="text-xs uppercase">{{ $event->start_date->format('M Y') }}</div>
                    </div>
                    
                    <!-- Status Badge -->
                    @if($event->is_registration_open)
                    <div class="absolute top-4 left-4 bg-green-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                        Open Registration
                    </div>
                    @else
                    <div class="absolute top-4 left-4 bg-red-500 text-white px-3 py-1 rounded-full text-xs font-bold">
                        Closed
                    </div>
                    @endif
                </div>
                
                <!-- Event Content -->
                <div class="p-6">
                    <h3 class="font-bold text-2xl text-inbees-black mb-3 group-hover:text-inbees-orange transition-colors duration-300">
                        {{ $event->title }}
                    </h3>
                    
                    <p class="text-gray-600 mb-4 line-clamp-3">
                        {{ $event->description }}
                    </p>
                    
                    <!-- Event Meta -->
                    <div class="space-y-2 mb-6">
                        <!-- Date & Time -->
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="w-5 h-5 mr-2 text-inbees-orange" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $event->start_date->format('l, M d, Y - H:i') }}
                        </div>
                        
                        <!-- Location -->
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="w-5 h-5 mr-2 text-inbees-orange" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $event->location }}
                        </div>
                        
                        <!-- Available Slots -->
                        @if($event->max_participants)
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="w-5 h-5 mr-2 text-inbees-orange" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                            </svg>
                            @if($event->isFull())
                            <span class="text-red-500 font-semibold">Event Full</span>
                            @else
                            <span>{{ $event->availableSlots() }} slots available</span>
                            @endif
                        </div>
                        @endif
                    </div>
                    
                    <!-- Action Button -->
                    <a href="{{ route('events.show', $event->slug) }}" class="btn-primary w-full text-center block">
                        View Details & Register
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="mt-12">
            {{ $events->links() }}
        </div>
        
        @else
        <!-- Empty State -->
        <div class="text-center py-20" data-aos="fade-up">
            <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
            </svg>
            <h3 class="font-bold text-2xl text-gray-400 mb-2">No Events Available</h3>
            <p class="text-gray-500">Check back soon for upcoming events!</p>
        </div>
        @endif
        
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-inbees-black to-inbees-grey text-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="zoom-in">
        <h2 class="font-retro text-3xl md:text-5xl mb-6">
            Want to Host an Event?
        </h2>
        <p class="text-xl mb-8 opacity-90">
            Partner with INBEES to organize workshops, seminars, and networking events
        </p>
        <a href="mailto:info@inbees.id" class="bg-inbees-yellow text-inbees-black px-8 py-4 rounded-lg font-bold text-lg hover:bg-white transition-all duration-300 inline-block">
            Contact Us
        </a>
    </div>
</section>

@endsection