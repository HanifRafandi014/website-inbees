@extends('layouts.app')

@section('title', 'Gallery - INBEES')

@section('content')

<!-- Hero Section -->
<section class="relative min-h-[40vh] flex items-center justify-center bg-gradient-to-br from-inbees-orange via-inbees-yellow to-inbees-orange pt-32 pb-20">
    <div class="absolute inset-0 hexagon-pattern opacity-20"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="font-retro text-4xl md:text-6xl text-white mb-6 text-shadow" data-aos="fade-down">
            Gallery
        </h1>
        <p class="text-xl text-white/90 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="200">
            Capturing moments of innovation, collaboration, and growth
        </p>
    </div>
</section>

<!-- Filter Section -->
<section class="py-8 bg-white border-b border-gray-200 sticky top-20 z-40 shadow-sm" x-data="{ 
    showYearFilter: false, 
    showCategoryFilter: false 
}">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row gap-4 items-start md:items-center justify-between">
            
            <!-- Left: Filter Buttons -->
            <div class="flex flex-wrap gap-3">
                <!-- Year Filter Dropdown -->
                <div class="relative">
                    <button @click="showYearFilter = !showYearFilter" 
                            class="px-6 py-2 rounded-full font-semibold transition-all duration-300 flex items-center gap-2 {{ request('year') ? 'bg-inbees-orange text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"></path>
                        </svg>
                        {{ request('year') ? request('year') : 'All Years' }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    
                    <!-- Year Dropdown -->
                    <div x-show="showYearFilter" 
                         @click.away="showYearFilter = false"
                         x-transition
                         class="absolute top-full mt-2 bg-white rounded-lg shadow-xl border border-gray-200 py-2 min-w-[150px] z-50">
                        <a href="{{ route('gallery.index', array_merge(request()->except('year'), request()->only('category'))) }}" 
                           class="block px-4 py-2 hover:bg-gray-50 transition-colors duration-200 {{ !request('year') ? 'text-inbees-orange font-bold' : 'text-gray-700' }}">
                            All Years
                        </a>
                        @foreach($years as $year)
                        <a href="{{ route('gallery.index', array_merge(request()->except('year'), ['year' => $year], request()->only('category'))) }}" 
                           class="block px-4 py-2 hover:bg-gray-50 transition-colors duration-200 {{ request('year') == $year ? 'text-inbees-orange font-bold' : 'text-gray-700' }}">
                            {{ $year }}
                        </a>
                        @endforeach
                    </div>
                </div>
                
                <!-- Category Filter Dropdown -->
                <div class="relative">
                    <button @click="showCategoryFilter = !showCategoryFilter" 
                            class="px-6 py-2 rounded-full font-semibold transition-all duration-300 flex items-center gap-2 {{ request('category') ? 'bg-inbees-orange text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z"></path>
                        </svg>
                        {{ request('category') ? $categories->firstWhere('id', request('category'))->name ?? 'Category' : 'All Categories' }}
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    
                    <!-- Category Dropdown -->
                    <div x-show="showCategoryFilter" 
                         @click.away="showCategoryFilter = false"
                         x-transition
                         class="absolute top-full mt-2 bg-white rounded-lg shadow-xl border border-gray-200 py-2 min-w-[200px] z-50">
                        <a href="{{ route('gallery.index', array_merge(request()->except('category'), request()->only('year'))) }}" 
                           class="block px-4 py-2 hover:bg-gray-50 transition-colors duration-200 {{ !request('category') ? 'text-inbees-orange font-bold' : 'text-gray-700' }}">
                            All Categories
                        </a>
                        @foreach($categories as $category)
                        <a href="{{ route('gallery.index', array_merge(request()->except('category'), ['category' => $category->id], request()->only('year'))) }}" 
                           class=" px-4 py-2 hover:bg-gray-50 transition-colors duration-200 flex items-center gap-2 {{ request('category') == $category->id ? 'text-inbees-orange font-bold' : 'text-gray-700' }}">
                            <span class="w-3 h-3 rounded-full" style="background-color: {{ $category->color }}"></span>
                            {{ $category->name }}
                            <span class="text-xs text-gray-400">({{ $category->galleries_count }})</span>
                        </a>
                        @endforeach
                    </div>
                </div>
                
                <!-- Clear Filters (if any active) -->
                @if(request('year') || request('category'))
                <a href="{{ route('gallery.index') }}" 
                   class="px-6 py-2 rounded-full font-semibold bg-red-100 text-red-700 hover:bg-red-200 transition-all duration-300 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    Clear Filters
                </a>
                @endif
            </div>
            
            <!-- Right: Results Count -->
            <div class="text-gray-600">
                <span class="font-bold text-inbees-black">{{ $galleries->total() }}</span> photos found
            </div>
        </div>
    </div>
</section>

<!-- Gallery Grid -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if($galleries->count() > 0)
        
        <!-- Masonry Grid -->
        <div class="columns-1 sm:columns-2 lg:columns-3 xl:columns-4 gap-6 space-y-6">
            @foreach($galleries as $gallery)
            <div class="break-inside-avoid" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                <div class="card group cursor-pointer hover:shadow-2xl transition-shadow duration-300" 
                     onclick="openLightbox('{{ asset('storage/' . $gallery->image) }}', '{{ $gallery->title }}', '{{ $gallery->category->name }}', '{{ $gallery->event_date ? $gallery->event_date->format('M d, Y') : '' }}')">
                    
                    <!-- Image -->
                    <div class="relative overflow-hidden">
                        @if($gallery->image)
                        <img src="{{ asset('storage/' . $gallery->image) }}" alt="{{ $gallery->title }}" class="w-full h-auto object-cover group-hover:scale-105 transition-transform duration-500">
                        @else
                        <div class="w-full aspect-video bg-gradient-to-br from-inbees-yellow to-inbees-orange flex items-center justify-center">
                            <svg class="w-16 h-16 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        @endif
                        
                        <!-- Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <div class="text-white">
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold mb-2" style="background-color: {{ $gallery->category->color }}">
                                    {{ $gallery->category->name }}
                                </span>
                                <h3 class="font-bold text-lg">{{ $gallery->title }}</h3>
                                @if($gallery->event_date)
                                <p class="text-sm opacity-90">{{ $gallery->event_date->format('M d, Y') }}</p>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Zoom Icon -->
                        <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-sm p-2 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <svg class="w-5 h-5 text-inbees-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0zM10 7v3m0 0v3m0-3h3m-3 0H7"></path>
                            </svg>
                        </div>
                    </div>
                    
                    <!-- Info (Mobile) -->
                    <div class="p-4 md:hidden">
                        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold mb-2" style="background-color: {{ $gallery->category->color }}; color: white;">
                            {{ $gallery->category->name }}
                        </span>
                        <h3 class="font-bold text-lg text-inbees-black">{{ $gallery->title }}</h3>
                        @if($gallery->description)
                        <p class="text-sm text-gray-600 mt-1">{{ Str::limit($gallery->description, 100) }}</p>
                        @endif
                        @if($gallery->event_date)
                        <p class="text-sm text-gray-500 mt-2">{{ $gallery->event_date->format('M d, Y') }}</p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="mt-12">
            {{ $galleries->links() }}
        </div>
        
        @else
        <!-- Empty State -->
        <div class="text-center py-20" data-aos="fade-up">
            <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
            </svg>
            <h3 class="font-bold text-2xl text-gray-400 mb-2">No Photos Found</h3>
            <p class="text-gray-500 mb-6">
                @if(request('year') || request('category'))
                Try adjusting your filters to see more photos
                @else
                Check back soon for event photos and documentation!
                @endif
            </p>
            @if(request('year') || request('category'))
            <a href="{{ route('gallery.index') }}" class="btn-primary inline-block">
                View All Photos
            </a>
            @endif
        </div>
        @endif
        
    </div>
</section>

<!-- Lightbox Modal -->
<div id="lightbox" class="fixed inset-0 bg-black/95 z-50 hidden items-center justify-center p-4" onclick="closeLightbox()">
    <button onclick="closeLightbox()" class="absolute top-4 right-4 text-white hover:text-inbees-yellow transition-colors duration-300">
        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
        </svg>
    </button>
    
    <div class="max-w-6xl w-full" onclick="event.stopPropagation()">
        <img id="lightbox-image" src="" alt="" class="w-full h-auto max-h-[80vh] object-contain mx-auto rounded-lg shadow-2xl">
        <div class="mt-6 text-center">
            <h3 id="lightbox-title" class="text-2xl font-bold text-white mb-2"></h3>
            <div class="flex items-center justify-center gap-4">
                <span id="lightbox-category" class="px-4 py-2 rounded-full text-sm font-bold"></span>
                <span id="lightbox-date" class="text-white/80"></span>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function openLightbox(image, title, category, date) {
    const lightbox = document.getElementById('lightbox');
    const lightboxImage = document.getElementById('lightbox-image');
    const lightboxTitle = document.getElementById('lightbox-title');
    const lightboxCategory = document.getElementById('lightbox-category');
    const lightboxDate = document.getElementById('lightbox-date');
    
    lightboxImage.src = image;
    lightboxTitle.textContent = title;
    lightboxCategory.textContent = category;
    lightboxDate.textContent = date;
    
    lightbox.classList.remove('hidden');
    lightbox.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

function closeLightbox() {
    const lightbox = document.getElementById('lightbox');
    lightbox.classList.add('hidden');
    lightbox.classList.remove('flex');
    document.body.style.overflow = 'auto';
}

// Close lightbox with ESC key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeLightbox();
    }
});
</script>
@endpush