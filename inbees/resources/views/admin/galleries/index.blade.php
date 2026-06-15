@extends('layouts.admin')

@section('page-title', 'Gallery Management')

@section('content')

<!-- Header -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Gallery</h2>
        <p class="text-gray-600 mt-1">Manage event photos and documentation</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('admin.gallery-categories.index') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-3 rounded-lg font-bold transition-all duration-300">
            Manage Categories
        </a>
        <a href="{{ route('admin.galleries.create') }}" class="bg-inbees-orange hover:bg-inbees-yellow text-white px-6 py-3 rounded-lg font-bold transition-all duration-300 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Add Photo
        </a>
    </div>
</div>

<!-- Gallery Grid -->
<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
    @forelse($galleries as $gallery)
    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-shadow duration-300">
        <!-- Image -->
        <div class="relative h-48">
            @if($gallery->image)
            <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-full object-cover">
            @else
            <div class="w-full h-full bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center">
                <svg class="w-16 h-16 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                </svg>
            </div>
            @endif
            
            <!-- Badges -->
            <div class="absolute top-3 left-3">
                <span class="px-3 py-1 rounded-full text-xs font-bold text-white" style="background-color: {{ $gallery->category->color }}">
                    {{ $gallery->category->name }}
                </span>
            </div>
            
            @if($gallery->is_featured)
            <div class="absolute top-3 right-3">
                <span class="px-3 py-1 bg-yellow-400 text-yellow-900 rounded-full text-xs font-bold">
                    ⭐ Featured
                </span>
            </div>
            @endif
        </div>
        
        <!-- Content -->
        <div class="p-4">
            <h3 class="font-bold text-lg text-gray-800 mb-2 line-clamp-2">{{ $gallery->title }}</h3>
            
            <div class="space-y-1 text-sm text-gray-600 mb-4">
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-inbees-orange" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                    </svg>
                    <span>{{ $gallery->year }}</span>
                </div>
                @if($gallery->event_date)
                <div class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-inbees-orange" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                    </svg>
                    <span>{{ $gallery->event_date->format('M d, Y') }}</span>
                </div>
                @endif
            </div>
            
            <!-- Actions -->
            <div class="flex gap-2">
                <a href="{{ route('admin.galleries.edit', $gallery) }}" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white text-center py-2 rounded-lg transition-colors duration-200 text-sm font-semibold">
                    Edit
                </a>
                <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" onsubmit="return confirm('Delete this photo?')" class="flex-1">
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
            <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
        </svg>
        <h3 class="text-xl font-bold text-gray-400 mb-2">No Photos Found</h3>
        <p class="text-gray-500 mb-6">Add your first photo to get started</p>
        <a href="{{ route('admin.galleries.create') }}" class="inline-block bg-inbees-orange hover:bg-inbees-yellow text-white px-6 py-3 rounded-lg font-bold transition-all duration-300">
            Add Photo
        </a>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($galleries->hasPages())
<div class="mt-6">
    {{ $galleries->links() }}
</div>
@endif

@endsection