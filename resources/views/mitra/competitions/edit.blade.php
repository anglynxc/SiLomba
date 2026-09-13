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

            <!-- Waktu Pelaksanaan -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Waktu Pelaksanaan</h3>
                
                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Pendaftaran -->
                    <div class="space-y-4">
                        <h4 class="font-medium text-gray-700">Pendaftaran</h4>
                        
                        <div>
                            <label for="registration_start" class="block text-sm font-medium text-gray-700 mb-1">
                                Mulai <span class="text-red-500">*</span>
                            </label>
                            <input type="date" 
                                   name="registration_start" 
                                   id="registration_start"
                                   value="{{ old('registration_start', $competition->registration_start ? $competition->registration_start->format('Y-m-d') : '') }}"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   required>
                            @error('registration_start')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="registration_end" class="block text-sm font-medium text-gray-700 mb-1">
                                Selesai <span class="text-red-500">*</span>
                            </label>
                            <input type="date" 
                                   name="registration_end" 
                                   id="registration_end"
                                   value="{{ old('registration_end', $competition->registration_end ? $competition->registration_end->format('Y-m-d') : '') }}"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   required>
                            @error('registration_end')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Pelaksanaan Lomba -->
                    <div class="space-y-4">
                        <h4 class="font-medium text-gray-700">Pelaksanaan Lomba</h4>
                        
                        <div>
                            <label for="competition_start" class="block text-sm font-medium text-gray-700 mb-1">
                                Mulai (opsional)
                            </label>
                            <input type="date" 
                                   name="competition_start" 
                                   id="competition_start"
                                   value="{{ old('competition_start', $competition->competition_start ? $competition->competition_start->format('Y-m-d') : '') }}"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('competition_start')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        
                        <div>
                            <label for="competition_end" class="block text-sm font-medium text-gray-700 mb-1">
                                Selesai (opsional)
                            </label>
                            <input type="date" 
                                   name="competition_end" 
                                   id="competition_end"
                                   value="{{ old('competition_end', $competition->competition_end ? $competition->competition_end->format('Y-m-d') : '') }}"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('competition_end')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lokasi & Biaya -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Lokasi & Biaya</h3>
                
                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Tipe & Lokasi -->
                    <div class="space-y-4">
                        <div>
                            <label for="type" class="block text-sm font-medium text-gray-700 mb-1">
                                Tipe Lomba <span class="text-red-500">*</span>
                            </label>
                            <select name="type" 
                                    id="type"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    required
                                    onchange="toggleLocationField()">
                                <option value="">Pilih Tipe</option>
                                <option value="online" {{ old('type', $competition->type) == 'online' ? 'selected' : '' }}>Online</option>
                                <option value="offline" {{ old('type', $competition->type) == 'offline' ? 'selected' : '' }}>Offline</option>
                                <option value="hybrid" {{ old('type', $competition->type) == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                            </select>
                            @error('type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div id="location-field" class="{{ in_array(old('type', $competition->type), ['offline', 'hybrid']) ? 'block' : 'hidden' }}">
                            <label for="location" class="block text-sm font-medium text-gray-700 mb-1">
                                Lokasi <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   name="location" 
                                   id="location"
                                   value="{{ old('location', $competition->location) }}"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Contoh: Universitas Brawijaya, Gedung A">
                            @error('location')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Biaya & Website -->
                    <div class="space-y-4">
                        <div>
                            <label for="fee" class="block text-sm font-medium text-gray-700 mb-1">
                                Biaya Pendaftaran <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-500">Rp</span>
                                </div>
                                <input type="number" 
                                       name="fee" 
                                       id="fee"
                                       value="{{ old('fee', $competition->fee) }}"
                                       min="0"
                                       step="1000"
                                       class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                       required>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">Masukkan 0 untuk lomba gratis</p>
                            @error('fee')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="website" class="block text-sm font-medium text-gray-700 mb-1">
                                Website/Link Pendaftaran (opsional)
                            </label>
                            <input type="url" 
                                   name="website" 
                                   id="website"
                                   value="{{ old('website', $competition->website) }}"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="https://example.com">
                            @error('website')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Peserta -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Peserta</h3>
                
                <div class="max-w-xs">
                    <label for="max_participants" class="block text-sm font-medium text-gray-700 mb-1">
                        Maksimal Peserta (opsional)
                    </label>
                    <input type="number" 
                           name="max_participants" 
                           id="max_participants"
                           value="{{ old('max_participants', $competition->max_participants) }}"
                           min="1"
                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Kosongkan untuk tidak terbatas">
                    <p class="text-xs text-gray-500 mt-1">Biarkan kosong jika tidak ada batasan jumlah peserta</p>
                    @error('max_participants')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Informasi Pembayaran -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Informasi Pembayaran</h3>
                
                <div class="grid md:grid-cols-2 gap-6">
                    <!-- Metode Pembayaran -->
                    <div>
                        <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-1">
                            Metode Pembayaran <span class="text-red-500">*</span>
                        </label>
                        <select name="payment_method" 
                                id="payment_method"
                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                required>
                            <option value="">Pilih Metode</option>
                            <option value="bank" {{ old('payment_method', $competition->payment_method) == 'bank' ? 'selected' : '' }}>Transfer Bank</option>
                            <option value="dana" {{ old('payment_method', $competition->payment_method) == 'dana' ? 'selected' : '' }}>DANA</option>
                            <option value="gopay" {{ old('payment_method', $competition->payment_method) == 'gopay' ? 'selected' : '' }}>GoPay</option>
                            <option value="ovo" {{ old('payment_method', $competition->payment_method) == 'ovo' ? 'selected' : '' }}>OVO</option>
                        </select>
                        @error('payment_method')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nomor Telepon Penyelenggara -->
                    <div>
                        <label for="organizer_phone" class="block text-sm font-medium text-gray-700 mb-1">
                            Nomor Telepon Penyelenggara <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" 
                               name="organizer_phone" 
                               id="organizer_phone"
                               value="{{ old('organizer_phone', $competition->organizer_phone) }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               required
                               placeholder="Contoh: 081234567890">
                        @error('organizer_phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Nama dan Nomor Rekening/Account -->
                <div class="grid md:grid-cols-2 gap-6 mt-4">
                    <div>
                        <label for="payment_account_name" class="block text-sm font-medium text-gray-700 mb-1">
                            Nama Rekening/Account <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="payment_account_name" 
                               id="payment_account_name"
                               value="{{ old('payment_account_name', $competition->payment_account_name) }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               required
                               placeholder="Contoh: John Doe">
                        @error('payment_account_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="payment_account_number" class="block text-sm font-medium text-gray-700 mb-1">
                            Nomor Rekening/Account <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="payment_account_number" 
                               id="payment_account_number"
                               value="{{ old('payment_account_number', $competition->payment_account_number) }}"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               required
                               placeholder="Contoh: 1234567890">
                        @error('payment_account_number')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Instruksi Pembayaran -->
                <div class="mt-4">
                    <label for="payment_instructions" class="block text-sm font-medium text-gray-700 mb-1">
                        Instruksi Pembayaran (opsional)
                    </label>
                    <textarea name="payment_instructions" 
                              id="payment_instructions" 
                              rows="3"
                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                              placeholder="Contoh: Transfer ke BCA 1234567890 a.n John Doe. Konfirmasi pembayaran via WhatsApp 081234567890">{{ old('payment_instructions', $competition->payment_instructions) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Berikan instruksi jelas untuk peserta</p>
                    @error('payment_instructions')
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
    function toggleLocationField() {
        const type = document.getElementById('type');
        const locationField = document.getElementById('location-field');
        const locationInput = document.getElementById('location');
        
        if (type && locationField) {
            const selectedType = type.value;
            
            if (selectedType === 'offline' || selectedType === 'hybrid') {
                locationField.classList.remove('hidden');
                locationField.classList.add('block');
                if (locationInput) locationInput.required = true;
            } else {
                locationField.classList.remove('block');
                locationField.classList.add('hidden');
                if (locationInput) {
                    locationInput.required = false;
                }
            }
        }
    }

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        toggleLocationField();
    });

    // Image preview
    function previewImage(event) {
        const input = event.target;
        const preview = document.getElementById('image-preview');
        const previewImg = document.getElementById('preview-img');
        const fileName = document.getElementById('file-name');
        const fileSize = document.getElementById('file-size');
        
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const maxSize = 5 * 1024 * 1024; // 5MB
            
            // Size validation
            if (file.size > maxSize) {
                alert(`File terlalu besar (${(file.size/1024/1024).toFixed(2)}MB). Maksimal 5MB.`);
                input.value = '';
                return;
            }
            
            // Preview image
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                preview.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
            
            // File info
            fileName.textContent = file.name;
            fileSize.textContent = formatFileSize(file.size);
        }
    }

    function removeImage() {
        document.getElementById('poster').value = '';
        document.getElementById('image-preview').classList.add('hidden');
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(1)) + ' ' + sizes[i];
    }
</script>
@endsection