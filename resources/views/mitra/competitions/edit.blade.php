@extends('layouts.mitra')
@section('title', 'Edit Lomba')

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Edit Lomba</h1>
                <p class="text-gray-600 mt-1">Ubah informasi lomba Anda</p>
                
                @if($competition->status === 'approved')
                <div class="mt-2 bg-yellow-50 border border-yellow-200 text-yellow-700 px-4 py-2 rounded-lg text-sm">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Lomba sudah disetujui. Perubahan akan membutuhkan approval ulang dari admin.
                </div>
                @endif
            </div>
            <a href="{{ route('mitra.competitions.index') }}" 
               class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
        </div>
    </div>

    <form action="{{ route('mitra.competitions.update', $competition->id) }}" method="POST" enctype="multipart/form-data" id="competition-form">
        @csrf
        @method('PUT')
        
        <div class="bg-white rounded-xl shadow-sm border p-6 space-y-8">
            <!-- Informasi Dasar -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Informasi Dasar</h3>
                
                <div class="space-y-4">
                    <!-- Judul Lomba -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                            Judul Lomba <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="title" 
                               id="title"
                               value="{{ old('title', $competition->title) }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               required>
                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kategori -->
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-gray-700 mb-1">
                            Kategori <span class="text-red-500">*</span>
                        </label>
                        <select name="category_id" 
                                id="category_id"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $competition->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Deskripsi -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                            Deskripsi Lengkap <span class="text-red-500">*</span>
                        </label>
                        <textarea name="description" 
                                  id="description" 
                                  rows="4"
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                  required>{{ old('description', $competition->description) }}</textarea>
                        <div class="flex justify-between items-center mt-1">
                            <p class="text-xs text-gray-500">Gunakan format yang jelas dan menarik</p>
                            <span id="description-counter" class="text-xs text-gray-500">{{ strlen(old('description', $competition->description)) }}/100</span>
                        </div>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Persyaratan & Manfaat -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Persyaratan & Manfaat</h3>
                
                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Persyaratan -->
                    <div>
                        <label for="requirements" class="block text-sm font-medium text-gray-700 mb-1">
                            Persyaratan Peserta <span class="text-red-500">*</span>
                        </label>
                        <textarea name="requirements" 
                                  id="requirements" 
                                  rows="5"
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                  required>{{ old('requirements', $competition->requirements) }}</textarea>
                        <div class="flex justify-between items-center mt-1">
                            <p class="text-xs text-gray-500">Gunakan bullet points untuk jelas</p>
                            <span id="requirements-counter" class="text-xs text-gray-500">{{ strlen(old('requirements', $competition->requirements)) }}/50</span>
                        </div>
                        @error('requirements')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Manfaat -->
                    <div>
                        <label for="benefits" class="block text-sm font-medium text-gray-700 mb-1">
                            Manfaat & Hadiah <span class="text-red-500">*</span>
                        </label>
                        <textarea name="benefits" 
                                  id="benefits" 
                                  rows="5"
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                  required>{{ old('benefits', $competition->benefits) }}</textarea>
                        <div class="flex justify-between items-center mt-1">
                            <p class="text-xs text-gray-500">Sebutkan hadiah secara detail</p>
                            <span id="benefits-counter" class="text-xs text-gray-500">{{ strlen(old('benefits', $competition->benefits)) }}/50</span>
                        </div>
                        @error('benefits')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Poster -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Poster Lomba</h3>
                
                <div>
                    <!-- Current Poster -->
                    @if($competition->poster)
                    <div class="mb-4">
                        <p class="text-sm text-gray-600 mb-2">Poster saat ini:</p>
                        <img src="{{ $competition->image_url }}" 
                             alt="Current Poster" 
                             class="h-40 rounded-lg shadow">
                    </div>
                    @endif

                    <label for="poster" class="block text-sm font-medium text-gray-700 mb-2">
                        Upload Poster Baru (opsional)
                        <span class="text-gray-500 text-xs font-normal">(JPG/PNG, maks. 5MB)</span>
                    </label>
                    
                    <!-- Upload Area -->
                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-blue-400 transition-colors bg-gray-50">
                        <div class="space-y-3">
                            <div class="mx-auto w-16 h-16 bg-blue-50 rounded-full flex items-center justify-center">
                                <i class="fas fa-cloud-upload-alt text-2xl text-blue-500"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">
                                    <span class="font-medium text-blue-600 cursor-pointer hover:text-blue-800" 
                                          onclick="document.getElementById('poster').click()">
                                        Klik untuk upload
                                    </span>
                                    atau drag & drop
                                </p>
                                <p class="text-xs text-gray-500">Kosongkan jika tidak ingin mengubah poster</p>
                            </div>
                        </div>
                        <input type="file" 
                               name="poster" 
                               id="poster" 
                               accept=".jpg,.jpeg,.png"
                               class="hidden"
                               onchange="previewImage(event)">
                    </div>
                    
                    <!-- Preview Area -->
                    <div id="image-preview" class="mt-4 hidden">
                        <div class="flex items-center justify-between bg-gray-50 p-4 rounded-lg border">
                            <div class="flex items-center space-x-4">
                                <img id="preview-img" src="" alt="Preview" class="w-20 h-20 object-cover rounded-lg">
                                <div>
                                    <p id="file-name" class="font-medium text-gray-800"></p>
                                    <p id="file-size" class="text-sm text-gray-600 mt-1"></p>
                                </div>
                            </div>
                            <button type="button" 
                                    onclick="removeImage()"
                                    class="text-red-500 hover:text-red-700 p-2">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    
                    @error('poster')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="pt-6 border-t">
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('mitra.competitions.index') }}" 
                       class="px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 font-medium">
                        <i class="fas fa-times mr-2"></i>Batal
                    </a>
                    <button type="submit" 
                            id="submit-btn"
                            class="px-6 py-3 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-lg hover:from-blue-700 hover:to-blue-800 font-medium shadow-sm hover:shadow transition-all">
                        <i class="fas fa-save mr-2"></i>
                        <span id="submit-text">Update Lomba</span>
                        <span id="submit-loading" class="hidden">
                            <i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>


<script>
    // Toggle location field based on competition type
    document.addEventListener('DOMContentLoaded', function() {
        const typeSelect = document.querySelector('select[name="type"]');
        const locationField = document.getElementById('location-field');

        function toggleLocationField() {
            if (typeSelect.value && typeSelect.value !== 'online') {
                locationField.classList.remove('hidden');
            } else {
                locationField.classList.add('hidden');
            }
        }

        if (typeSelect) {
            typeSelect.addEventListener('change', toggleLocationField);
            // Initial check
            toggleLocationField();
        }
    });
</script>
@endsection