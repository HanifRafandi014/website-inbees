@extends('layouts.admin')

@section('page-title', 'Edit Tenant')

@section('content')

<div class="max-w-4xl">
    <div class="mb-6">
        <a href="{{ route('admin.tenants.index') }}" class="text-gray-600 hover:text-gray-900 flex items-center gap-2 mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to Tenants
        </a>
        <h2 class="text-2xl font-bold text-gray-800">Edit Tenant</h2>
        <p class="text-gray-600 mt-1">Update {{ $tenant->name }}</p>
    </div>

    <div class="bg-white rounded-xl shadow-lg p-6">
        <form action="{{ route('admin.tenants.update', $tenant) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            
            <!-- Logo -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Logo</label>
                <div class="flex items-center gap-6">
                    <div id="logo-preview" class="w-24 h-24 rounded-lg bg-gray-200 flex items-center justify-center overflow-hidden">
                        @if($tenant->logo)
                        <img src="{{ asset('storage/' . $tenant->logo) }}" class="w-full h-full object-contain">
                        @else
                        <svg class="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                        </svg>
                        @endif
                    </div>
                    <div>
                        <input type="file" name="logo" id="logo" accept="image/*" class="hidden" onchange="previewLogo(event)">
                        <label for="logo" class="cursor-pointer bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition-colors duration-200 inline-block">
                            Change Logo
                        </label>
                        <p class="text-xs text-gray-500 mt-2">PNG, JPG (Max 2MB)</p>
                    </div>
                </div>
            </div>
            
            <!-- Name -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tenant Name *</label>
                <input type="text" name="name" value="{{ old('name', $tenant->name) }}" required 
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent @error('name') @enderror">
                @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            
            <!-- Description -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Description *</label>
                <textarea name="description" rows="5" required
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent">{{ old('description', $tenant->description) }}</textarea>
            </div>
            
            <!-- Founder & Joined Year -->
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Founder Name</label>
                    <input type="text" name="founder_name" value="{{ old('founder_name', $tenant->founder_name) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Joined Year</label>
                    <input type="number" name="joined_year" value="{{ old('joined_year', $tenant->joined_year) }}" min="2000" max="{{ date('Y') }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent">
                </div>
            </div>
            
            <!-- Contact Info -->
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', $tenant->email) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $tenant->phone) }}"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent">
                </div>
            </div>
            
            <!-- Website & Instagram -->
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Website</label>
                    <input type="url" name="website" value="{{ old('website', $tenant->website) }}" placeholder="https://..."
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Instagram</label>
                    <div class="flex">
                        <span class="inline-flex items-center px-4 bg-gray-100 border border-r-0 border-gray-300 rounded-l-lg text-gray-600">@</span>
                        <input type="text" name="instagram" value="{{ old('instagram', $tenant->instagram) }}"
                               class="flex-1 px-4 py-3 border border-gray-300 rounded-r-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent">
                    </div>
                </div>
            </div>
            
            <!-- Status & Featured -->
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Status *</label>
                    <select name="status" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent">
                        <option value="active" {{ old('status', $tenant->status) == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="graduated" {{ old('status', $tenant->status) == 'graduated' ? 'selected' : '' }}>Graduated</option>
                        <option value="inactive" {{ old('status', $tenant->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Featured</label>
                    <label class="flex items-center gap-3 p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $tenant->is_featured) ? 'checked' : '' }} class="w-5 h-5 text-inbees-orange rounded">
                        <span>Feature on homepage</span>
                    </label>
                </div>
            </div>
            
            <div class="flex items-center gap-4 pt-6 border-t">
                <button type="submit" class="bg-inbees-orange hover:bg-inbees-yellow text-white px-8 py-3 rounded-lg font-bold transition-all duration-300">
                    Update Tenant
                </button>
                <a href="{{ route('admin.tenants.index') }}" class="text-gray-600 hover:text-gray-900 px-6 py-3">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
function previewLogo(e) {
    const preview = document.getElementById('logo-preview');
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-contain">`;
        }
        reader.readAsDataURL(file);
    }
}
</script>
@endpush