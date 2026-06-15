@extends('layouts.admin')

@section('page-title', 'Add New Event')

@section('content')

<div class="max-w-4xl">
    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('admin.events.index') }}" class="text-gray-600 hover:text-gray-900 flex items-center gap-2 mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to Events
        </a>
        <h2 class="text-2xl font-bold text-gray-800">Add New Event</h2>
        <p class="text-gray-600 mt-1">Create a new event or workshop</p>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-xl shadow-lg p-6">
        <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <!-- Thumbnail -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Event Thumbnail</label>
                <div class="flex items-start gap-6">
                    <div id="thumbnail-preview" class="w-48 h-32 rounded-lg bg-gray-200 flex items-center justify-center overflow-hidden">
                        <svg class="w-16 h-16 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div>
                        <input type="file" name="thumbnail" id="thumbnail" accept="image/*" class="hidden" onchange="previewThumbnail(event)">
                        <label for="thumbnail" class="cursor-pointer bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition-colors duration-200 inline-block">
                            Choose Image
                        </label>
                        <p class="text-xs text-gray-500 mt-2">JPG, PNG (Max 2MB) - Recommended: 1200x600px</p>
                    </div>
                </div>
                @error('thumbnail')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Title -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Event Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. Startup Bootcamp 2025"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent @error('title') @enderror">
                @error('title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Description -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Description *</label>
                <textarea name="description" rows="6" required placeholder="Event details, agenda, what participants will learn..."
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent @error('description') @enderror">{{ old('description') }}</textarea>
                @error('description')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Location -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Location *</label>
                <input type="text" name="location" value="{{ old('location') }}" required placeholder="e.g. INBEES Hub, Surabaya"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent @error('location') @enderror">
                @error('location')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
            
            <!-- Date & Time -->
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Start Date & Time *</label>
                    <input type="datetime-local" name="start_date" value="{{ old('start_date') }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent @error('start_date') @enderror">
                    @error('start_date')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">End Date & Time *</label>
                    <input type="datetime-local" name="end_date" value="{{ old('end_date') }}" required
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent @error('end_date') @enderror">
                    @error('end_date')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <!-- Max Participants -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Maximum Participants</label>
                <input type="number" name="max_participants" value="{{ old('max_participants') }}" min="1" placeholder="Leave empty for unlimited"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent">
                <p class="text-xs text-gray-500 mt-1">Leave empty if there's no limit</p>
            </div>
            
            <!-- Settings -->
            <div class="space-y-4">
                <label class="flex items-center gap-3 p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                    <input type="checkbox" name="is_registration_open" value="1" {{ old('is_registration_open', true) ? 'checked' : '' }} class="w-5 h-5 text-inbees-orange rounded focus:ring-inbees-orange">
                    <div>
                        <span class="block font-semibold text-gray-700">Registration Open</span>
                        <span class="text-sm text-gray-500">Allow people to register for this event</span>
                    </div>
                </label>
                
                <label class="flex items-center gap-3 p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                    <input type="checkbox" name="is_published" value="1" {{ old('is_published', false) ? 'checked' : '' }} class="w-5 h-5 text-inbees-orange rounded focus:ring-inbees-orange">
                    <div>
                        <span class="block font-semibold text-gray-700">Publish Event</span>
                        <span class="text-sm text-gray-500">Make this event visible on the website</span>
                    </div>
                </label>
            </div>
            
            <!-- Actions -->
            <div class="flex items-center gap-4 pt-6 border-t border-gray-200">
                <button type="submit" class="bg-inbees-orange hover:bg-inbees-yellow text-white px-8 py-3 rounded-lg font-bold transition-all duration-300">
                    Create Event
                </button>
                <a href="{{ route('admin.events.index') }}" class="text-gray-600 hover:text-gray-900 px-6 py-3">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
function previewThumbnail(event) {
    const preview = document.getElementById('thumbnail-preview');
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