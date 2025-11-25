<!-- resources/views/user/dashboard/index.blade.php -->
@extends('user.layouts.app')

@section('title', 'Dashboard User')

@section('content')
<div class="space-y-6">
    <!-- Welcome Section -->
    <div class="bg-gradient-to-r from-purple-600 to-blue-600 rounded-lg shadow-lg text-white p-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold mb-2">Selamat datang, {{ auth()->user()->name }}! 🎉</h1>
                <p class="opacity-90">Siap mengikuti lomba dan raih kesempatan menang!</p>
            </div>
            <div class="text-right">
                <p class="text-3xl font-bold">{{ $registrations->count() }}</p>
                <p class="opacity-90">Total Pendaftaran</p>
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Registrations -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <i class="fas fa-clipboard-list text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Total Pendaftaran</p>
                    <h3 class="text-2xl font-bold">{{ $registrations->count() }}</h3>
                </div>
            </div>
        </div>

        <!-- Approved Registrations -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Disetujui</p>
                    <h3 class="text-2xl font-bold">{{ $registrations->where('status', 'approved')->count() }}</h3>
                </div>
            </div>
        </div>

        <!-- Pending Registrations -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-lg">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-500">Menunggu</p>
                    <h3 class="text-2xl font-bold">{{ $registrations->whereIn('status', ['pending', 'waiting_payment'])->count() }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <a href="{{ route('competitions.index') }}" 
               class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-center hover:bg-blue-100 transition duration-300">
                <i class="fas fa-search text-blue-600 text-2xl mb-2"></i>
                <p class="font-semibold text-blue-700">Cari Lomba</p>
                <p class="text-sm text-blue-600 mt-1">Temukan lomba yang sesuai minat Anda</p>
            </a>
            <a href="{{ route('user.profile.edit') }}" 
               class="bg-green-50 border border-green-200 rounded-lg p-4 text-center hover:bg-green-100 transition duration-300">
                <i class="fas fa-user-edit text-green-600 text-2xl mb-2"></i>
                <p class="font-semibold text-green-700">Edit Profile</p>
                <p class="text-sm text-green-600 mt-1">Perbarui informasi profile Anda</p>
            </a>
            <div class="bg-purple-50 border border-purple-200 rounded-lg p-4 text-center">
                <i class="fas fa-trophy text-purple-600 text-2xl mb-2"></i>
                <p class="font-semibold text-purple-700">Status Pendaftaran</p>
                <p class="text-sm text-purple-600 mt-1">Pantau progress pendaftaran lomba</p>
            </div>
        </div>
    </div>
    <!-- Quick Actions -->
<div class="bg-white rounded-lg shadow p-6">
    <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('competitions.index') }}" 
           class="bg-blue-50 border border-blue-200 rounded-lg p-4 text-center hover:bg-blue-100 transition duration-300">
            <i class="fas fa-search text-blue-600 text-2xl mb-2"></i>
            <p class="font-semibold text-blue-700">Cari Lomba</p>
            <p class="text-sm text-blue-600 mt-1">Temukan lomba yang sesuai minat Anda</p>
        </a>
        
        <!-- TAMBAH INI - Tombol Ajukan Mitra -->
        @if(!auth()->user()->hasPendingMitraRequest() && !auth()->user()->hasApprovedMitraRequest())
        <a href="{{ route('user.mitra-request.create') }}" 
           class="bg-purple-50 border border-purple-200 rounded-lg p-4 text-center hover:bg-purple-100 transition duration-300">
            <i class="fas fa-handshake text-purple-600 text-2xl mb-2"></i>
            <p class="font-semibold text-purple-700">Jadi Mitra</p>
            <p class="text-sm text-purple-600 mt-1">Ajukan diri untuk menjadi penyelenggara</p>
        </a>
        @else
        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 text-center">
            <i class="fas fa-clock text-gray-400 text-2xl mb-2"></i>
            <p class="font-semibold text-gray-700">Pengajuan Diproses</p>
            <p class="text-sm text-gray-600 mt-1">Menunggu persetujuan admin</p>
        </div>
        @endif

        <a href="{{ route('user.profile.edit') }}" 
           class="bg-green-50 border border-green-200 rounded-lg p-4 text-center hover:bg-green-100 transition duration-300">
            <i class="fas fa-user-edit text-green-600 text-2xl mb-2"></i>
            <p class="font-semibold text-green-700">Edit Profile</p>
            <p class="text-sm text-green-600 mt-1">Perbarui informasi profile Anda</p>
        </a>
    </div>
