@extends('layouts.admin')

@section('page-title', 'Event Management')

@section('content')

<!-- Header -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Events</h2>
        <p class="text-gray-600 mt-1">Manage your events and workshops</p>
    </div>
    <a href="{{ route('admin.events.create') }}" class="bg-inbees-orange hover:bg-inbees-yellow text-white px-6 py-3 rounded-lg font-bold transition-all duration-300 flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Add New Event
    </a>
</div>

<!-- Events Grid -->
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($events as $event)
    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-shadow duration-300">
        <!-- Thumbnail -->
        <div class="relative h-48">
            @if($event->thumbnail)
            <img src="{{ asset('storage/' . $event->thumbnail) }}" alt="{{ $event->title }}" class="w-full h-full object-cover">
            @else
            <div class="w-full h-full bg-gradient-to-br from-inbees-orange to-inbees-yellow flex items-center justify-center">
                <svg class="w-20 h-20 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                </svg>
            </div>
            @endif
            
            <!-- Status Badges -->
            <div class="absolute top-3 left-3 flex flex-wrap gap-2">
                @if($event->is_published)
                <span class="px-3 py-1 bg-green-500 text-white rounded-full text-xs font-bold">Published</span>
                @else
                <span class="px-3 py-1 bg-gray-500 text-white rounded-full text-xs font-bold">Draft</span>
                @endif
                
                @if($event->is_registration_open)
                <span class="px-3 py-1 bg-blue-500 text-white rounded-full text-xs font-bold">Open</span>
                @else
                <span class="px-3 py-1 bg-red-500 text-white rounded-full text-xs font-bold">Closed</span>
                @endif
            </div>
            
            <!-- Date Badge -->
            <div class="absolute top-3 right-3 bg-white rounded-lg shadow-lg text-center p-2">
                <div class="font-bold text-xl text-inbees-orange">{{ $event->start_date->format('d') }}</div>
                <div class="text-xs text-gray-600">{{ $event->start_date->format('M') }}</div>
            </div>
        </div>
        
        <!-- Content -->
        <div class="p-5">
            <h3 class="font-bold text-lg text-gray-800 mb-2 line-clamp-2">{{ $event->title }}</h3>
            
            <div class="space-y-2 mb-4 text-sm text-gray-600">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-inbees-orange flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                    </svg>
                    <span>{{ $event->start_date->format('M d, Y - H:i') }}</span>
                </div>
                
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-inbees-orange flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                    </svg>
                    <span class="line-clamp-1">{{ $event->location }}</span>
                </div>
                
                @if($event->max_participants)
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-inbees-orange flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                    </svg>
                    <span>{{ $event->registrations->count() }}/{{ $event->max_participants }} registered</span>
                </div>
                @else
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-inbees-orange flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path>
                    </svg>
                    <span>{{ $event->registrations->count() }} registered</span>
                </div>
                @endif
            </div>
            
            <!-- Actions -->
            <div class="flex gap-2">
                <a href="{{ route('admin.events.edit', $event) }}" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white text-center py-2 rounded-lg transition-colors duration-200 text-sm font-semibold">
                    Edit
                </a>
                <form action="{{ route('admin.events.destroy', $event) }}" method="POST" onsubmit="return confirm('Delete this event and all registrations?')" class="flex-1">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded-lg transition-colors duration-200 text-sm font-semibold">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-span-full text-center py-20 bg-white rounded-xl">
        <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
        </svg>
        <h3 class="text-xl font-bold text-gray-400 mb-2">No Events Found</h3>
        <p class="text-gray-500 mb-6">Create your first event to get started</p>
        <a href="{{ route('admin.events.create') }}" class="inline-block bg-inbees-orange hover:bg-inbees-yellow text-white px-6 py-3 rounded-lg font-bold transition-all duration-300">
            Add New Event
        </a>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($events->hasPages())
<div class="mt-6">
    {{ $events->links() }}
</div>
@endif

@endsection