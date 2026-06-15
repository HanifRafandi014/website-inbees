@extends('layouts.admin')

@section('page-title', 'Tenant Management')

@section('content')

<!-- Header -->
<div class="flex items-center justify-between mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Tenants</h2>
        <p class="text-gray-600 mt-1">Manage your incubated startups and businesses</p>
    </div>
    <a href="{{ route('admin.tenants.create') }}" class="bg-inbees-orange hover:bg-inbees-yellow text-white px-6 py-3 rounded-lg font-bold transition-all duration-300 flex items-center gap-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Add New Tenant
    </a>
</div>

<!-- Tenants Grid -->
<div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
    @forelse($tenants as $tenant)
    <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-shadow duration-300">
        <!-- Header -->
        <div class="p-6 bg-gradient-to-br from-inbees-yellow/10 to-inbees-orange/10 border-b border-gray-100">
            <div class="flex items-start justify-between mb-4">
                <!-- Logo -->
                <div class="flex-shrink-0">
                    @if($tenant->logo)
                    <img src="{{ asset('storage/' . $tenant->logo) }}" alt="{{ $tenant->name }}" class="w-16 h-16 object-contain rounded-lg bg-white p-2 shadow-md">
                    @else
                    <div class="w-16 h-16 rounded-lg bg-gradient-to-br from-inbees-orange to-inbees-yellow flex items-center justify-center shadow-md">
                        <span class="text-white font-bold text-2xl">{{ substr($tenant->name, 0, 1) }}</span>
                    </div>
                    @endif
                </div>
                
                <!-- Status Badges -->
                <div class="flex flex-col gap-1">
                    @if($tenant->status == 'active')
                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold">Active</span>
                    @elseif($tenant->status == 'graduated')
                    <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-bold">Graduated</span>
                    @else
                    <span class="px-3 py-1 bg-gray-100 text-gray-700 rounded-full text-xs font-bold">Inactive</span>
                    @endif
                    
                    @if($tenant->is_featured)
                    <span class="px-3 py-1 bg-inbees-yellow text-inbees-black rounded-full text-xs font-bold">
                        ⭐ Featured
                    </span>
                    @endif
                </div>
            </div>
            
            <h3 class="font-bold text-xl text-inbees-black mb-1">{{ $tenant->name }}</h3>
            @if($tenant->joined_year)
            <p class="text-sm text-gray-500">Since {{ $tenant->joined_year }}</p>
            @endif
        </div>
        
        <!-- Content -->
        <div class="p-6">
            <p class="text-gray-600 text-sm mb-4 line-clamp-3">{{ $tenant->description }}</p>
            
            <!-- Stats -->
            <div class="flex items-center gap-4 mb-4 pb-4 border-b border-gray-100">
                <div class="flex items-center text-sm text-gray-500">
                    <svg class="w-5 h-5 mr-1 text-inbees-orange" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z"></path>
                    </svg>
                    <span class="font-semibold">{{ $tenant->products_count }}</span> Products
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
            
            <!-- Actions -->
            <div class="flex gap-2">
                <a href="{{ route('admin.tenants.edit', $tenant) }}" class="flex-1 bg-blue-500 hover:bg-blue-600 text-white text-center py-2 rounded-lg transition-colors duration-200 text-sm font-semibold">
                    Edit
                </a>
                <form action="{{ route('admin.tenants.destroy', $tenant) }}" method="POST" onsubmit="return confirm('Delete this tenant and all its products?')" class="flex-1">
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
            <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"></path>
        </svg>
        <h3 class="text-xl font-bold text-gray-400 mb-2">No Tenants Found</h3>
        <p class="text-gray-500 mb-6">Add your first tenant to get started</p>
        <a href="{{ route('admin.tenants.create') }}" class="inline-block bg-inbees-orange hover:bg-inbees-yellow text-white px-6 py-3 rounded-lg font-bold transition-all duration-300">
            Add New Tenant
        </a>
    </div>
    @endforelse
</div>

<!-- Pagination -->
@if($tenants->hasPages())
<div class="mt-6">
    {{ $tenants->links() }}
</div>
@endif

@endsection