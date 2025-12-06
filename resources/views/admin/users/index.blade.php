@extends('admin.layouts.app')

@section('title', 'Manajemen User')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Daftar Pengguna</h2>
            <p class="text-gray-600 mt-1">Kelola semua pengguna sistem</p>
        </div>
        <a href="{{ route('admin.users.create') }}" 
           class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center transition duration-200">
            <i class="fas fa-plus mr-2"></i>
            Tambah User
        </a>
    </div>
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($users as $user)
                <tr class="hover:bg-gray-50 transition duration-150">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="relative">
                                <img src="{{ $user->avatar_url }}" 
                                     alt="{{ $user->name }}" 
                                     class="w-10 h-10 rounded-full object-cover border border-gray-200"
                                     onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=6b7280&color=fff&size=100'">
                                @if($user->is_verified)
                                <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 border-2 border-white rounded-full flex items-center justify-center">
                                    <i class="fas fa-check text-white text-xs"></i>
                                </div>
                                @endif
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                <div class="text-sm text-gray-500">ID: {{ $user->id }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $user->email }}</div>
                     @if($user->is_verified)
    <span class="text-xs text-green-600">
        <i class="fas fa-check-circle mr-1"></i>Terverifikasi
    </span>
@else
    <span class="text-xs text-yellow-600">
        <i class="fas fa-clock mr-1"></i>Belum terverifikasi
    </span>
@endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-3 py-1 text-xs font-semibold rounded-full 
                            {{ $user->role == 'admin' ? 'bg-red-100 text-red-800 border border-red-200' : 
                               ($user->role == 'mitra' ? 'bg-yellow-100 text-yellow-800 border border-yellow-200' : 
                               'bg-green-100 text-green-800 border border-green-200') }}">
                            <i class="fas 
                                {{ $user->role == 'admin' ? 'fa-crown mr-1' : 
                                   ($user->role == 'mitra' ? 'fa-user-tie mr-1' : 'fa-user mr-1') }}"></i>
                            {{ ucfirst($user->role) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center space-x-2">
                            <!-- Role Management Buttons -->
                            @if($user->role == 'user')
                                <form action="{{ route('admin.users.upgrade-mitra', $user->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="bg-green-500 hover:bg-green-600 text-white p-2 rounded transition duration-200"
                                            onclick="return confirm('Naikkan user ini menjadi Mitra?')" 
                                            title="Jadikan Mitra">
                                        <i class="fas fa-user-tie"></i>
                                    </button>
                                </form>
                                <form action="{{ route('admin.users.make-admin', $user->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="bg-purple-500 hover:bg-purple-600 text-white p-2 rounded transition duration-200"
                                            onclick="return confirm('Jadikan user ini sebagai Admin?')" 
                                            title="Jadikan Admin">
                                        <i class="fas fa-crown"></i>
                                    </button>
                                </form>
                            @endif

                            @if($user->role == 'mitra')
                                <form action="{{ route('admin.users.downgrade-user', $user->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="bg-yellow-500 hover:bg-yellow-600 text-white p-2 rounded transition duration-200"
                                            onclick="return confirm('Turunkan mitra ini menjadi User?')" 
                                            title="Turunkan ke User">
                                        <i class="fas fa-user"></i>
                                    </button>
                                </form>
                            @endif

                            @if($user->role == 'admin' && $user->id != auth()->id())
                                <form action="{{ route('admin.users.remove-admin', $user->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="bg-red-500 hover:bg-red-600 text-white p-2 rounded transition duration-200"
                                            onclick="return confirm('Turunkan admin ini menjadi User?')" 
                                            title="Hapus Role Admin">
                                        <i class="fas fa-user-minus"></i>
                                    </button>
                                </form>
                            @endif

                            <!-- Edit Button -->
                            <a href="{{ route('admin.users.edit', $user->id) }}" 
                               class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded transition duration-200"
                               title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>

                            <!-- Delete Button -->
                            @if($user->id != auth()->id() && $user->role != 'admin')
                                <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="bg-red-500 hover:bg-red-600 text-white p-2 rounded transition duration-200"
                                            onclick="return confirm('Hapus user ini?')" 
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@if($users->isEmpty())
<div class="bg-white rounded-lg shadow p-8 text-center">
    <i class="fas fa-users text-4xl text-gray-400 mb-4"></i>
    <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada pengguna</h3>
    <p class="text-gray-500 mb-4">Mulai dengan menambahkan pengguna pertama</p>
    <a href="{{ route('admin.users.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
        Tambah User Pertama
    </a>
</div>
@endif

<!-- Tambahkan script untuk confirm action -->
<script>
function confirmAction(message) {
    return confirm(message || 'Apakah Anda yakin?');
}
</script>
@endsection