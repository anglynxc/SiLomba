@extends('layouts.app')

@section('title', 'Daftar Lomba')

@section('content')
<div class="mb-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Daftar Lomba</h1>
            <p class="text-gray-600 mt-2">Temukan lomba yang sesuai dengan minat Anda</p>
        </div>
        
        <!-- Search and Filter -->
        <div class="flex items-center space-x-4">
            <form action="{{ route('competitions.index') }}" method="GET" class="flex items-center space-x-2">
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}"
                       placeholder="Cari lomba..."
                       class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>
    </div>
</div>

<!-- Filter Section -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <div class="flex flex-wrap gap-4 items-center">
        <span class="text-sm font-medium text-gray-700">Filter:</span>
        
        <!-- Category Filter -->
        <select name="category" onchange="window.location.href = this.value" class="border border-gray-300 rounded-lg px-3 py-2">
            <option value="{{ route('competitions.index', ['search' => request('search')]) }}">Semua Kategori</option>
            @foreach($categories as $category)
                <option value="{{ route('competitions.index', ['category' => $category->id, 'search' => request('search')]) }}"
                        {{ request('category') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        <!-- Status Filter -->
        <select name="status" onchange="window.location.href = this.value" class="border border-gray-300 rounded-lg px-3 py-2">
            <option value="{{ route('competitions.index', ['search' => request('search'), 'category' => request('category')]) }}">Semua Status</option>
            <option value="{{ route('competitions.index', ['status' => 'open', 'search' => request('search'), 'category' => request('category')]) }}"
                    {{ request('status') == 'open' ? 'selected' : '' }}>Pendaftaran Dibuka</option>
            <option value="{{ route('competitions.index', ['status' => 'upcoming', 'search' => request('search'), 'category' => request('category')]) }}"
                    {{ request('status') == 'upcoming' ? 'selected' : '' }}>Akan Datang</option>
        </select>

        <!-- Clear Filters -->
        @if(request()->hasAny(['search', 'category', 'status']))
            <a href="{{ route('competitions.index') }}" class="text-red-600 hover:text-red-800 text-sm font-medium">
                Hapus Filter
            </a>
        @endif
    </div>
</div>

<!-- Competitions Grid -->
@if($competitions->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($competitions as $competition)
        <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition duration-200">
            <!-- Competition Image/Header -->
            <div class="h-40 bg-gradient-to-r from-blue-500 to-purple-600 relative">
                @if($competition->registration_end < now())
                    <div class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded text-xs font-medium">
                        Ditutup
                    </div>
                @elseif($competition->registration_start > now())
                    <div class="absolute top-2 right-2 bg-yellow-500 text-white px-2 py-1 rounded text-xs font-medium">
                        Akan Datang
                    </div>
                @else
                    <div class="absolute top-2 right-2 bg-green-500 text-white px-2 py-1 rounded text-xs font-medium">
                        Dibuka
                    </div>
                @endif
            </div>

            <!-- Competition Content -->
            <div class="p-4">
                <!-- Category -->
                <div class="mb-2">
                    <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">
                        {{ $competition->category->name ?? 'Umum' }}
                    </span>
                </div>

                <!-- Title -->
                <h3 class="font-semibold text-gray-900 mb-2 line-clamp-2">{{ $competition->title }}</h3>
                
                <!-- Description -->
                <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ Str::limit($competition->description, 100) }}</p>

                <!-- Organizer -->
                <div class="flex items-center text-sm text-gray-500 mb-3">
                    <i class="fas fa-building mr-1"></i>
                    {{ $competition->mitra->organization ?? 'Unknown' }}
                </div>

                <!-- Dates -->
                <div class="space-y-1 text-xs text-gray-500 mb-4">
                    <div class="flex justify-between">
                        <span>Pendaftaran:</span>
                        <span>{{ $competition->registration_start->format('d M') }} - {{ $competition->registration_end->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Peserta:</span>
                        <span>{{ $competition->registrations_count }} orang</span>
                    </div>
                </div>

                <!-- Action Button -->
                <a href="{{ route('competitions.show', $competition->slug) }}" 
                   class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded text-center block transition duration-200">
                    @if($competition->registration_end < now())
                        Lihat Detail
                    @elseif($competition->registration_start > now())
                        Lihat Detail
                    @else
                        Daftar Sekarang
                    @endif
                </a>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $competitions->links() }}
    </div>
@else
    <div class="bg-white rounded-lg shadow p-8 text-center">
        <i class="fas fa-trophy text-4xl text-gray-400 mb-4"></i>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada lomba ditemukan</h3>
        <p class="text-gray-500 mb-4">Coba ubah kata kunci pencarian atau filter</p>
        <a href="{{ route('competitions.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
            Tampilkan Semua Lomba
        </a>
    </div>
@endif
@endsection