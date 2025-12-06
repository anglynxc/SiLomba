@extends('layouts.user')
@section('title', 'Edit Profile')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Edit Profile</h1>
        <p class="text-gray-600 mt-2">Kelola informasi akun Anda</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Avatar & Basic Info -->
        <div class="lg:col-span-1">
            <!-- Avatar Section -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4">Foto Profil</h3>
                
                <!-- Current Avatar Display -->
                <div class="text-center mb-6">
                    <div class="relative w-32 h-32 rounded-full overflow-hidden mx-auto mb-4 border-4 border-white shadow-lg">
                        <img src="{{ $user->avatar_url }}" 
                             alt="{{ $user->name }}"
                             id="avatar-preview"
                             class="w-full h-full object-cover"
                             onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($user->getInitials()) }}&background={{ $user->generateAvatarColor() }}&color=fff&size=200'">
                        
                        <!-- Loading overlay -->
                        <div id="avatar-loading" class="hidden absolute inset-0 bg-gray-800 bg-opacity-50 rounded-full flex items-center justify-center">
                            <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-white"></div>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600">Foto Profil Saat Ini</p>
                </div>

                <!-- Upload Form -->
                <form id="avatar-form">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Upload Foto Baru
                        </label>
                        <div class="flex flex-col space-y-2">
                            <input type="file" 
                                   name="avatar" 
                                   id="avatar" 
                                   accept=".jpg,.jpeg,.png,.gif,image/*"
                                   class="hidden">
                            
                            <button type="button" 
                                    id="choose-file-btn"
                                    class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition duration-200">
                                <i class="fas fa-upload mr-2"></i>Pilih File
                            </button>
                            
                            <span id="file-name" class="text-sm text-gray-600 text-center">Belum ada file dipilih</span>
                        </div>
                        
                        <p class="text-xs text-gray-500 mt-2">Format: JPG, PNG, GIF. Maksimal: 2MB</p>
                        <div id="avatar-error" class="text-red-500 text-sm mt-1 hidden"></div>
                    </div>
                    
                    <div class="flex flex-col space-y-2">
                     <button type="button" 
        id="submit-avatar-btn"
        class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm transition duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
        disabled>
    <i class="fas fa-save mr-2"></i>Simpan Foto
