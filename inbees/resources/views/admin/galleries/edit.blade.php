@extends('layouts.admin')

@section('page-title', 'Edit Photo') {{-- Diubah: Page title --}}

@section('content')

<div class="max-w-4xl">
    <div class="mb-6">
        <a href="{{ route('admin.galleries.index') }}" class="text-gray-600 hover:text-gray-900 flex items-center gap-2 mb-4">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Back to Gallery
        </a>
        <h2 class="text-2xl font-bold text-gray-800">Edit Photo: {{ $gallery->title }}</h2> {{-- Diubah: Judul Halaman --}}
    </div>

    <div class="bg-white rounded-xl shadow-lg p-6">
        {{-- Diubah: Form Action & Method --}}
        <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT') {{-- Tambah: Method Spoofing untuk UPDATE --}}
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Photo *</label>
                <div class="flex items-start gap-6">
                    {{-- Diubah: Image Preview dengan Gambar Existing --}}
                    <div id="image-preview" class="w-64 h-40 rounded-lg bg-gray-200 flex items-center justify-center overflow-hidden">
                        @if($gallery->image)
                        <img src="{{ asset('storage/' . $gallery->image) }}" class="w-full h-full object-cover" alt="{{ $gallery->title }}">
                        @else
                        <svg class="w-16 h-16 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V5a2 2 0 00-2-2H4zm12 12H4l4-8 3 6 2-4 3 6z" clip-rule="evenodd"></path>
                        </svg>
                        @endif
                    </div>
                    <div>
                        <input type="file" name="image" id="image" accept="image/*" class="hidden" onchange="previewImage(event)">
                        <label for="image" class="cursor-pointer bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg transition-colors duration-200 inline-block">
                            Choose New Photo
                        </label>
                        <p class="text-xs text-gray-500 mt-2">JPG, PNG (Max 5MB). Leave empty to keep current photo.</p>
                    </div>
                </div>
                @error('image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Title *</label>
                {{-- Diubah: Isi dengan nilai $gallery->title --}}
                <input type="text" name="title" value="{{ old('title', $gallery->title) }}" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent">
                @error('title') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Description</label>
                {{-- Diubah: Isi dengan nilai $gallery->description --}}
                <textarea name="description" rows="3"
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent">{{ old('description', $gallery->description) }}</textarea>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Category *</label>
                <select name="gallery_category_id" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent">
                    <option value="">Select Category</option>
                    @foreach($categories as $category)
                    {{-- Diubah: Selected value --}}
                    <option value="{{ $category->id }}" {{ old('gallery_category_id', $gallery->gallery_category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                    @endforeach
                </select>
                @error('gallery_category_id') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
            </div>
            
            <div class="grid md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Year *</label>
                    {{-- Diubah: Isi dengan nilai $gallery->year --}}
                    <input type="number" name="year" value="{{ old('year', $gallery->year) }}" required min="2000" max="{{ date('Y') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Event Date</label>
                    {{-- Diubah: Isi dengan nilai $gallery->event_date --}}
                    <input type="date" name="event_date" value="{{ old('event_date', $gallery->event_date) }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-inbees-orange focus:border-transparent">
                </div>
            </div>
            
            <div>
                <label class="flex items-center gap-3 p-4 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                    {{-- Diubah: Checked status --}}
                    <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $gallery->is_featured) ? 'checked' : '' }} class="w-5 h-5 text-inbees-orange rounded">
                    <div>
                        <span class="block font-semibold text-gray-700">Featured Photo</span>
                        <span class="text-sm text-gray-500">Highlight this photo on the gallery page</span>
                    </div>
                </label>
            </div>
            
            <div class="flex items-center gap-4 pt-6 border-t">
                {{-- Diubah: Teks Tombol --}}
                <button type="submit" class="bg-inbees-orange hover:bg-inbees-yellow text-white px-8 py-3 rounded-lg font-bold transition-all duration-300">
                    Update Photo
                </button>
                <a href="{{ route('admin.galleries.index') }}" class="text-gray-600 hover:text-gray-900 px-6 py-3">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
function previewImage(e) {
    const preview = document.getElementById('image-preview');
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            // Memastikan preview diisi dengan tag <img>
            preview.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover" alt="Image Preview">`;
        }
        reader.readAsDataURL(file);
    } else {
        // Jika file dibatalkan, kembalikan ke preview lama atau placeholder
        // Untuk form edit, ini bisa lebih kompleks (memerlukan nilai default)
        // Saya akan meninggalkan logika untuk hanya menampilkan preview baru
    }
}
</script>
@endpush