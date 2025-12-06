@extends('admin.layouts.app')

@section('title', 'Edit Kategori: ' . $category->name)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.categories.index') }}" 
                   class="text-blue-600 hover:text-blue-800">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 class="text-2xl font-bold text-gray-900">Edit Kategori: {{ $category->name }}</h1>
            </div>
            <p class="text-gray-600 mt-1">Perbarui informasi kategori</p>
        </div>
    </div>

    <!-- Form -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="space-y-6">
                <!-- Icon Section -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Icon Kategori</h3>
                    
                    <!-- Current Icon -->
                    @if($category->icon)
                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-2">Icon Saat Ini:</p>
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 bg-gradient-to-br from-blue-100 to-purple-100 rounded-xl flex items-center justify-center shadow-sm">
                                <img src="{{ $category->icon }}" alt="{{ $category->name }}" 
                                     class="w-12 h-12 object-cover rounded-lg">
                            </div>
                            <div class="text-sm text-gray-500">
                                <p class="truncate max-w-xs">{{ $category->icon }}</p>
                            </div>
                        </div>
                    </div>
                    @endif
                    
                    <!-- New Icon Upload -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Upload Icon Baru (Opsional)
                        </label>
                        <div class="mt-1 flex items-center">
                            <input type="file" 
                                   name="icon" 
                                   id="icon"
                                   accept="image/jpeg,image/png,image/gif"
                                   class="block w-full text-sm text-gray-500
                                          file:mr-4 file:py-2 file:px-4
                                          file:rounded-full file:border-0
                                          file:text-sm file:font-semibold
                                          file:bg-blue-50 file:text-blue-700
                                          hover:file:bg-blue-100">
                        </div>
                        <p class="mt-2 text-sm text-gray-500">
                            Kosongkan jika tidak ingin mengubah icon. Format: JPG, PNG, GIF. Maksimal 2MB
                        </p>
                    </div>
                </div>

                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                        Nama Kategori <span class="text-red-500">*</span>
                    </label>
                    <input type="text" 
                           name="name" 
                           id="name"
                           value="{{ old('name', $category->name) }}"
                           required
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                        Deskripsi
                    </label>
                    <textarea name="description" 
                              id="description" 
                              rows="4"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('description') border-red-500 @enderror">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div>
                    <label class="flex items-center space-x-3">
                        <input type="checkbox" 
                               name="is_active" 
                               value="1"
                               {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                               class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        <span class="text-sm font-medium text-gray-700">Kategori Aktif</span>
                    </label>
                    <p class="mt-1 text-sm text-gray-500">
                        Jika tidak dicentang, kategori akan dinonaktifkan dan tidak muncul di daftar lomba
                    </p>
                </div>

                <!-- Form Actions -->
                <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.categories.index') }}" 
                       class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all duration-300 shadow-lg hover:shadow-xl">
                        Update Kategori
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Success Message -->
@if(session('success'))
<div id="success-message" class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg transform transition-transform duration-300 translate-x-0">
    <div class="flex items-center space-x-2">
        <i class="fas fa-check-circle"></i>
        <span>{{ session('success') }}</span>
    </div>
</div>
@endif

<script>
// Auto-hide success message
document.addEventListener('DOMContentLoaded', function() {
    const successMessage = document.getElementById('success-message');
    
    if (successMessage) {
        setTimeout(() => {
            successMessage.style.transform = 'translateX(100%)';
            setTimeout(() => successMessage.remove(), 300);
        }, 5000);
    }
    
    // Preview image sebelum upload
    const iconInput = document.getElementById('icon');
    if (iconInput) {
        iconInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Tampilkan preview jika ada
                    const preview = document.getElementById('icon-preview');
                    if (preview) {
                        preview.src = e.target.result;
                    }
                }
                reader.readAsDataURL(file);
            }
        });
    }
});
</script>
@endsection