</button>
                        
                        @if($user->avatar)
                        <button type="button"
                                onclick="removeAvatar()"
                                class="w-full bg-red-100 hover:bg-red-200 text-red-700 px-4 py-2 rounded-lg text-sm transition duration-200">
                            <i class="fas fa-trash mr-2"></i>Hapus Foto
                        </button>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Account Info -->
            <div class="bg-white rounded-lg shadow p-6 mt-6">
                <h3 class="text-lg font-semibold mb-4">Informasi Akun</h3>
                <div class="space-y-3 text-sm">
                    <div>
                        <p class="text-gray-600">Tanggal Bergabung</p>
                        <p class="font-medium text-gray-900">{{ $user->created_at->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Status Verifikasi</p>
                        <p class="font-medium">
                            @if($user->is_verified)
                                <span class="text-green-600"><i class="fas fa-check-circle mr-1"></i>Terverifikasi</span>
                            @else
                                <span class="text-yellow-600"><i class="fas fa-clock mr-1"></i>Belum Terverifikasi</span>
                            @endif
                        </p>
                    </div>
                    <div>
                        <p class="text-gray-600">Role</p>
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                            {{ $user->role == 'admin' ? 'bg-red-100 text-red-800' : 
                               ($user->role == 'mitra' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>
                    <div>
                        <p class="text-gray-600">Total Pendaftaran</p>
                        <p class="font-medium text-gray-900">{{ $user->registrations_count ?? 0 }} lomba</p>
                    </div>
                    <div>
                        <p class="text-gray-600">Terakhir Login</p>
                        <p class="font-medium text-gray-900">
                            {{ $user->last_login_at ? $user->last_login_at->format('d M Y H:i') : 'Belum ada' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Profile Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-800">Informasi Pribadi</h2>
                </div>
                
                <form action="{{ route('user.profile.update') }}" method="POST" class="p-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <div class="md:col-span-2">
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                            <input type="text" 
                                   name="name" 
                                   id="name"
                                   value="{{ old('name', $user->name) }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   required>
                            @error('name')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                            <input type="email" 
                                   name="email" 
                                   id="email"
                                   value="{{ old('email', $user->email) }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   required>
                            @error('email')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label>
                            <input type="text" 
                                   name="phone" 
                                   id="phone"
                                   value="{{ old('phone', $user->phone) }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('phone')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Bio -->
                        <div class="md:col-span-2">
                            <label for="bio" class="block text-sm font-medium text-gray-700 mb-2">Bio</label>
                            <textarea name="bio" 
                                      id="bio" 
                                      rows="3"
                                      class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ old('bio', $user->bio) }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">Deskripsikan diri Anda secara singkat</p>
                            @error('bio')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Organization (only for mitra) -->
                        @if($user->role == 'mitra')
                        <div class="md:col-span-2">
                            <label for="organization" class="block text-sm font-medium text-gray-700 mb-2">Organisasi</label>
                            <input type="text" 
                                   name="organization" 
                                   id="organization"
                                   value="{{ old('organization', $user->organization) }}"
                                   class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('organization')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        @endif
                    </div>

                    <!-- Password Section -->
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Ubah Password</h3>
                        
                        <div class="space-y-4">
                            <!-- Current Password -->
                            <div>
                                <label for="current_password" class="block text-sm font-medium text-gray-700 mb-2">Password Saat Ini</label>
                                <input type="password" 
                                       name="current_password" 
                                       id="current_password"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                @error('current_password')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- New Password -->
                            <div>
                                <label for="new_password" class="block text-sm font-medium text-gray-700 mb-2">Password Baru</label>
                                <input type="password" 
                                       name="new_password" 
                                       id="new_password"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                @error('new_password')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                            </div>

                            <!-- Confirm New Password -->
                            <div>
                                <label for="new_password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password Baru</label>
                                <input type="password" 
                                       name="new_password_confirmation" 
                                       id="new_password_confirmation"
                                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex justify-end space-x-4 mt-8">
                        <a href="{{ route('user.dashboard') }}" 
                           class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition duration-200">
                            Batal
                        </a>
                        <button type="submit" 
                                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition duration-200">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Delete Account Section -->
            <div class="bg-white rounded-lg shadow p-6 mt-6">
                <h3 class="text-lg font-semibold text-red-600 mb-4">Hapus Akun</h3>
                <p class="text-gray-600 mb-4">
                    Setelah menghapus akun, semua data Anda akan dihapus secara permanen dan tidak dapat dikembalikan.
                </p>
                
                <form method="POST" action="{{ route('user.account.destroy') }}" id="delete-account-form">
                    @csrf
                    @method('DELETE')
                    
                    <div class="mb-4">
                        <label for="password" class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
                        <input type="password" name="password" id="password" required 
                               class="mt-1 block w-full border border-gray-300 rounded-md p-2">
                        @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    
                    <button type="button" 
                            onclick="confirmAccountDelete()"
                            class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
                        Hapus Akun Saya
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- GANTI SEMUA KODE SCRIPT INI -->
<script>
// ========== AVATAR UPLOAD SYSTEM ==========
console.log('=== AVATAR UPLOAD SYSTEM INITIALIZED ===');

// Global variables
let selectedFile = null;

// Get CSRF Token
function getCsrfToken() {
    // Dari meta tag
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    
    if (token) {
        console.log('CSRF Token found:', token.substring(0, 20) + '...');
        return token;
    }
    
    console.error('❌ CSRF Token tidak ditemukan!');
    return '';
}

const csrfToken = getCsrfToken();

// ========== EVENT LISTENERS ==========

// 1. Tombol "Pilih File"
const chooseFileBtn = document.getElementById('choose-file-btn');
if (chooseFileBtn) {
    chooseFileBtn.addEventListener('click', function(e) {
        console.log('🔘 Tombol "Pilih File" diklik');
        e.preventDefault();
        e.stopPropagation();
        
        const fileInput = document.getElementById('avatar');
        if (fileInput) {
            fileInput.click();
        }
    });
}

// 2. Input file berubah
const fileInput = document.getElementById('avatar');
if (fileInput) {
    fileInput.addEventListener('change', function(e) {
        console.log('📁 File input berubah');
        
        if (e.target.files && e.target.files[0]) {
            const file = e.target.files[0];
            console.log('✅ File dipilih:', {
                name: file.name,
                type: file.type,
                size: (file.size / 1024).toFixed(2) + ' KB'
            });
            handleFileSelect(file);
        } else {
            console.log('ℹ️ Tidak ada file yang dipilih');
            selectedFile = null;
            resetSubmitButton();
        }
    });
}

// 3. Tombol "Simpan Foto"
const submitBtn = document.getElementById('submit-avatar-btn');
if (submitBtn) {
    submitBtn.addEventListener('click', function(e) {
        console.log('💾 Tombol "Simpan Foto" diklik');
        e.preventDefault();
        e.stopPropagation();
        
        uploadAvatar();
    });
}

// ========== CORE FUNCTIONS ==========

function handleFileSelect(file) {
    console.log('🔄 Memproses file...');
    
    // Validasi tipe file
    const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
    const maxSize = 2 * 1024 * 1024; // 2MB
    
    // Validasi tipe
    const fileType = file.type.toLowerCase();
    if (!validTypes.includes(fileType)) {
        showError('❌ Format file tidak didukung. Gunakan JPG, PNG, atau GIF.');
        resetFileInput();
        return;
    }
    
    // Validasi ukuran
    if (file.size > maxSize) {
        showError('❌ Ukuran file terlalu besar. Maksimal 2MB.');
        resetFileInput();
        return;
    }
    
    // Preview file dengan FileReader
    const reader = new FileReader();
    
    reader.onload = function(e) {
        console.log('✅ FileReader selesai');
        
        // Update preview gambar
        const preview = document.getElementById('avatar-preview');
        if (preview) {
            preview.src = e.target.result;
        }
        
        // Update nama file
        const fileName = document.getElementById('file-name');
        if (fileName) {
            fileName.textContent = file.name;
            fileName.classList.remove('text-gray-600');
            fileName.classList.add('text-green-600', 'font-medium');
        }
        
        // Simpan file ke variable global
        selectedFile = file;
        
        // Aktifkan tombol Simpan
        activateSubmitButton();
        
        // Sembunyikan error jika ada
        hideError();
    };
    
    reader.onerror = function(e) {
        console.error('❌ FileReader error:', e);
        showError('❌ Gagal membaca file. Coba file lain.');
        resetFileInput();
    };
    
    reader.readAsDataURL(file);
}

function uploadAvatar() {
    console.log('🚀 Memulai upload avatar...');
    
    // Validasi 1: File harus ada
    if (!selectedFile) {
        showError('❌ Silakan pilih file foto terlebih dahulu.');
        return;
    }
    
    // Validasi 2: CSRF Token harus ada
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    if (!token) {
        showError('❌ Session expired. Please refresh the page.');
        return;
    }
    
    // Validasi 3: File size (double check)
    const maxSize = 2 * 1024 * 1024;
    if (selectedFile.size > maxSize) {
        showError('❌ Ukuran file terlalu besar. Maksimal 2MB.');
        return;
    }
    
    // Buat FormData
    const formData = new FormData();
    formData.append('avatar', selectedFile);
    formData.append('_token', token);
    
    console.log('📤 Mengirim request ke server...');
    
    // Tampilkan loading state
    showLoading();
    
    // Kirim request ke server
    fetch('{{ route("user.profile.upload-avatar") }}', {
        method: 'POST',
        body: formData,
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': token
        }
    })
    .then(response => {
        console.log('📥 Response received:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('✅ Response data:', data);
        
        if (data.success) {
            // Success message
            showToast('success', data.message || '✅ Foto berhasil diupload!');
            
            // Update preview jika ada URL baru
            if (data.avatar_url) {
                const preview = document.getElementById('avatar-preview');
                if (preview) {
                    preview.src = data.avatar_url + '?t=' + Date.now();
                }
            }
            
            // Reset form
            resetAvatarForm();
            
            // Refresh halaman setelah 2 detik
            setTimeout(() => {
                console.log('🔄 Refreshing page...');
                window.location.reload();
            }, 2000);
            
        } else {
            // Server returned success: false
            throw new Error(data.message || 'Upload gagal');
        }
    })
    .catch(error => {
        console.error('❌ Upload error:', error);
        
        // Tampilkan error message
        let errorMessage = error.message;
        
        if (errorMessage.includes('NetworkError') || errorMessage.includes('Failed to fetch')) {
            errorMessage = 'Koneksi internet bermasalah. Cek koneksi Anda.';
        }
        
        showError('❌ ' + errorMessage);
        
        // Sembunyikan loading
        hideLoading();
    });
}

// ========== HELPER FUNCTIONS ==========

function showLoading() {
    const loadingEl = document.getElementById('avatar-loading');
    if (loadingEl) {
        loadingEl.classList.remove('hidden');
    }
    
    const submitBtn = document.getElementById('submit-avatar-btn');
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';
        submitBtn.classList.remove('bg-green-600', 'hover:bg-green-700');
        submitBtn.classList.add('bg-gray-400', 'cursor-not-allowed');
    }
}

function hideLoading() {
    const loadingEl = document.getElementById('avatar-loading');
    if (loadingEl) {
        loadingEl.classList.add('hidden');
    }
    
    // Reset tombol ke state semula
    if (selectedFile) {
        activateSubmitButton();
    } else {
        resetSubmitButton();
    }
}

function activateSubmitButton() {
    const submitBtn = document.getElementById('submit-avatar-btn');
    if (submitBtn) {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Simpan Foto';
        submitBtn.classList.remove('bg-gray-400', 'cursor-not-allowed');
        submitBtn.classList.add('bg-green-600', 'hover:bg-green-700', 'cursor-pointer');
    }
}

function resetSubmitButton() {
    const submitBtn = document.getElementById('submit-avatar-btn');
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Simpan Foto';
        submitBtn.classList.remove('bg-green-600', 'hover:bg-green-700', 'cursor-pointer');
        submitBtn.classList.add('bg-gray-400', 'cursor-not-allowed');
    }
}

function resetFileInput() {
    const fileInput = document.getElementById('avatar');
    if (fileInput) {
        fileInput.value = '';
    }
    
    selectedFile = null;
    resetSubmitButton();
    
    const fileName = document.getElementById('file-name');
    if (fileName) {
        fileName.textContent = 'Belum ada file dipilih';
        fileName.classList.remove('text-green-600', 'font-medium');
        fileName.classList.add('text-gray-600');
    }
}

function resetAvatarForm() {
    resetFileInput();
    hideError();
}

function showError(message) {
    console.error('Error:', message);
    
    // Tampilkan di error element
    const errorEl = document.getElementById('avatar-error');
    if (errorEl) {
        errorEl.textContent = message;
        errorEl.classList.remove('hidden');
        errorEl.classList.add('block');
        
        // Auto hide setelah 5 detik
        setTimeout(() => {
            errorEl.classList.add('hidden');
            errorEl.classList.remove('block');
        }, 5000);
    }
}

function hideError() {
    const errorEl = document.getElementById('avatar-error');
    if (errorEl) {
        errorEl.classList.add('hidden');
        errorEl.classList.remove('block');
        errorEl.textContent = '';
    }
}

function showToast(type, message) {
    // Remove existing toasts
    const existingToasts = document.querySelectorAll('.custom-toast');
    existingToasts.forEach(toast => toast.remove());
    
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `custom-toast fixed top-4 right-4 px-6 py-4 rounded-lg shadow-xl z-[9999] transition-all duration-300 transform translate-x-full flex items-center ${
        type === 'success' 
            ? 'bg-gradient-to-r from-green-500 to-emerald-600 text-white' 
            : 'bg-gradient-to-r from-red-500 to-rose-600 text-white'
    }`;
    
    // Icon berdasarkan type
    const icon = type === 'success' 
        ? '<i class="fas fa-check-circle text-xl mr-3"></i>' 
        : '<i class="fas fa-exclamation-circle text-xl mr-3"></i>';
    
    toast.innerHTML = `
        ${icon}
        <span class="font-medium">${message}</span>
    `;
    
    // Add to body
    document.body.appendChild(toast);
    
    // Animate in
    setTimeout(() => {
        toast.classList.remove('translate-x-full');
        toast.classList.add('translate-x-0');
    }, 10);
    
    // Remove after 3 seconds
    setTimeout(() => {
        toast.classList.remove('translate-x-0');
        toast.classList.add('translate-x-full');
        setTimeout(() => {
            if (toast.parentNode) {
                toast.parentNode.removeChild(toast);
            }
        }, 300);
    }, 3000);
}

// ========== REMOVE AVATAR FUNCTION ==========

function removeAvatar() {
    if (!confirm('Apakah Anda yakin ingin menghapus foto profil?\nFoto akan diganti dengan avatar default.')) {
        return;
    }
    
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    if (!token) {
        showError('❌ CSRF Token tidak ditemukan');
        return;
    }
    
    // Tampilkan loading
    const deleteBtn = document.querySelector('button[onclick="removeAvatar()"]');
    const originalText = deleteBtn.innerHTML;
    deleteBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menghapus...';
    deleteBtn.disabled = true;
    
    fetch('{{ route("user.profile.remove-avatar") }}', {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': token,
            'Accept': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('success', data.message || '✅ Foto berhasil dihapus!');
            setTimeout(() => {
                window.location.reload();
            }, 1500);
        } else {
            throw new Error(data.message || 'Gagal menghapus foto');
        }
    })
    .catch(error => {
        console.error('❌ Delete error:', error);
        showError('❌ ' + error.message);
        deleteBtn.innerHTML = originalText;
        deleteBtn.disabled = false;
    });
}

// ========== ACCOUNT DELETE FUNCTION ==========

function confirmAccountDelete() {
    if (confirm('⚠️  PERINGATAN!\n\nApakah Anda yakin ingin menghapus akun?\nSemua data Anda akan dihapus permanen dan tidak dapat dikembalikan.\n\nTindakan ini tidak dapat dibatalkan!')) {
        document.getElementById('delete-account-form').submit();
    }
}

// ========== INITIALIZATION ==========

// Initialize on DOM ready
document.addEventListener('DOMContentLoaded', function() {
    console.log('📄 DOM fully loaded');
    
    // Reset tombol saat pertama load
    resetSubmitButton();
    
    console.log('🎯 Avatar upload system READY!');
    console.log('=================================');
});
</script>

<style>
/* Toast animations */
.custom-toast {
    animation: slideInRight 0.3s ease-out;
    min-width: 300px;
    max-width: 400px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    border-left: 4px solid;
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

/* Loading animation */
#avatar-loading {
    transition: all 0.3s ease;
    backdrop-filter: blur(2px);
}

/* Button states */
#submit-avatar-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed !important;
}

#submit-avatar-btn:not(:disabled):hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

/* File name transition */
#file-name {
    transition: all 0.3s ease;
}

/* Error message styling */
#avatar-error {
    transition: all 0.3s ease;
    background: linear-gradient(to right, #fef2f2, #fff);
    border-left: 4px solid #ef4444;
    padding: 0.75rem 1rem;
    border-radius: 0.375rem;
    margin-top: 0.5rem;
}
</style>
@endsection