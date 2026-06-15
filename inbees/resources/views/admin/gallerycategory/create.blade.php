@extends('layouts.admin')

@section('page-title', 'Add New Team Member')

@section('content')

<div class="max-w-4xl">
    <div class="mb-6">
        <a href="{{ route('admin.teams.index') }}" class="text-gray-600 hover:text-gray-900 flex items-center gap-2 mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to Team List
        </a>
        <h2 class="text-2xl font-bold text-gray-800">Add New Team Member</h2>
        <p class="text-gray-600 mt-1">Fill in the details for the new team member</p>
    </div>

    <div class="bg-white rounded-xl shadow-lg p-6">
        <form action="{{ route('admin.teams.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Photo</label>
                <div class="flex items-center gap-6">
                    <div id="photo-preview" class="w-24 h-24 rounded-full bg-gray-200 flex items-center justify-center overflow-hidden border border-gray-300">
                        <svg class="w-12 h-12 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div>
                        <input type="file" name="photo" id="photo" accept="image/*" class="hidden" onchange="previewPhoto(event)">
                        <label for="photo" class="cursor-pointer bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition-colors duration-200 inline-block">
                            Choose Photo
                        </label>
                        <p class="text-xs text-gray-500 mt-2">JPG, PNG (Max 2MB)</p>
                    </div>
                    @error('photo')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Full Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required 
                        class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent @error('name') border-red-500 @enderror">
                @error('name')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Position *</label>
                <input type="text" name="position" value="{{ old('position') }}" required placeholder="e.g. CEO, CTO, Marketing Director"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent @error('position') @enderror">
                @error('position')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Bio</label>
                <textarea name="bio" rows="4" placeholder="Short biography..."
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent @error('bio') @enderror">{{ old('bio') }}</textarea>
                @error('bio')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent @error('email') @enderror">
                    @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">LinkedIn URL</label>
                    <input type="url" name="linkedin" value="{{ old('linkedin') }}" placeholder="https://linkedin.com/in/..."
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent @error('linkedin') @enderror">
                    @error('linkedin')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Instagram Username</label>
                <div class="flex">
                    <span class="inline-flex items-center px-4 bg-gray-100 border border-r-0 border-gray-300 rounded-l-lg text-gray-600">@</span>
                    <input type="text" name="instagram" value="{{ old('instagram') }}" placeholder="username"
                            class="flex-1 px-4 py-3 border border-gray-300 rounded-r-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent @error('instagram') @enderror">
                </div>
                @error('instagram')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Display Order</label>
                    <input type="number" name="order" value="{{ old('order', 0) }}" min="0"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent @error('order') @enderror">
                    <p class="text-xs text-gray-500 mt-1">Lower numbers appear first</p>
                    @error('order')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                    <label class="flex items-center gap-3 p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                        <input type="checkbox" name="is_active" value="1" checked class="w-5 h-5 text-inbees-orange rounded focus:ring-inbees-orange">
                        <span class="text-gray-700">Active (visible on website)</span>
                    </label>
                </div>
            </div>
            
            <div class="flex items-center gap-4 pt-6 border-t border-gray-200">
                <button type="submit" class="bg-inbees-orange hover:bg-inbees-yellow text-white px-8 py-3 rounded-lg font-bold transition-all duration-300">
                    Create Team Member
                </button>
                <a href="{{ route('admin.teams.index') }}" class="text-gray-600 hover:text-gray-900 px-6 py-3">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Fungsi previewPhoto sama dengan yang Anda miliki di halaman edit
function previewPhoto(event) {
    const preview = document.getElementById('photo-preview');
    const file = event.target.files[0];
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover">`;
        }
        reader.readAsDataURL(file);
    }
}
</script>
@endpush