@extends('user.layouts.app')

@section('title', 'Edit Profile')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Edit Profile</h1>
        <p class="text-gray-600 mt-2">Kelola informasi akun Anda</p>
    </div>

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
                <div class="md:col-span-2">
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
                <div class="md:col-span-2">
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label>
                    <input type="text" 
                           name="phone" 
                           id="phone"
                           value="{{ old('phone', $user->phone) }}"
                           class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                           required>
                    @error('phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Current Role (Readonly) -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                    <div class="w-full border border-gray-300 rounded-lg px-4 py-2 bg-gray-50">
                        <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full 
                            {{ $user->role == 'admin' ? 'bg-red-100 text-red-800' : 
                               ($user->role == 'mitra' ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800') }}">
                            {{ ucfirst($user->role) }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-500 mt-1">Role tidak dapat diubah</p>
                </div>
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

    <!-- Account Info -->
    <div class="mt-6 bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">Informasi Akun</h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-600">Tanggal Bergabung</p>
                    <p class="font-medium text-gray-900">{{ $user->created_at->format('d M Y') }}</p>
                </div>
                <div>
                    <p class="text-gray-600">Status Verifikasi</p>
                    <p class="font-medium text-gray-900">
                        @if($user->is_verified)
                            <span class="text-green-600">✓ Terverifikasi</span>
                        @else
                            <span class="text-yellow-600">Belum Terverifikasi</span>
                        @endif
                    </p>
                </div>
                <div>
                    <p class="text-gray-600">Total Pendaftaran</p>
                    <p class="font-medium text-gray-900">{{ $user->registrations_count ?? 0 }} lomba</p>
                </div>
                <div>
                    <p class="text-gray-600">Terakhir Login</p>
                    <p class="font-medium text-gray-900">{{ $user->last_login_at ? $user->last_login_at->format('d M Y H:i') : 'Belum ada' }}</p>
                </div>
            </div>
        </div>
        <!-- Section Hapus Akun -->
<div class="bg-white p-6 rounded-lg shadow-md mt-6">
    <h3 class="text-lg font-semibold text-red-600 mb-4">Hapus Akun</h3>
    <p class="text-gray-600 mb-4">
        Setelah menghapus akun, semua data Anda akan dihapus secara permanen dan tidak dapat dikembalikan.
    </p>
    
    <form method="POST" action="{{ route('user.account.destroy') }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun? Tindakan ini tidak dapat dibatalkan!')">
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
        
        <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
            Hapus Akun Saya
        </button>
    </form>
</div>
<div class="bg-white p-6 rounded-lg shadow-md">
    <h3 class="text-lg font-semibold mb-4">Foto Profil</h3>
    
    <div class="flex items-center space-x-6">
        <!-- Current Avatar -->
        <div class="text-center">
            <div class="w-24 h-24 rounded-full overflow-hidden mx-auto mb-2 bg-gray-200 flex items-center justify-center">
                @if(auth()->user()->avatar)
                    <img src="{{ auth()->user()->getAvatarUrl() }}" alt="Avatar" class="w-full h-full object-cover">
                @else
                    <span class="text-2xl font-bold text-white" style="background-color: #{{ auth()->user()->generateAvatarColor() }}; width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                @endif
            </div>
            <p class="text-sm text-gray-600">Foto Profil Saat Ini</p>
        </div>

        <!-- Upload Form -->
        <div class="flex-1">
            <form action="{{ route('user.profile.upload-avatar') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div>
                    <label for="avatar" class="block text-sm font-medium text-gray-700">Ubah Foto Profil</label>
                    <input type="file" name="avatar" id="avatar" 
                           class="mt-1 block w-full text-sm text-gray-500
                                  file:mr-4 file:py-2 file:px-4
                                  file:rounded-full file:border-0
                                  file:text-sm file:font-semibold
                                  file:bg-blue-50 file:text-blue-700
                                  hover:file:bg-blue-100"
                           accept="image/*">
                    <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF. Maksimal: 2MB</p>
                </div>
                <button type="submit" class="mt-3 bg-blue-600 text-white px-4 py-2 rounded-md text-sm hover:bg-blue-700">
                    Upload Foto
                </button>
            </form>
            
            @if(auth()->user()->avatar)
            <form action="{{ route('user.profile.remove-avatar') }}" method="POST" class="mt-2">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 text-sm hover:text-red-800">
                    Hapus Foto Profil
                </button>
            </form>
            @endif
        </div>
    </div>
</div>
    </div>
</div>
@endsection