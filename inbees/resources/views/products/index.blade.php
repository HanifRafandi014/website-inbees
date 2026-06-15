@extends('layouts.app')

@section('title', 'Products - INBEES')

@section('content')

<!-- Hero Section -->
<section class="relative min-h-[40vh] flex items-center justify-center bg-gradient-to-br from-inbees-yellow via-inbees-orange to-inbees-yellow pt-32 pb-20">
    <div class="absolute inset-0 hexagon-pattern opacity-20"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="font-retro text-4xl md:text-6xl text-white mb-6 text-shadow" data-aos="fade-down">
            Our Products
        </h1>
        <p class="text-xl text-white/90 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="200">
            Discover innovative products created by our talented tenants
        </p>
    </div>
</section>

<!-- Filter Section -->
<section class="py-8 bg-white border-b border-gray-200 sticky top-20 z-40 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-wrap gap-3">
            <!-- All Products -->
            <a href="{{ route('products.index') }}" 
               class="px-6 py-2 rounded-full font-semibold transition-all duration-300 {{ !request('category') ? 'bg-inbees-orange text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                All Products
            </a>
            
            <!-- Categories -->
            @foreach($categories as $cat)
            <a href="{{ route('products.index', ['category' => $cat]) }}" 
               class="px-6 py-2 rounded-full font-semibold transition-all duration-300 {{ request('category') == $cat ? 'bg-inbees-orange text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                {{ $cat }}
            </a>
            @endforeach
        </div>
    </div>
</section>

<!-- Products Grid -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if($products->count() > 0)
        
        <!-- Results Info -->
        <div class="mb-8" data-aos="fade-up">
            <p class="text-gray-600">
                Showing <span class="font-bold text-inbees-black">{{ $products->count() }}</span> 
                {{ request('category') ? 'products in ' . request('category') : 'products' }}
            </p>
        </div>
        
        <!-- Products Grid -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($products as $product)
            <div class="card group" data-aos="fade-up" data-aos-delay="{{ $loop->index * 50 }}">
                
                <!-- Product Image -->
                <div class="relative overflow-hidden h-64">
                    @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                    <div class="w-full h-full bg-gradient-to-br from-inbees-yellow to-inbees-orange flex items-center justify-center">
                        <svg class="w-24 h-24 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
                        </svg>
                    </div>
                    @endif
                    
                    <!-- Category Badge -->
                    @if($product->category)
                    <div class="absolute top-4 right-4 bg-inbees-yellow text-inbees-black px-3 py-1 rounded-full text-xs font-bold shadow-lg">
                        {{ $product->category }}
                    </div>
                    @endif
                </div>
                
                <!-- Product Info -->
                <div class="p-6">
                    <!-- Tenant Name -->
                    <div class="flex items-center gap-2 mb-3">
                        @if($product->tenant->logo)
                        <img src="{{ asset('storage/' . $product->tenant->logo) }}" alt="{{ $product->tenant->name }}" class="w-6 h-6 object-contain rounded">
                        @else
                        <div class="w-6 h-6 hexagon bg-gradient-to-br from-inbees-orange to-inbees-yellow flex items-center justify-center">
                            <span class="text-white text-xs font-bold">{{ substr($product->tenant->name, 0, 1) }}</span>
                        </div>
                        @endif
                        <a href="{{ route('tenants.show', $product->tenant->slug) }}" class="text-sm text-gray-500 hover:text-inbees-orange transition-colors duration-300">
                            {{ $product->tenant->name }}
                        </a>
                    </div>
                    
                    <!-- Product Name -->
                    <h3 class="font-bold text-lg text-inbees-black mb-2 group-hover:text-inbees-orange transition-colors duration-300 line-clamp-2 min-h-[56px]">
                        {{ $product->name }}
                    </h3>
                    
                    <!-- Description -->
                    <p class="text-gray-600 text-sm mb-4 line-clamp-3 min-h-[60px]">
                        {{ $product->description }}
                    </p>
                    
                    <!-- Price -->
                    @if($product->price)
                    <div class="text-2xl font-bold text-inbees-orange mb-4">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </div>
                    @endif
                    
                    <!-- Actions -->
                    <div class="flex gap-2">
                        @if($product->link)
                        <a href="{{ $product->link }}" target="_blank" class="flex-1 bg-inbees-orange hover:bg-inbees-yellow text-white hover:text-inbees-black px-4 py-2 rounded-lg font-bold text-center transition-all duration-300 text-sm">
                            View Product
                        </a>
                        @endif
                        
                        <a href="{{ route('tenants.show', $product->tenant->slug) }}" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-bold text-center transition-all duration-300 text-sm">
                            Visit Store
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="mt-12">
            {{ $products->links() }}
        </div>
        
        @else
        <!-- Empty State -->
        <div class="text-center py-20" data-aos="fade-up">
            <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
            </svg>
            <h3 class="font-bold text-2xl text-gray-400 mb-2">No Products Found</h3>
            <p class="text-gray-500 mb-6">
                @if(request('category'))
                No products available in this category yet.
                @else
                Check back soon for amazing products from our tenants!
                @endif
            </p>
            @if(request('category'))
            <a href="{{ route('products.index') }}" class="btn-primary inline-block">
                View All Products
            </a>
            @endif
        </div>
        @endif
        
    </div>
</section>

<!-- Featured Tenants CTA -->
<section class="py-20 bg-gradient-to-r from-inbees-black to-inbees-grey text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-aos="fade-up">
            <h2 class="font-retro text-3xl md:text-5xl mb-4">
                Interested in Selling?
            </h2>
            <p class="text-xl opacity-90">
                Join INBEES and showcase your products to a wider audience
            </p>
        </div>
        
        <div class="grid md:grid-cols-3 gap-8 max-w-4xl mx-auto">
            <div class="text-center" data-aos="fade-up" data-aos-delay="100">
                <div class="w-16 h-16 hexagon bg-inbees-yellow mx-auto mb-4 flex items-center justify-center">
                    <svg class="w-8 h-8 text-inbees-black" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3z"></path>
                    </svg>
                </div>
                <h3 class="font-bold text-xl mb-2">Mentorship</h3>
                <p class="text-sm opacity-80">Get guidance from industry experts</p>
            </div>
            
            <div class="text-center" data-aos="fade-up" data-aos-delay="200">
                <div class="w-16 h-16 hexagon bg-inbees-orange mx-auto mb-4 flex items-center justify-center">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z"></path>
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="font-bold text-xl mb-2">Funding Access</h3>
                <p class="text-sm opacity-80">Connect with potential investors</p>
            </div>
            
            <div class="text-center" data-aos="fade-up" data-aos-delay="300">
                <div class="w-16 h-16 hexagon bg-inbees-yellow mx-auto mb-4 flex items-center justify-center">
                    <svg class="w-8 h-8 text-inbees-black" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"></path>
                    </svg>
                </div>
                <h3 class="font-bold text-xl mb-2">Networking</h3>
                <p class="text-sm opacity-80">Join a thriving community</p>
            </div>
        </div>
        
        <div class="text-center mt-12" data-aos="fade-up" data-aos-delay="400">
            <a href="mailto:info@inbees.id" class="bg-inbees-yellow text-inbees-black px-8 py-4 rounded-lg font-bold text-lg hover:bg-white transition-all duration-300 inline-block shadow-xl">
                Apply to Join INBEES
            </a>
        </div>
    </div>
</section>

@endsection