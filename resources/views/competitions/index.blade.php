@extends('layouts.app')

@section('title', 'Daftar Lomba')

@section('content')
<div class="mb-8">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Daftar Lomba</h1>
            <p class="text-gray-600 mt-2">Temukan lomba yang sesuai dengan minat Anda</p>
        </div>
        
        <!-- Search Form -->
<form action="{{ route('public.competitions.index') }}" method="GET" class="flex items-center space-x-2">            <input type="text" 
                   name="search" 
                   value="{{ request('search') }}"
                   placeholder="Cari lomba..."
                   class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-64">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>
</div>

<!-- Filter Section -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
<form action="{{ route('public.competitions.index') }}" method="GET" class="flex items-center space-x-2">
            @if(request('search'))
            <input type="hidden" name="search" value="{{ request('search') }}">
        @endif
        
        <div class="flex-1 grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Category Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                <select name="category" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <option value="all" {{ request('category') == 'all' || !request('category') ? 'selected' : '' }}>Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Status Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <option value="all" {{ request('status') == 'all' || !request('status') ? 'selected' : '' }}>Semua Status</option>
                    <option value="open" {{ request('status') == 'open' ? 'selected' : '' }}>Pendaftaran Dibuka</option>
                    <option value="upcoming" {{ request('status') == 'upcoming' ? 'selected' : '' }}>Akan Datang</option>
                    <option value="ongoing" {{ request('status') == 'ongoing' ? 'selected' : '' }}>Sedang Berlangsung</option>
                    <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Sudah Ditutup</option>
                    <option value="ended" {{ request('status') == 'ended' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <!-- Type Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tipe</label>
                <select name="type" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <option value="all" {{ request('type') == 'all' || !request('type') ? 'selected' : '' }}>Semua Tipe</option>
                    <option value="online" {{ request('type') == 'online' ? 'selected' : '' }}>Online</option>
                    <option value="offline" {{ request('type') == 'offline' ? 'selected' : '' }}>Offline</option>
                    <option value="hybrid" {{ request('type') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                </select>
            </div>

            <!-- Fee Filter -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Biaya</label>
                <select name="fee" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <option value="all" {{ request('fee') == 'all' || !request('fee') ? 'selected' : '' }}>Semua</option>
                    <option value="free" {{ request('fee') == 'free' ? 'selected' : '' }}>Gratis</option>
                    <option value="paid" {{ request('fee') == 'paid' ? 'selected' : '' }}>Berbayar</option>
                </select>
            </div>
        </div>

        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                <i class="fas fa-filter mr-2"></i>Terapkan Filter
            </button>
            @if(request()->anyFilled(['search', 'category', 'status', 'type', 'fee']))
                <a href="{{ route('public.competitions.index') }}" 
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                    <i class="fas fa-times mr-2"></i>Reset
                </a>
            @endif
        </div>
    </form>
</div>

<!-- Active Filters Badges -->
@if(request()->anyFilled(['category', 'status', 'type', 'fee']))
<div class="mb-6 flex flex-wrap gap-2">
    <span class="text-sm font-medium text-gray-700">Filter Aktif:</span>
    
    @if(request('category') && request('category') != 'all')
        @php $cat = $categories->find(request('category')); @endphp
        @if($cat)
        <span class="bg-blue-100 text-blue-800 text-sm px-3 py-1 rounded-full flex items-center">
            Kategori: {{ $cat->name }}
            <a href="{{ route('public.competitions.index', array_merge(request()->except('category'), ['category' => 'all'])) }}" 
               class="ml-2 text-blue-600 hover:text-blue-800">
                <i class="fas fa-times"></i>
            </a>
        </span>
        @endif
    @endif

    @if(request('status') && request('status') != 'all')
        @php
            $statusLabels = [
                'open' => 'Pendaftaran Dibuka',
                'upcoming' => 'Akan Datang',
                'ongoing' => 'Sedang Berlangsung',
                'closed' => 'Sudah Ditutup',
                'ended' => 'Selesai'
            ];
        @endphp
        <span class="bg-green-100 text-green-800 text-sm px-3 py-1 rounded-full flex items-center">
            Status: {{ $statusLabels[request('status')] ?? request('status') }}
            <a href="{{ route('public.competitions.index', array_merge(request()->except('status'), ['status' => 'all'])) }}" 
               class="ml-2 text-green-600 hover:text-green-800">
                <i class="fas fa-times"></i>
            </a>
        </span>
    @endif

    @if(request('type') && request('type') != 'all')
        <span class="bg-purple-100 text-purple-800 text-sm px-3 py-1 rounded-full flex items-center">
            Tipe: {{ ucfirst(request('type')) }}
            <a href="{{ route('public.competitions.index', array_merge(request()->except('type'), ['type' => 'all'])) }}" 
               class="ml-2 text-purple-600 hover:text-purple-800">
                <i class="fas fa-times"></i>
            </a>
        </span>
    @endif

    @if(request('fee') && request('fee') != 'all')
        <span class="bg-yellow-100 text-yellow-800 text-sm px-3 py-1 rounded-full flex items-center">
            Biaya: {{ request('fee') == 'free' ? 'Gratis' : 'Berbayar' }}
            <a href="{{ route('public.competitions.index', array_merge(request()->except('fee'), ['fee' => 'all'])) }}" 
               class="ml-2 text-yellow-600 hover:text-yellow-800">
                <i class="fas fa-times"></i>
            </a>
        </span>
    @endif
</div>
@endif

<!-- Competitions Grid -->
@if($competitions->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($competitions as $competition)
        <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition duration-200">
            <!-- Competition Image -->
            <div class="h-48 bg-gray-100 relative overflow-hidden">
                @if($competition->poster)
                    <img src="{{ $competition->image_url }}" 
                         alt="{{ $competition->title }}"
                         class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                        <i class="fas fa-trophy text-white text-4xl"></i>
                    </div>
                @endif
                
                <!-- Status Badge - Pojok Kiri Atas -->
                <div class="absolute top-2 left-2">
                    @php
                        $now = now();
                        $hasStarted = $competition->competition_start ? $now->greaterThanOrEqualTo($competition->competition_start) : false;
                        $hasEnded = $competition->competition_end ? $now->greaterThan($competition->competition_end) : false;
                        $isOngoing = $hasStarted && !$hasEnded;
                        
                        $registrationOpen = false;
                        $registrationClosingSoon = false;
                        $daysUntilClose = null;
                        
                        if ($competition->registration_start && $competition->registration_end) {
                            $registrationOpen = $now->between($competition->registration_start, $competition->registration_end);
                            if ($registrationOpen) {
                                $daysUntilClose = $now->diffInDays($competition->registration_end, false);
                                $registrationClosingSoon = $daysUntilClose <= 3;
                            }
                        }
                        
                        if ($hasEnded) {
                            $badgeText = 'SELESAI';
                            $badgeClass = 'bg-gray-800 text-white';
                        } elseif ($isOngoing) {
                            $badgeText = 'BERLANGSUNG';
                            $badgeClass = 'bg-green-600 text-white';
                        } elseif ($registrationClosingSoon && $daysUntilClose > 0) {
                            $badgeText = 'H-' . $daysUntilClose;
                            $badgeClass = 'bg-red-600 text-white animate-pulse';
                        } elseif ($registrationOpen) {
                            $badgeText = 'DAFTAR';
                            $badgeClass = 'bg-green-600 text-white';
                        } else {
                            $badgeText = 'SEGERA';
                            $badgeClass = 'bg-blue-600 text-white';
                        }
                    @endphp
                    
                    <span class="px-2 py-1 rounded text-xs font-bold {{ $badgeClass }} shadow-md">
                        {{ $badgeText }}
                    </span>
                </div>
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
                    <i class="fas fa-building mr-2"></i>
                    {{ $competition->mitra->organization ?? 'Unknown' }}
                </div>

                <!-- Dates & Info -->
                <div class="space-y-2 text-xs text-gray-500 mb-4">
                    <!-- Tanggal Mulai Lomba -->
                    @if($competition->competition_start)
                    <div class="flex justify-between">
                        <span><i class="fas fa-calendar-day mr-1"></i> Mulai Lomba:</span>
                        <span>{{ $competition->competition_start->format('d M Y') }}</span>
                    </div>
                    @endif
                    
                    <!-- Tanggal Selesai Lomba -->
                    @if($competition->competition_end)
                    <div class="flex justify-between">
                        <span><i class="fas fa-calendar-times mr-1"></i> Selesai:</span>
                        <span>{{ $competition->competition_end->format('d M Y') }}</span>
                    </div>
                    @endif
                    
                    <!-- Peserta Terdaftar -->
                    <div class="flex justify-between">
                        <span><i class="fas fa-users mr-1"></i> Peserta:</span>
                        <span>{{ $competition->registrations_count }} orang</span>
                    </div>
                    
                    <!-- Biaya -->
                    <div class="flex justify-between">
                        <span><i class="fas fa-money-bill-wave mr-1"></i> Biaya:</span>
                        <span class="{{ $competition->fee == 0 ? 'text-green-600' : 'text-gray-700' }}">
                            {{ $competition->fee == 0 ? 'Gratis' : 'Rp ' . number_format($competition->fee, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <!-- Action Button -->
<a href="{{ route('public.competitions.show', $competition->slug) }}" 
                   class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white py-2 px-4 rounded text-center block transition duration-200 shadow-md hover:shadow-lg">
                    @if($registrationOpen)
                        <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                    @else
                        <i class="fas fa-eye mr-2"></i>Lihat Detail
                    @endif
                </a>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-8">
        {{ $competitions->withQueryString()->links() }}
    </div>
@else
    <div class="bg-white rounded-lg shadow p-8 text-center">
        <i class="fas fa-trophy text-4xl text-gray-400 mb-4"></i>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada lomba ditemukan</h3>
        <p class="text-gray-500 mb-4">Coba ubah kata kunci pencarian atau filter</p>
        <a href="{{ route('public.competitions.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
            Tampilkan Semua Lomba
        </a>
    </div>
@endif

<!-- Tambahkan CSS untuk animasi dan styling -->
<style>
.animate-pulse {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.5;
    }
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Badge lebih kecil dan tidak menutupi poster */
.absolute.top-2.left-2 span {
    font-size: 10px;
    padding: 3px 6px;
    line-height: 1;
    letter-spacing: 0.5px;
}
</style>
@endsection