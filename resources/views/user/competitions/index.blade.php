@extends('layouts.user')
@section('title', 'Daftar Lomba - SiLomba')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
   <!-- Hero Section -->
<div class="bg-gradient-to-r from-green-500/10 via-emerald-500/10 to-teal-500/10 rounded-2xl p-8 mb-8 border border-green-200/50 backdrop-blur-sm">
    <div class="flex flex-col md:flex-row items-center justify-between">
        <div class="mb-6 md:mb-0 md:mr-8">
            <h1 class="text-3xl md:text-4xl font-bold mb-2 text-gray-800">Temukan Lomba Terbaik</h1>
            <p class="text-gray-600 text-lg mb-4">Ikuti kompetisi sesuai minat dan kemampuan Anda</p>
            <div class="flex flex-wrap gap-2">
                <span class="bg-green-500/20 px-3 py-1 rounded-full text-sm text-green-800">
                    <i class="fas fa-trophy mr-1 text-green-600"></i>{{ $competitions->total() ?? 0 }}+ Lomba
                </span>
                @php
                    $totalParticipants = $competitions->sum('registrations_count') ?? 0;
                @endphp
                <span class="bg-emerald-500/20 px-3 py-1 rounded-full text-sm text-emerald-800">
                    <i class="fas fa-users mr-1 text-emerald-600"></i>{{ number_format($totalParticipants) }}+ Peserta
                </span>
                <span class="bg-teal-500/20 px-3 py-1 rounded-full text-sm text-teal-800">
                    <i class="fas fa-award mr-1 text-teal-600"></i>Rp 2M+ Hadiah
                </span>
            </div>
        </div>
        <div class="bg-white/80 p-4 rounded-xl backdrop-blur-sm border border-green-200/60">
            <p class="text-sm mb-2 text-gray-600">Rekomendasi untuk Anda:</p>
            <div class="flex items-center">
                <i class="fas fa-lightbulb text-green-500 text-2xl mr-3"></i>
                <div>
                    <p class="font-semibold text-gray-800">Bergabunglah dengan komunitas</p>
                    <p class="text-sm text-gray-600">Tingkatkan skill & jaringan</p>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Search & Filter Section -->
    <div class="bg-white rounded-xl shadow-md p-6 mb-8">
        <form action="{{ route('user.competitions.index') }}" method="GET" id="filter-form">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex-1">
                    <div class="relative">
                        <input type="text" 
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari lomba berdasarkan judul, kategori, atau penyelenggara..." 
                               class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400">
                            <i class="fas fa-search"></i>
                        </div>
                        @if(request('search'))
                        <button type="button" id="clear-search" class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times"></i>
                        </button>
                        @endif
                    </div>
                </div>
                <div class="flex gap-3">
                    <select name="category" class="border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Semua Kategori</option>
                        @foreach($categories ?? [] as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    <select name="sort" class="border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Terpopuler</option>
                        <option value="deadline" {{ request('sort') == 'deadline' ? 'selected' : '' }}>Deadline Terdekat</option>
                        <option value="free" {{ request('sort') == 'free' ? 'selected' : '' }}>Gratis</option>
                    </select>
                </div>
            </div>
        </form>
    </div>

    <!-- Active Filters Badges -->
    @if(request()->anyFilled(['search', 'category', 'sort']))
    <div class="mb-6 flex flex-wrap gap-2 items-center">
        <span class="text-sm font-medium text-gray-700">Filter Aktif:</span>
        
        @if(request('search'))
        <span class="bg-blue-100 text-blue-800 text-sm px-3 py-1 rounded-full flex items-center">
            Pencarian: "{{ request('search') }}"
            <a href="{{ route('user.competitions.index', array_merge(request()->except('search'))) }}" 
               class="ml-2 text-blue-600 hover:text-blue-800">
                <i class="fas fa-times"></i>
            </a>
        </span>
        @endif

        @if(request('category') && request('category') != '')
            @php 
                $selectedCategory = $categories->find(request('category'));
            @endphp
            @if($selectedCategory)
            <span class="bg-green-100 text-green-800 text-sm px-3 py-1 rounded-full flex items-center">
                Kategori: {{ $selectedCategory->name }}
                <a href="{{ route('user.competitions.index', array_merge(request()->except('category'))) }}" 
                   class="ml-2 text-green-600 hover:text-green-800">
                    <i class="fas fa-times"></i>
                </a>
            </span>
            @endif
        @endif

        @if(request('sort') && request('sort') != 'latest')
            @php
                $sortLabels = [
                    'popular' => 'Terpopuler',
                    'deadline' => 'Deadline Terdekat',
                    'free' => 'Gratis'
                ];
            @endphp
            <span class="bg-purple-100 text-purple-800 text-sm px-3 py-1 rounded-full flex items-center">
                Urutkan: {{ $sortLabels[request('sort')] ?? request('sort') }}
                <a href="{{ route('user.competitions.index', array_merge(request()->except('sort'))) }}" 
                   class="ml-2 text-purple-600 hover:text-purple-800">
                    <i class="fas fa-times"></i>
                </a>
            </span>
        @endif

        @if(request()->anyFilled(['search', 'category', 'sort']))
        <a href="{{ route('user.competitions.index') }}" 
           class="text-sm text-gray-600 hover:text-gray-900 hover:underline">
            <i class="fas fa-redo mr-1"></i>Reset Semua
        </a>
        @endif
    </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-3">
            <!-- Active Competitions -->
            <div class="mb-8">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold text-gray-800">
                        <i class="fas fa-fire text-orange-500 mr-2"></i>
                        Lomba Aktif
                        <span class="text-sm font-normal text-gray-600 ml-2">
                            ({{ $competitions->total() }} ditemukan)
                        </span>
                    </h2>
                    <div class="flex items-center space-x-2">
                        <span class="text-sm text-gray-600">Layout:</span>
                        <button type="button" id="grid-view" class="p-2 rounded-lg bg-blue-100 text-blue-600">
                            <i class="fas fa-th-large"></i>
                        </button>
                        <button type="button" id="list-view" class="p-2 rounded-lg text-gray-400 hover:bg-gray-100">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>

                @if($competitions->count() > 0)
                    <div id="competitions-container" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach($competitions as $competition)
                            <div class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-200 hover:shadow-lg transition-shadow duration-300">
                                <!-- Image dengan aspect ratio 3:4 -->
                                <div class="relative">
                                    <a href="{{ route('user.competitions.show', $competition->id) }}">
                                        <div class="aspect-[3/4] relative overflow-hidden">
                                            <img src="{{ $competition->poster ? $competition->image_url : asset('images/default-competition.jpg') }}" 
                                                 alt="{{ $competition->title }}"
                                                 class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                            
                                            <!-- Status Badge -->
                                            <div class="absolute top-3 left-3">
                                                @php
                                                    $now = now();
                                                    if ($competition->registration_end && $now->greaterThan($competition->registration_end)) {
                                                        $badgeClass = 'bg-gray-800 text-white';
                                                        $badgeText = 'SELESAI';
                                                    } else {
                                                        $daysLeft = $now->diffInDays($competition->registration_end, false);
                                                        if ($daysLeft <= 3 && $daysLeft > 0) {
                                                            $badgeClass = 'bg-red-600 text-white animate-pulse';
                                                            $badgeText = 'H-' . $daysLeft;
                                                        } else {
                                                            $badgeClass = 'bg-green-600 text-white';
                                                            $badgeText = 'BUKA';
                                                        }
                                                    }
                                                @endphp
                                                <span class="px-3 py-1.5 rounded-lg text-sm font-bold {{ $badgeClass }} shadow">
                                                    {{ $badgeText }}
                                                </span>
                                            </div>
                                            
                                            <!-- Category Badge -->
                                            <div class="absolute top-3 right-3">
                                                <span class="px-3 py-1.5 bg-blue-600 text-white rounded-lg text-sm font-bold shadow">
                                                    <i class="fas fa-tag mr-1"></i>
                                                    {{ $competition->category->name ?? 'Umum' }}
                                                </span>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                
                                <!-- Content -->
                                <div class="p-5">
                                    <div class="flex justify-between items-start mb-3">
                                        <div class="flex-1 min-w-0">
                                            <a href="{{ route('user.competitions.show', $competition->id) }}" 
                                               class="text-lg font-bold text-gray-800 hover:text-blue-600 line-clamp-2 block">
                                                {{ $competition->title }}
                                            </a>
                                            <p class="text-sm text-gray-600 mt-1 truncate">
                                                <i class="fas fa-building mr-1"></i>
                                                {{ $competition->mitra->organization ?? $competition->mitra->name }}
                                            </p>
                                        </div>
                                        @if(in_array($competition->id, $userRegistrations))
                                            <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-semibold flex-shrink-0 ml-2">
                                                <i class="fas fa-check-circle mr-1"></i>Terdaftar
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <!-- Badges -->
                                    <div class="flex flex-wrap gap-2 mb-3">
                                        <span class="inline-flex items-center px-2 py-1 bg-gray-100 text-gray-800 text-xs rounded-full">
                                            <i class="fas {{ $competition->type == 'online' ? 'fa-globe' : 'fa-map-marker-alt' }} mr-1 text-xs"></i>
                                            {{ ucfirst($competition->type) }}
                                        </span>
                                        <span class="inline-flex items-center px-2 py-1 {{ $competition->is_free ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} text-xs rounded-full">
                                            <i class="fas {{ $competition->is_free ? 'fa-gift' : 'fa-money-bill-wave' }} mr-1 text-xs"></i>
                                            {{ $competition->formatted_fee }}
                                        </span>
                                    </div>
                                    
                                    <div class="flex items-center justify-between mb-4">
                                        <div class="flex items-center text-sm text-gray-600">
                                            <i class="fas fa-calendar-alt mr-2"></i>
                                            <span class="truncate">{{ $competition->formatted_registration_end }}</span>
                                        </div>
                                        <div class="flex items-center text-sm text-gray-600">
                                            <i class="fas fa-users mr-2"></i>
                                            <span>{{ $competition->registrations_count ?? 0 }}</span>
                                        </div>
                                    </div>
                                    
                                    <div class="flex space-x-2">
                                        <a href="{{ route('user.competitions.show', $competition->id) }}" 
                                           class="flex-1 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium text-center text-sm">
                                            <i class="fas fa-eye mr-1"></i>Detail
                                        </a>
                                        @if(!in_array($competition->id, $userRegistrations) && $competition->registration_status == 'open')
                                            <a href="{{ route('user.competitions.show', $competition->id) }}#registration-form" 
                                               class="flex-1 px-4 py-2 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg hover:from-green-600 hover:to-emerald-700 transition font-medium text-center text-sm">
                                                <i class="fas fa-user-plus mr-1"></i>Daftar
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Pagination -->
                    <div class="mt-8">
                        {{ $competitions->withQueryString()->links() }}
                    </div>
                @else
                    <div class="bg-white rounded-xl shadow-md p-12 text-center">
                        <i class="fas fa-search text-gray-300 text-5xl mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">Tidak ada lomba ditemukan</h3>
                        <p class="text-gray-500 mb-6">Coba gunakan kata kunci lain atau filter yang berbeda.</p>
                        <a href="{{ route('user.competitions.index') }}" class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium inline-block">
                            <i class="fas fa-redo mr-2"></i>Tampilkan Semua Lomba
                        </a>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Upcoming Competitions -->
            @if($upcomingCompetitions->count() > 0)
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-clock text-blue-600 mr-2"></i>
                    Segera Datang
                </h3>
                <div class="space-y-4">
                    @foreach($upcomingCompetitions as $competition)
                    <a href="{{ route('user.competitions.show', $competition->id) }}" 
                       class="block group">
                        <div class="flex items-start p-3 rounded-lg hover:bg-blue-50 transition">
                            <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-blue-100 to-purple-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-calendar-plus text-blue-600"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-sm text-gray-900 group-hover:text-blue-600 truncate">
                                    {{ $competition->title }}
                                </p>
                                <p class="text-xs text-gray-500 mt-1">
                                    <i class="fas fa-calendar mr-1"></i>
                                    {{ $competition->formatted_registration_start }}
                                </p>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
            
            <!-- Popular Competitions -->
            @if($popularCompetitions->count() > 0)
            <div class="bg-white rounded-xl shadow-md p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-chart-line text-red-600 mr-2"></i>
                    Terpopuler
                </h3>
                <div class="space-y-4">
                    @foreach($popularCompetitions as $competition)
                    <a href="{{ route('user.competitions.show', $competition->id) }}" 
                       class="block group">
                        <div class="flex items-center p-3 rounded-lg hover:bg-red-50 transition">
                            <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-red-100 to-pink-100 rounded-full flex items-center justify-center mr-3">
                                <span class="text-sm font-bold text-red-600">{{ $loop->iteration }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-sm text-gray-900 group-hover:text-red-600 truncate">
                                    {{ $competition->title }}
                                </p>
                                <div class="flex items-center text-xs text-gray-500 mt-1">
                                    <span class="mr-3">
                                        <i class="fas fa-eye mr-1"></i>{{ $competition->views }}
                                    </span>
                                    <span>
                                        <i class="fas fa-users mr-1"></i>{{ $competition->registrations_count ?? 0 }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.min-w-0 {
    min-width: 0;
}

.flex-shrink-0 {
    flex-shrink: 0;
}

.flex-1 {
    flex: 1 1 0%;
}

/* Poster vertikal dengan aspect ratio 3:4 */
.aspect-\[3\/4\] {
    aspect-ratio: 3/4;
}

.aspect-\[3\/4\] img {
    object-fit: cover;
    width: 100%;
    height: 100%;
}

/* Custom pagination */
.pagination {
    display: flex;
    justify-content: center;
    list-style: none;
    padding: 0;
}

.pagination li {
    margin: 0 2px;
}

.pagination li a,
.pagination li span {
    display: inline-block;
    padding: 8px 16px;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.3s;
}

.pagination li.active span {
    background: linear-gradient(to right, #3b82f6, #8b5cf6);
    color: white;
    font-weight: 600;
}

.pagination li a:hover:not(.active) {
    background-color: #f3f4f6;
}

/* Animation */
@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.5;
    }
}

.animate-pulse {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .grid-cols-1 {
        grid-template-columns: 1fr;
    }
    
    .md\:grid-cols-2 {
        grid-template-columns: repeat(1, 1fr);
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Form filter
    const filterForm = document.getElementById('filter-form');
    const searchInput = filterForm.querySelector('input[name="search"]');
    const categorySelect = filterForm.querySelector('select[name="category"]');
    const sortSelect = filterForm.querySelector('select[name="sort"]');
    const clearSearchBtn = document.getElementById('clear-search');
    
    // Auto submit when category or sort changes
    if (categorySelect) {
        categorySelect.addEventListener('change', function() {
            filterForm.submit();
        });
    }
    
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            filterForm.submit();
        });
    }
    
    // Clear search button
    if (clearSearchBtn) {
        clearSearchBtn.addEventListener('click', function() {
            searchInput.value = '';
            filterForm.submit();
        });
    }
    
    // Debounce search input
    let searchTimer;
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                filterForm.submit();
            }, 500);
        });
    }
    
    // View toggle
    const gridView = document.getElementById('grid-view');
    const listView = document.getElementById('list-view');
    const competitionsContainer = document.getElementById('competitions-container');
    
    if (gridView && listView && competitionsContainer) {
        gridView.addEventListener('click', function() {
            this.classList.add('bg-blue-100', 'text-blue-600');
            listView.classList.remove('bg-blue-100', 'text-blue-600');
            listView.classList.add('text-gray-400', 'hover:bg-gray-100');
            competitionsContainer.classList.remove('grid-cols-1');
            competitionsContainer.classList.add('grid-cols-1', 'md:grid-cols-2');
        });
        
        listView.addEventListener('click', function() {
            this.classList.add('bg-blue-100', 'text-blue-600');
            gridView.classList.remove('bg-blue-100', 'text-blue-600');
            gridView.classList.add('text-gray-400', 'hover:bg-gray-100');
            competitionsContainer.classList.remove('md:grid-cols-2');
            competitionsContainer.classList.add('grid-cols-1');
        });
    }
});
</script>
@endsection