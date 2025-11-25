@extends('user.layouts.app')

@section('title', 'Daftar Lomba - siLomba')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Daftar Lomba Tersedia</h1>
        <p class="text-gray-600">Temukan lomba yang sesuai dengan minat dan kemampuan Anda</p>
    </div>

    <!-- Search & Filter -->
    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('user.competitions.index') }}" method="GET" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Search -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cari Lomba</label>
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Cari judul lomba..." 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Category Filter -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="category" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="all">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Submit -->
                <div class="flex items-end">
                    <button type="submit" 
                            class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-300">
                        <i class="fas fa-search mr-2"></i>Filter
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Competitions Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($competitions as $competition)
        <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
            <!-- Poster -->
            <img src="{{ $competition->poster ?: 'https://via.placeholder.com/400x200' }}" 
                 alt="{{ $competition->title }}" 
                 class="w-full h-48 object-cover">
            
            <div class="p-6">
                <!-- Category Badge -->
                <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 text-xs rounded-full mb-3">
                    {{ $competition->category->name }}
                </span>

                <!-- Title -->
                <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2">
                    {{ $competition->title }}
                </h3>

                <!-- Description -->
                <p class="text-gray-600 text-sm mb-4 line-clamp-2">
                    {{ Str::limit(strip_tags($competition->description), 100) }}
                </p>

                <!-- Info -->
                <div class="space-y-2 text-sm text-gray-500 mb-4">
                    <div class="flex justify-between">
                        <span>Pendaftaran:</span>
                        <span class="font-medium">{{ $competition->registration_end->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Peserta:</span>
                        <span class="font-medium">{{ $competition->registrations_count }} orang</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Biaya:</span>
                        <span class="font-medium {{ $competition->fee > 0 ? 'text-red-600' : 'text-green-600' }}">
                            {{ $competition->fee > 0 ? 'Rp ' . number_format($competition->fee, 0, ',', '.') : 'Gratis' }}
                        </span>
                    </div>
                </div>

                <!-- Organizer -->
                <div class="flex items-center justify-between text-xs text-gray-500 mb-4">
                    <span>Oleh: {{ $competition->mitra->organization ?: $competition->mitra->name }}</span>
                </div>

                <!-- Action Buttons -->
                <div class="flex space-x-2">
                    <a href="{{ route('competitions.show', $competition->slug) }}" 
                       class="flex-1 bg-blue-600 text-white text-center py-2 px-4 rounded-lg hover:bg-blue-700 transition duration-300 text-sm">
                        Lihat Detail
                    </a>
                    
                    @php
                        $isRegistered = auth()->user()->registrations()
                            ->where('competition_id', $competition->id)
                            ->exists();
                    @endphp

                    @if($isRegistered)
                        <span class="flex-1 bg-green-100 text-green-800 text-center py-2 px-4 rounded-lg text-sm">
                            Sudah Daftar
                        </span>
                    @else
                        <a href="{{ route('competitions.show', $competition->slug) }}#registration" 
                           class="flex-1 bg-green-600 text-white text-center py-2 px-4 rounded-lg hover:bg-green-700 transition duration-300 text-sm">
                            Daftar
                        </a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full text-center py-12">
            <i class="fas fa-trophy text-gray-400 text-4xl mb-4"></i>
            <p class="text-gray-500 text-lg">Belum ada lomba yang tersedia</p>
            <p class="text-gray-400">Coba gunakan filter yang berbeda</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($competitions->hasPages())
    <div class="bg-white rounded-lg shadow p-6">
        {{ $competitions->links() }}
    </div>
    @endif
</div>
@endsection