</div>

    <!-- Recent Registrations -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b flex justify-between items-center">
            <h3 class="text-lg font-semibold">Pendaftaran Terbaru</h3>
            <a href="{{ route('competitions.index') }}" class="text-blue-600 hover:text-blue-700 text-sm font-semibold">
                Cari Lomba Lainnya →
            </a>
        </div>
        <div class="p-6">
            @if($registrations->count() > 0)
            <div class="space-y-4">
                @foreach($registrations->take(5) as $registration)
                <div class="flex items-center justify-between p-4 border rounded-lg hover:bg-gray-50 transition duration-300">
                    <div class="flex items-center space-x-4">
                        <img src="{{ $registration->competition->poster ?: 'https://via.placeholder.com/50' }}" 
                             alt="{{ $registration->competition->title }}" 
                             class="w-12 h-12 rounded-lg object-cover">
                        <div>
                            <h4 class="font-semibold text-gray-900">{{ $registration->competition->title }}</h4>
                            <p class="text-sm text-gray-600">
                                {{ $registration->competition->category->name }} • 
                                {{ $registration->created_at->format('d M Y') }}
                            </p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'approved' => 'bg-green-100 text-green-800',
                                'rejected' => 'bg-red-100 text-red-800',
                                'waiting_payment' => 'bg-blue-100 text-blue-800'
                            ];
                            $statusText = [
                                'pending' => 'Menunggu',
                                'approved' => 'Disetujui',
                                'rejected' => 'Ditolak',
                                'waiting_payment' => 'Menunggu Pembayaran'
                            ];
                        @endphp
                        <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full {{ $statusColors[$registration->status] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ $statusText[$registration->status] ?? $registration->status }}
                        </span>
                        
                        @if($registration->status == 'pending' || $registration->status == 'waiting_payment')
                        <form action="{{ route('registrations.destroy', $registration->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="text-red-600 hover:text-red-800 text-sm"
                                    onclick="return confirm('Yakin ingin membatalkan pendaftaran?')">
                                <i class="fas fa-times"></i> Batalkan
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
            
            @if($registrations->count() > 5)
            <div class="text-center mt-6">
                <a href="{{ route('competitions.index') }}" 
                   class="text-blue-600 hover:text-blue-700 font-semibold">
                    Lihat semua pendaftaran →
                </a>
            </div>
            @endif
            
            @else
            <div class="text-center py-8">
                <i class="fas fa-clipboard-list text-gray-400 text-4xl mb-3"></i>
                <p class="text-gray-500 mb-4">Belum ada pendaftaran lomba</p>
                <a href="{{ route('competitions.index') }}" 
                   class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                    Cari Lomba Pertama
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- Recommended Competitions -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b">
            <h3 class="text-lg font-semibold">Lomba Rekomendasi</h3>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @php
                    $recommendedCompetitions = \App\Models\Competition::where('status', 'approved')
                        ->where('registration_end', '>=', now())
                        ->with('category', 'mitra')
                        ->inRandomOrder()
                        ->take(3)
                        ->get();
                @endphp
                
                @foreach($recommendedCompetitions as $competition)
                <div class="border rounded-lg overflow-hidden hover:shadow-md transition duration-300">
                    <img src="{{ $competition->poster ?: 'https://via.placeholder.com/400x200' }}" 
                         alt="{{ $competition->title }}" 
                         class="w-full h-32 object-cover">
                    <div class="p-4">
                        <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded mb-2">
                            {{ $competition->category->name }}
                        </span>
                        <h4 class="font-semibold text-gray-900 mb-2">{{ Str::limit($competition->title, 40) }}</h4>
                        <div class="flex items-center justify-between text-sm text-gray-600 mb-3">
                            <span>{{ $competition->registration_end->format('d M Y') }}</span>
                            <span>{{ $competition->registrations_count }} peserta</span>
                        </div>
                        <a href="{{ route('competitions.show', $competition->slug) }}" 
                           class="block w-full bg-blue-600 text-white text-center py-2 rounded hover:bg-blue-700 transition duration-300">
                            Lihat Detail
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            
            @if($recommendedCompetitions->isEmpty())
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-trophy text-2xl mb-2"></i>
                <p>Belum ada lomba yang tersedia</p>
            </div>
            @endif
        </div>
    </div>
    <!-- Available Competitions Section -->
<div class="bg-white rounded-lg shadow">
    <div class="px-6 py-4 border-b flex justify-between items-center">
        <h3 class="text-lg font-semibold">Lomba Tersedia</h3>
        <a href="{{ route('user.competitions.index') }}" class="text-blue-600 hover:text-blue-700 text-sm font-semibold">
            Lihat Semua Lomba →
        </a>
    </div>
    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($availableCompetitions as $competition)
            <div class="border rounded-lg overflow-hidden hover:shadow-md transition duration-300">
                <img src="{{ $competition->poster ?: 'https://via.placeholder.com/400x200' }}" 
                     alt="{{ $competition->title }}" 
                     class="w-full h-32 object-cover">
                <div class="p-4">
                    <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 text-xs rounded mb-2">
                        {{ $competition->category->name }}
                    </span>
                    <h4 class="font-semibold text-gray-900 mb-2">{{ Str::limit($competition->title, 40) }}</h4>
                    <div class="flex items-center justify-between text-sm text-gray-600 mb-3">
                        <span>{{ $competition->registration_end->format('d M Y') }}</span>
                        <span>{{ $competition->registrations_count }} peserta</span>
                    </div>
                    <a href="{{ route('competitions.show', $competition->slug) }}" 
                       class="block w-full bg-blue-600 text-white text-center py-2 rounded hover:bg-blue-700 transition duration-300 text-sm">
                        Lihat Detail
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        
        @if($availableCompetitions->isEmpty())
        <div class="text-center py-8 text-gray-500">
            <i class="fas fa-trophy text-2xl mb-2"></i>
            <p>Belum ada lomba yang tersedia saat ini</p>
        </div>
        @endif
    </div>
</div>
</div>
@endsection
