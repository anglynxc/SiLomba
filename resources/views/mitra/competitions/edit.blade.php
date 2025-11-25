<!-- resources/views/mitra/competitions/edit.blade.php -->
@extends('mitra.layouts.app')

@section('title', 'Edit Lomba')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-6">
            <h1 class="text-2xl font-bold mb-6">Edit Lomba</h1>

            <!-- Warning untuk lomba yang sudah approved -->
            @if($competition->status === 'approved')
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-6">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Lomba sudah disetujui. Perubahan akan membutuhkan approval ulang dari admin.
                </div>
            @endif

            <!-- Error Messages -->
            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Success Message -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('mitra.competitions.update', $competition->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <!-- Basic Information -->
                <div class="mb-6">
                    <h2 class="text-lg font-semibold mb-4 text-gray-800">Informasi Dasar</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Title -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Judul Lomba *</label>
                            <input type="text" name="title" value="{{ old('title', $competition->title) }}" 
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Contoh: Lomba Programming Nasional 2024" required>
                            @error('title')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Category -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kategori *</label>
                            <select name="category_id" 
                                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    required>
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $competition->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Poster -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Poster Lomba</label>
                            
                            <!-- Current Poster -->
                            @if($competition->poster)
                                <div class="mb-3">
                                    <img src="{{ $competition->poster }}" alt="Current Poster" class="h-32 rounded-lg shadow">
                                    <p class="text-sm text-gray-500 mt-1">Poster saat ini</p>
                                </div>
                            @endif

                            <input type="file" name="poster" accept="image/*" 
                                   class="w-full p-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah poster</p>
                            @error('poster')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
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
                                      placeholder="Jelaskan detail tentang lomba, latar belakang, tujuan, dll..." required>{{ old('description', $competition->description) }}</textarea>
                            @error('description')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Requirements -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Persyaratan *</label>
                            <textarea name="requirements" rows="3"
                                      class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                      placeholder="Sebutkan persyaratan peserta (usia, pendidikan, skill, dll)..." required>{{ old('requirements', $competition->requirements) }}</textarea>
                            @error('requirements')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Benefits -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Hadiah & Benefit *</label>
                            <textarea name="benefits" rows="3"
                                      class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                      placeholder="Jelaskan hadiah, benefit, atau pengalaman yang didapat..." required>{{ old('benefits', $competition->benefits) }}</textarea>
                            @error('benefits')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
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
                            <input type="date" name="registration_start" value="{{ old('registration_start', $competition->registration_start->format('Y-m-d')) }}" 
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   required>
                            @error('registration_start')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Registration End -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Akhir Pendaftaran *</label>
                            <input type="date" name="registration_end" value="{{ old('registration_end', $competition->registration_end->format('Y-m-d')) }}" 
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   required>
                            @error('registration_end')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Competition Start -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Mulai Lomba</label>
                            <input type="date" name="competition_start" value="{{ old('competition_start', $competition->competition_start ? $competition->competition_start->format('Y-m-d') : '') }}" 
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('competition_start')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Competition End -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Akhir Lomba</label>
                            <input type="date" name="competition_end" value="{{ old('competition_end', $competition->competition_end ? $competition->competition_end->format('Y-m-d') : '') }}" 
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('competition_end')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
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
                            <select name="type" 
                                    class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    required>
                                <option value="">Pilih Jenis</option>
                                <option value="online" {{ old('type', $competition->type) == 'online' ? 'selected' : '' }}>Online</option>
                                <option value="offline" {{ old('type', $competition->type) == 'offline' ? 'selected' : '' }}>Offline</option>
                                <option value="hybrid" {{ old('type', $competition->type) == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                            </select>
                            @error('type')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Location (Conditional) -->
                        <div id="location-field" class="{{ old('type', $competition->type) != 'online' ? '' : 'hidden' }}">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Lokasi</label>
                            <input type="text" name="location" value="{{ old('location', $competition->location) }}" 
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Alamat lengkap lokasi lomba">
                            @error('location')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Fee -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Biaya Pendaftaran (Rp) *</label>
                            <input type="number" name="fee" value="{{ old('fee', $competition->fee) }}" min="0" step="1000"
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   required>
                            @error('fee')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Max Participants -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Maksimal Peserta</label>
                            <input type="number" name="max_participants" value="{{ old('max_participants', $competition->max_participants) }}" min="1"
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Kosongkan untuk tidak terbatas">
                            @error('max_participants')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Website -->
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Website/Link Pendaftaran</label>
                            <input type="url" name="website" value="{{ old('website', $competition->website) }}" 
                                   class="w-full p-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="https://example.com">
                            @error('website')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Status Info -->
                <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                    <h3 class="font-semibold text-gray-700 mb-2">Status Lomba</h3>
                    <div class="flex items-center">
                        @php
                            $statusColors = [
                                'draft' => 'bg-gray-500',
                                'pending' => 'bg-yellow-500',
                                'approved' => 'bg-green-500',
                                'rejected' => 'bg-red-500',
                                'active' => 'bg-blue-500',
                                'completed' => 'bg-purple-500'
                            ];
                        @endphp
                        <span class="px-3 py-1 rounded-full text-white text-sm font-medium {{ $statusColors[$competition->status] }}">
                            {{ ucfirst($competition->status) }}
                        </span>
                        <span class="ml-3 text-sm text-gray-600">
                            @if($competition->status === 'approved')
                                Lomba sudah disetujui admin
                            @elseif($competition->status === 'pending')
                                Menunggu approval admin
                            @elseif($competition->status === 'rejected')
                                Ditolak oleh admin
                            @else
                                Dalam draft
                            @endif
                        </span>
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
                        Update Lomba
                    </button>
                </div>
            </form>
        </div>
    </div>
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