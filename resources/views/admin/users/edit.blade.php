<!-- resources/views/admin/users/edit.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Edit User')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b">
            <h3 class="text-lg font-semibold">Edit User</h3>
        </div>
        <div class="p-6">
            <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap *</label>
                        <input type="text" name="name" id="name" 
                               value="{{ old('name', $user->name) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               required>
                        @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                        <input type="email" name="email" id="email" 
                               value="{{ old('email', $user->email) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               required>
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Role -->
                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-2">Role *</label>
                        <select name="role" id="role" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                required>
                            <option value="">Pilih Role</option>
                            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="mitra" {{ old('role', $user->role) == 'mitra' ? 'selected' : '' }}>Mitra</option>
                            <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>User</option>
                        </select>
                        @error('role')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon *</label>
                        <input type="text" name="phone" id="phone" 
                               value="{{ old('phone', $user->phone) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               required>
                        @error('phone')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Organization (Conditional) -->
                    <div id="organization-field" class="{{ $user->role == 'mitra' ? '' : 'hidden' }}">
                        <label for="organization" class="block text-sm font-medium text-gray-700 mb-2">Organisasi *</label>
                        <input type="text" name="organization" id="organization" 
                               value="{{ old('organization', $user->organization) }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                               {{ $user->role == 'mitra' ? 'required' : '' }}>
                        @error('organization')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Verification Status (for Mitra) -->
                    <div id="verification-field" class="{{ $user->role == 'mitra' ? '' : 'hidden' }}">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status Verifikasi</label>
                        <div class="flex items-center">
                            <input type="checkbox" name="is_verified" id="is_verified" value="1"
                                   {{ old('is_verified', $user->is_verified) ? 'checked' : '' }}
                                   class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="is_verified" class="ml-2 text-sm text-gray-700">
                                Mitra Terverifikasi
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Current User Info -->
                <div class="mt-6 p-4 bg-gray-50 rounded-lg">
                    <h4 class="font-medium text-gray-700 mb-2">Informasi Saat Ini:</h4>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                        <div>
                            <span class="text-gray-500">Role:</span>
                            <span class="ml-2 font-medium 
                                {{ $user->role == 'admin' ? 'text-purple-600' : 
                                   ($user->role == 'mitra' ? 'text-blue-600' : 'text-gray-600') }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </div>
                        <div>
                            <span class="text-gray-500">Status:</span>
                            <span class="ml-2 font-medium {{ $user->is_verified ? 'text-green-600' : 'text-yellow-600' }}">
                                {{ $user->is_verified ? 'Terverifikasi' : 'Pending' }}
                            </span>
                        </div>
                        <div>
                            <span class="text-gray-500">Lomba Dibuat:</span>
                            <span class="ml-2 font-medium">{{ $user->competitions_count ?? 0 }}</span>
                        </div>
                        <div>
                            <span class="text-gray-500">Pendaftaran:</span>
                            <span class="ml-2 font-medium">{{ $user->registrations_count ?? 0 }}</span>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end space-x-4 mt-6 pt-6 border-t">
                    <a href="{{ route('admin.users.index') }}" 
                       class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Batal
                    </a>
                    <button type="submit" 
                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Update User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Toggle organization field based on role
    document.getElementById('role').addEventListener('change', function() {
        const organizationField = document.getElementById('organization-field');
        const verificationField = document.getElementById('verification-field');
        
        if (this.value === 'mitra') {
            organizationField.classList.remove('hidden');
            verificationField.classList.remove('hidden');
            organizationField.querySelector('input').required = true;
        } else {
            organizationField.classList.add('hidden');
            verificationField.classList.add('hidden');
            organizationField.querySelector('input').required = false;
        }
    });
</script>
@endsection