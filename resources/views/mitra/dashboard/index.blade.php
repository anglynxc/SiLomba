<!-- resources/views/mitra/dashboard/index.blade.php -->
@extends('mitra.layouts.app')

@section('title', 'Dashboard Mitra')

@section('content')
<div class="space-y-6">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Competitions -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <i class="fas fa-trophy text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Lomba</p>
                    <h3 class="text-2xl font-bold">{{ $stats['totalCompetitions'] }}</h3>
                </div>
            </div>
            <div class="mt-4 text-sm text-gray-500">
                {{ $stats['activeCompetitions'] }} lomba aktif
            </div>
        </div>

        <!-- Total Registrations -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <i class="fas fa-users text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Pendaftaran</p>
                    <h3 class="text-2xl font-bold">{{ $stats['totalRegistrations'] }}</h3>
                </div>
            </div>
            <div class="mt-4 text-sm text-gray-500">
                {{ $stats['pendingRegistrations'] }} menunggu konfirmasi
            </div>
        </div>

        <!-- Pending Registrations -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-lg">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Pending Approval</p>
                    <h3 class="text-2xl font-bold">{{ $stats['pendingRegistrations'] }}</h3>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('mitra.registrations.index') }}" 
                   class="text-yellow-600 hover:text-yellow-700 text-sm font-semibold">
                    Lihat pendaftaran →
                </a>
            </div>
        </div>

        <!-- Active Competitions -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <i class="fas fa-play-circle text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Lomba Aktif</p>
                    <h3 class="text-2xl font-bold">{{ $stats['activeCompetitions'] }}</h3>
                </div>
            </div>
            <div class="mt-4">
                <a href="{{ route('mitra.competitions.index') }}" 
                   class="text-purple-600 hover:text-purple-700 text-sm font-semibold">
                    Kelola lomba →
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('mitra.competitions.create') }}" 
               class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-center hover:bg-blue-100 transition duration-300">
                <i class="fas fa-plus-circle text-blue-600 text-2xl mb-2"></i>
                <p class="font-semibold text-blue-700">Buat Lomba Baru</p>
                <p class="text-sm text-blue-600 mt-1">Tambahkan lomba baru ke platform</p>
            </a>
            <a href="{{ route('mitra.registrations.index') }}" 
               class="bg-green-50 border border-green-200 rounded-lg p-4 text-center hover:bg-green-100 transition duration-300">
                <i class="fas fa-clipboard-check text-green-600 text-2xl mb-2"></i>
                <p class="font-semibold text-green-700">Kelola Pendaftaran</p>
                <p class="text-sm text-green-600 mt-1">Approve atau tolak pendaftaran</p>
            </a>
            <a href="{{ route('mitra.competitions.index') }}" 
               class="bg-purple-50 border border-purple-200 rounded-lg p-4 text-center hover:bg-purple-100 transition duration-300">
                <i class="fas fa-edit text-purple-600 text-2xl mb-2"></i>
                <p class="font-semibold text-purple-700">Edit Lomba</p>
                <p class="text-sm text-purple-600 mt-1">Kelola lomba yang sudah dibuat</p>
            </a>
        </div>
    </div>

    <!-- Recent Competitions -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b flex justify-between items-center">
            <h3 class="text-lg font-semibold">Lomba Terbaru</h3>
            <a href="{{ route('mitra.competitions.index') }}" class="text-blue-600 hover:text-blue-700 text-sm font-semibold">
                Lihat semua →
            </a>
        </div>
        <div class="p-6">
            @if($recentCompetitions->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($recentCompetitions as $competition)
                <div class="border rounded-lg p-4 hover:shadow-md transition duration-300">
                    <div class="flex items-start justify-between mb-3">
                        <h4 class="font-semibold text-gray-900">{{ Str::limit($competition->title, 30) }}</h4>
                        <span class="inline-block px-2 py-1 text-xs rounded 
                            {{ $competition->status == 'approved' ? 'bg-green-100 text-green-800' : 
                               ($competition->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                            {{ ucfirst($competition->status) }}
                        </span>
                    </div>
                    
                    <div class="space-y-2 text-sm text-gray-600 mb-4">
                        <div class="flex items-center">
                            <i class="fas fa-calendar mr-2 w-4"></i>
                            <span>{{ $competition->registration_end->format('d M Y') }}</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-users mr-2 w-4"></i>
                            <!-- PERBAIKAN: ganti current_participants dengan participants_count -->
                            <span>{{ $competition->participants_count }} peserta</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-tag mr-2 w-4"></i>
                            <span class="{{ $competition->fee > 0 ? 'text-red-600' : 'text-green-600' }}">
                                {{ $competition->fee > 0 ? 'Rp ' . number_format($competition->fee, 0, ',', '.') : 'Gratis' }}
                            </span>
                        </div>
                    </div>
                    
                    <div class="flex space-x-2">
                        <a href="{{ route('mitra.competitions.edit', $competition->id) }}" 
                           class="flex-1 bg-blue-600 text-white text-center py-2 rounded text-sm hover:bg-blue-700">
                            Edit
                        </a>
                        <a href="{{ route('mitra.registrations.by-competition', $competition->id) }}" 
                           class="flex-1 bg-green-600 text-white text-center py-2 rounded text-sm hover:bg-green-700">
                            Peserta
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-8">
                <i class="fas fa-trophy text-gray-400 text-4xl mb-3"></i>
                <p class="text-gray-500 mb-4">Belum ada lomba yang dibuat</p>
                <a href="{{ route('mitra.competitions.create') }}" 
                   class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Buat Lomba Pertama
                </a>
            </div>
            @endif
            <!-- Section Hapus Akun Mitra -->
<div class="bg-white p-6 rounded-lg shadow-md mt-6">
    <h3 class="text-lg font-semibold text-red-600 mb-4">Hapus Akun Mitra</h3>
    <p class="text-gray-600 mb-4">
        Perhatian: Jika masih memiliki lomba aktif, akun tidak dapat dihapus. 
        Setelah menghapus akun, semua data lomba dan registrasi akan dihapus permanen.
    </p>
    
    <form method="POST" action="{{ route('mitra.account.destroy') }}" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun mitra? Tindakan ini tidak dapat dibatalkan!')">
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
            Hapus Akun Mitra
        </button>
    </form>
</div>
        </div>
    </div>
</div>
@endsection