@extends('layouts.app')

@section('title', $tenant->name . ' - INBEES')

@section('content')

<!-- Tenant Header -->
<section class="relative pt-32 pb-16 bg-gradient-to-br from-inbees-orange via-inbees-yellow to-inbees-orange">
    <div class="absolute inset-0 hexagon-pattern opacity-20"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6" data-aos="fade-right">
            <a href="{{ route('tenants.index') }}" class="inline-flex items-center text-white hover:text-inbees-black transition-colors duration-300">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Back to Tenants
            </a>
        </div>
        
        <div class="flex flex-col md:flex-row items-start md:items-center gap-6">
            <!-- Logo -->
            <div data-aos="fade-right" data-aos-delay="100">
                @if($tenant->logo)
                <img src="{{ asset('storage/' . $tenant->logo) }}" alt="{{ $tenant->name }}" class="w-32 h-32 object-contain bg-white rounded-2xl p-4 shadow-2xl">
                @else
                <div class="w-32 h-32 hexagon bg-white flex items-center justify-center shadow-2xl">
                    <span class="text-inbees-orange font-bold text-5xl">{{ substr($tenant->name, 0, 1) }}</span>
                </div>
                @endif
            </div>
            
            <!-- Info -->
            <div class="flex-1" data-aos="fade-left" data-aos-delay="200">
                <div class="flex flex-wrap gap-2 mb-4">
                    @if($tenant->status == 'active')
                    <span class="bg-green-500 text-white px-4 py-2 rounded-full text-sm font-bold">✓ Active</span>
                    @elseif($tenant->status == 'graduated')
                    <span class="bg-blue-500 text-white px-4 py-2 rounded-full text-sm font-bold">🎓 Graduated</span>
                    @endif
                    
                    @if($tenant->is_featured)
                    <span class="bg-white text-inbees-orange px-4 py-2 rounded-full text-sm font-bold">⭐ Featured</span>
                    @endif
                    
                    @if($tenant->joined_year)
                    <span class="bg-white/20 text-white px-4 py-2 rounded-full text-sm font-bold">Since {{ $tenant->joined_year }}</span>
                    @endif
                </div>
                
                <h1 class="font-retro text-4xl md:text-6xl text-white mb-4 text-shadow">
                    {{ $tenant->name }}
                </h1>
                
                @if($tenant->founder_name)
                <p class="text-xl text-white/90 mb-4">
                    Founded by <span class="font-bold">{{ $tenant->founder_name }}</span>
                </p>
                @endif
                
                <!-- Social Links -->
                @if($tenant->website || $tenant->instagram || $tenant->email || $tenant->phone)
                <div class="flex flex-wrap gap-3">
                    @if($tenant->website)
                    <a href="{{ $tenant->website }}" target="_blank" class="bg-white/20 hover:bg-white text-white hover:text-inbees-orange px-4 py-2 rounded-lg transition-all duration-300 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4.083 9h1.946c.089-1.546.383-2.97.837-4.118A6.004 6.004 0 004.083 9zM10 2a8 8 0 100 16 8 8 0 000-16zm0 2c-.076 0-.232.032-.465.262-.238.234-.497.623-.737 1.182-.389.907-.673 2.142-.766 3.556h3.936c-.093-1.414-.377-2.649-.766-3.556-.24-.56-.5-.948-.737-1.182C10.232 4.032 10.076 4 10 4zm3.971 5c-.089-1.546-.383-2.97-.837-4.118A6.004 6.004 0 0115.917 9h-1.946zm-2.003 2H8.032c.093 1.414.377 2.649.766 3.556.24.56.5.948.737 1.182.233.23.389.262.465.262.076 0 .232-.032.465-.262.238-.234.498-.623.737-1.182.389-.907.673-2.142.766-3.556zm1.166 4.118c.454-1.147.748-2.572.837-4.118h1.946a6.004 6.004 0 01-2.783 4.118zm-6.268 0C6.412 13.97 6.118 12.546 6.03 11H4.083a6.004 6.004 0 002.783 4.118z" clip-rule="evenodd"></path>
                        </svg>
                        Website
                    </a>
                    @endif
                    
                    @if($tenant->instagram)
                    <a href="https://instagram.com/{{ $tenant->instagram }}" target="_blank" class="bg-white/20 hover:bg-white text-white hover:text-inbees-orange px-4 py-2 rounded-lg transition-all duration-300 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"></path>
                        </svg>
                        Instagram
                    </a>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Tenant Info & Products -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- About Section -->
        <div class="mb-16" data-aos="fade-up">
            <h2 class="font-bold text-3xl text-inbees-black mb-6">About {{ $tenant->name }}</h2>
            <p class="text-lg text-gray-700 leading-relaxed whitespace-pre-line">{{ $tenant->description }}</p>
            
            @if($tenant->email || $tenant->phone)
            <div class="mt-6 flex flex-wrap gap-6">
                @if($tenant->email)
                <div class="flex items-center text-gray-600">
                    <svg class="w-5 h-5 mr-2 text-inbees-orange" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                    </svg>
                    <a href="mailto:{{ $tenant->email }}" class="hover:text-inbees-orange transition-colors duration-300">
                        {{ $tenant->email }}
                    </a>
                </div>
                @endif
                
                @if($tenant->phone)
                <div class="flex items-center text-gray-600">
                    <svg class="w-5 h-5 mr-2 text-inbees-orange" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                    </svg>
                    <a href="tel:{{ $tenant->phone }}" class="hover:text-inbees-orange transition-colors duration-300">
                        {{ $tenant->phone }}
                    </a>
                </div>
                @endif
            </div>
            @endif
        </div>
        
        <!-- Products Section -->
        @if($tenant->products->count() > 0)
        <div data-aos="fade-up" data-aos-delay="200">
            <h2 class="font-bold text-3xl text-inbees-black mb-8">Our Products ({{ $tenant->products->count() }})</h2>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($tenant->products as $product)
                <div class="card group">
                    <!-- Product Image -->
                    <div class="relative overflow-hidden h-56">
                        @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                        @else
                        <div class="w-full h-full bg-gradient-to-br from-inbees-yellow to-inbees-orange flex items-center justify-center">
                            <svg class="w-20 h-20 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
                            </svg>
                        </div>
                        @endif
                        
                        @if($product->category)
                        <div class="absolute top-4 right-4 bg-inbees-yellow text-inbees-black px-3 py-1 rounded-full text-xs font-bold">
                            {{ $product->category }}
                        </div>
                        @endif
                    </div>
                    
                    <!-- Product Info -->
                    <div class="p-6">
                        <h3 class="font-bold text-xl text-inbees-black mb-2 group-hover:text-inbees-orange transition-colors duration-300">
                            {{ $product->name }}
                        </h3>
                        
                        <p class="text-gray-600 mb-4 line-clamp-2">
                            {{ $product->description }}
                        </p>
                        
                        @if($product->price)
                        <div class="text-2xl font-bold text-inbees-orange mb-4">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>
                        @endif
                        
                        @if($product->link)
                        <a href="{{ $product->link }}" target="_blank" class="btn-primary w-full text-center block">
                            View Product
                        </a>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @else
        <div class="text-center py-12 bg-gray-50 rounded-xl" data-aos="fade-up" data-aos-delay="200">
            <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
            </svg>
            <h3 class="font-bold text-xl text-gray-400 mb-2">No Products Yet</h3>
            <p class="text-gray-500">Stay tuned for upcoming products from {{ $tenant->name }}!</p>
        </div>
        @endif
        
    </div>
</section>

@endsection