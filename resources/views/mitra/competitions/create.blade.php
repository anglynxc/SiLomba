@extends('mitra.layouts.app')

@section('title', 'Buat Lomba Baru')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h1 class="text-2xl font-bold mb-6">Buat Lomba Baru</h1>

            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('mitra.competitions.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <!-- Basic Information -->
                <div class="mb-6">
                    <h2 class="text-lg font-semibold mb-4 text-gray-800">Informasi Dasar</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Title -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Judul Lomba *</label>
                            <input type="text" name="title" value="{{ old('title') }}" 
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Contoh: Lomba Programming Nasional 2024" required>
                        </div>

                        <!-- Category -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                            <select name="category_id" 
                                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Poster -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Poster Lomba</label>
                            <input type="file" name="poster" accept="image/*" 
                                   class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG. Maksimal 5MB</p>
                        </div>
                    </div>
                </div>

                <!-- Description & Requirements -->
                <div class="mb-6">
                    <h2 class="text-lg font-semibold mb-4 text-gray-800">Deskripsi & Persyaratan</h2>
                    
                    <div class="space-y-4">
                        <!-- Description -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi Lengkap *</label>
                            <textarea name="description" rows="4"
                                      class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                      placeholder="Jelaskan detail tentang lomba, latar belakang, tujuan, dll..." required>{{ old('description') }}</textarea>
                        </div>

                        <!-- Requirements -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Persyaratan *</label>
                            <textarea name="requirements" rows="3"
                                      class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                      placeholder="Sebutkan persyaratan peserta (usia, pendidikan, skill, dll)..." required>{{ old('requirements') }}</textarea>
                        </div>

                        <!-- Benefits -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Hadiah & Benefit *</label>
                            <textarea name="benefits" rows="3"
                                      class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                      placeholder="Jelaskan hadiah, benefit, atau pengalaman yang didapat..." required>{{ old('benefits') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Schedule -->
                <div class="mb-6">
                    <h2 class="text-lg font-semibold mb-4 text-gray-800">Jadwal</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Registration Start -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Mulai Pendaftaran *</label>
                            <input type="date" name="registration_start" value="{{ old('registration_start') }}" 
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   required>
                        </div>

                        <!-- Registration End -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Akhir Pendaftaran *</label>
                            <input type="date" name="registration_end" value="{{ old('registration_end') }}" 
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   required>
                        </div>

                        <!-- Competition Start -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Mulai Lomba</label>
                            <input type="date" name="competition_start" value="{{ old('competition_start') }}" 
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <!-- Competition End -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Akhir Lomba</label>
                            <input type="date" name="competition_end" value="{{ old('competition_end') }}" 
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                </div>

                <!-- Additional Information -->
                <div class="mb-6">
                    <h2 class="text-lg font-semibold mb-4 text-gray-800">Informasi Tambahan</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Type -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Lomba *</label>
                            <select name="type" id="type"
                                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    required>
                                <option value="">Pilih Jenis</option>
                                <option value="online" {{ old('type') == 'online' ? 'selected' : '' }}>Online</option>
                                <option value="offline" {{ old('type') == 'offline' ? 'selected' : '' }}>Offline</option>
                                <option value="hybrid" {{ old('type') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                            </select>
                        </div>

                        <!-- Location (Conditional) -->
                        <div id="location-field" class="{{ old('type') && old('type') != 'online' ? '' : 'hidden' }}">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi *</label>
                            <input type="text" name="location" value="{{ old('location') }}" 
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Alamat lengkap lokasi lomba">
                        </div>

                        <!-- Fee -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Biaya Pendaftaran (Rp) *</label>
                            <input type="number" name="fee" value="{{ old('fee', 0) }}" min="0" step="1000"
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   required>
                        </div>

                        <!-- Max Participants -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Maksimal Peserta</label>
                            <input type="number" name="max_participants" value="{{ old('max_participants') }}" min="1"
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Kosongkan untuk tidak terbatas">
                        </div>

                        <!-- Website -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Website/Link Pendaftaran</label>
                            <input type="url" name="website" value="{{ old('website') }}" 
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="https://example.com">
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end space-x-4 pt-6 border-t">
                    <a href="{{ route('mitra.competitions.index') }}" 
                       class="px-6 py-3 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 font-medium">
                        Batal
                    </a>
                    <button type="submit" 
                            class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium">
                        Buat Lomba
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const typeSelect = document.getElementById('type');
        const locationField = document.getElementById('location-field');

        function toggleLocationField() {
            if (typeSelect.value === 'online') {
                locationField.classList.add('hidden');
            } else {
                locationField.classList.remove('hidden');
            }
        }

        if (typeSelect) {
            typeSelect.addEventListener('change', toggleLocationField);
            toggleLocationField(); // Initial check
        }
    });
</script>
@endsection