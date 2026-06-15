@extends('layouts.app')

@section('title', 'Our Tenants - INBEES')

@section('content')

<!-- Hero Section -->
<section class="relative min-h-[40vh] flex items-center justify-center bg-gradient-to-br from-inbees-black via-inbees-grey to-inbees-black pt-32 pb-20">
    <div class="absolute inset-0 hexagon-pattern opacity-10"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="font-retro text-4xl md:text-6xl text-white mb-6 text-shadow" data-aos="fade-down">
            Our Tenants
        </h1>
        <p class="text-xl text-white/90 max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="200">
            Meet the innovative startups and entrepreneurs we're proud to support
        </p>
    </div>
</section>

<!-- Filter & Search -->
<section class="py-8 bg-white border-b border-gray-200 sticky top-20 z-40 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('tenants.index') }}" class="flex flex-col md:flex-row gap-4">
            
            <!-- Search -->
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search tenants..." 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent">
            </div>
            
            <!-- Status Filter -->
            <div>
                <select name="status" class="w-full md:w-48 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent">
                    <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="graduated" {{ request('status') == 'graduated' ? 'selected' : '' }}>Graduated</option>
                </select>
            </div>
            
            <!-- Submit Button -->
            <button type="submit" class="btn-primary px-8">
                <svg class="w-5 h-5 inline-block mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                Search
            </button>
        </form>
    </div>
</section>

<!-- Tenants Grid -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        @if($tenants->count() > 0)
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($tenants as $tenant)
            <div class="card group" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                
                <!-- Tenant Header -->
                <div class="p-6 bg-gradient-to-br from-inbees-yellow/10 to-inbees-orange/10 border-b border-gray-100">
                    <div class="flex items-start justify-between mb-4">
                        <!-- Logo -->
                        <div class="flex-shrink-0">
                            @if($tenant->logo)
                            <img src="{{ asset('storage/' . $tenant->logo) }}" alt="{{ $tenant->name }}" class="w-16 h-16 object-contain rounded-lg bg-white p-2 shadow-md">
                            @else
                            <div class="w-16 h-16 hexagon bg-gradient-to-br from-inbees-orange to-inbees-yellow flex items-center justify-center shadow-md">
                                <span class="text-white font-bold text-2xl">{{ substr($tenant->name, 0, 1) }}</span>
                            </div>
                            @endif
                        </div>
                        
                        <!-- Status Badge -->
                        <div>
                            @if($tenant->status == 'active')
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">Active</span>
                            @elseif($tenant->status == 'graduated')
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">Graduated</span>
                            @else
                            <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-xs font-bold">Inactive</span>
                            @endif
                            
                            @if($tenant->is_featured)
                            <span class="bg-inbees-yellow text-inbees-black px-3 py-1 rounded-full text-xs font-bold ml-1">
                                ⭐ Featured
                            </span>
                            @endif
                        </div>
                    </div>
                    
                    <h3 class="font-bold text-2xl text-inbees-black group-hover:text-inbees-orange transition-colors duration-300">
                        {{ $tenant->name }}
                    </h3>
                    
                    @if($tenant->joined_year)
                    <p class="text-sm text-gray-500 mt-1">Since {{ $tenant->joined_year }}</p>
                    @endif
                </div>
                
                <!-- Tenant Content -->
                <div class="p-6">
                    <p class="text-gray-600 mb-4 line-clamp-3 min-h-[72px]">
                        {{ $tenant->description }}
                    </p>
                    
                    <!-- Stats -->
                    <div class="flex items-center gap-4 mb-4 pb-4 border-b border-gray-100">
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="w-5 h-5 mr-1 text-inbees-orange" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
                            </svg>
                            <span class="font-semibold">{{ $tenant->products->count() }}</span> Products
                        </div>
                        
                        @if($tenant->founder_name)
                        <div class="flex items-center text-sm text-gray-500">
                            <svg class="w-5 h-5 mr-1 text-inbees-orange" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $tenant->founder_name }}
                        </div>
                        @endif
                    </div>
                    
                    <!-- Social Links -->
                    @if($tenant->website || $tenant->instagram || $tenant->email)
                    <div class="flex items-center gap-3 mb-4">
                        @if($tenant->website)
                        <a href="{{ $tenant->website }}" target="_blank" class="text-gray-400 hover:text-inbees-orange transition-colors duration-300">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M4.083 9h1.946c.089-1.546.383-2.97.837-4.118A6.004 6.004 0 004.083 9zM10 2a8 8 0 100 16 8 8 0 000-16zm0 2c-.076 0-.232.032-.465.262-.238.234-.497.623-.737 1.182-.389.907-.673 2.142-.766 3.556h3.936c-.093-1.414-.377-2.649-.766-3.556-.24-.56-.5-.948-.737-1.182C10.232 4.032 10.076 4 10 4zm3.971 5c-.089-1.546-.383-2.97-.837-4.118A6.004 6.004 0 0115.917 9h-1.946zm-2.003 2H8.032c.093 1.414.377 2.649.766 3.556.24.56.5.948.737 1.182.233.23.389.262.465.262.076 0 .232-.032.465-.262.238-.234.498-.623.737-1.182.389-.907.673-2.142.766-3.556zm1.166 4.118c.454-1.147.748-2.572.837-4.118h1.946a6.004 6.004 0 01-2.783 4.118zm-6.268 0C6.412 13.97 6.118 12.546 6.03 11H4.083a6.004 6.004 0 002.783 4.118z" clip-rule="evenodd"></path>
                            </svg>
                        </a>
                        @endif
                        
                        @if($tenant->instagram)
                        <a href="https://instagram.com/{{ $tenant->instagram }}" target="_blank" class="text-gray-400 hover:text-inbees-orange transition-colors duration-300">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"></path>
                            </svg>
                        </a>
                        @endif
                        
                        @if($tenant->email)
                        <a href="mailto:{{ $tenant->email }}" class="text-gray-400 hover:text-inbees-orange transition-colors duration-300">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                            </svg>
                        </a>
                        @endif
                    </div>
                    @endif
                    
                    <!-- Action Button -->
                    <a href="{{ route('tenants.show', $tenant->slug) }}" class="btn-primary w-full text-center block">
                        View Profile & Products
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="mt-12">
            {{ $tenants->links() }}
        </div>
        
        @else
        <!-- Empty State -->
        <div class="text-center py-20" data-aos="fade-up">
            <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"></path>
            </svg>
            <h3 class="font-bold text-2xl text-gray-400 mb-2">No Tenants Found</h3>
            <p class="text-gray-500">Try adjusting your search or filter criteria</p>
        </div>
        @endif
        
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-inbees-orange to-inbees-yellow">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-aos="zoom-in">
        <h2 class="font-retro text-3xl md:text-5xl text-white mb-6 text-shadow">
            Join Our Incubator
        </h2>
        <p class="text-xl text-white/90 mb-8">
            Turn your innovative ideas into successful businesses with INBEES support
        </p>
        <a href="mailto:info@inbees.id" class="bg-white text-inbees-orange px-8 py-4 rounded-lg font-bold text-lg hover:bg-inbees-black hover:text-white transition-all duration-300 inline-block shadow-xl">
            Apply Now
        </a>
    </div>
</section>

@endsection