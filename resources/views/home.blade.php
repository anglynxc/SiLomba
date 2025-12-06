@extends('layouts.guest')

@section('title', 'Home - siLomba')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-6">Temukan Lomba Terbaik Untukmu</h1>
        <p class="text-xl mb-8 text-blue-100">Platform kompetisi terpercaya dengan ratusan lomba dari berbagai kategori</p>
        <a href="{{ route('public.competitions.index') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition duration-300">
            Jelajahi Lomba
        </a>
    </div>
</section>

<!-- Horizontal Image Slider -->
@if(isset($sliderData) && count($sliderData) > 0)
<section class="py-12 bg-gradient-to-b from-gray-50 to-white">
    <div class="max-w-7xl mx-auto px-4">
        <!-- Header -->
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600">
                    Lomba Terbaru & Terpopuler
                </span>
            </h2>
            <p class="text-gray-600">Temukan lomba-lomba menarik untuk Anda ikuti</p>
        </div>
        
        <!-- Slider Container -->
        <div class="relative">
            <!-- Navigation Buttons -->
            <button id="slider-prev" class="absolute left-0 top-1/2 transform -translate-y-1/2 -translate-x-2 md:-translate-x-4 z-10 bg-white/90 hover:bg-white w-10 h-10 md:w-12 md:h-12 rounded-full shadow-lg flex items-center justify-center text-gray-700 hover:text-blue-600 transition-all duration-300">
                <i class="fas fa-chevron-left"></i>
            </button>
            
            <button id="slider-next" class="absolute right-0 top-1/2 transform -translate-y-1/2 translate-x-2 md:translate-x-4 z-10 bg-white/90 hover:bg-white w-10 h-10 md:w-12 md:h-12 rounded-full shadow-lg flex items-center justify-center text-gray-700 hover:text-blue-600 transition-all duration-300">
                <i class="fas fa-chevron-right"></i>
            </button>
            
            <!-- Slider Track -->
            <div id="slider-track" class="flex overflow-x-auto scrollbar-hide scroll-smooth py-4 space-x-4">
                @foreach($sliderData as $index => $slide)
                <div class="flex-shrink-0 w-80 md:w-96">
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden group hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1">
                        <!-- Image Container -->
                        <div class="relative h-48 md:h-56 overflow-hidden">
                            <img src="{{ $slide['image_url'] }}" 
                                 alt="{{ $slide['competition_title'] }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
                                 onerror="this.src='{{ asset('images/default-competition.jpg') }}'">
                            
                            <!-- Category Badge -->
                            <div class="absolute top-3 left-3">
                                <span class="bg-blue-600/90 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    {{ $slide['category_name'] }}
                                </span>
                            </div>
                            
                            <!-- Free/Paid Badge -->
                            <div class="absolute top-3 right-3">
                                @if($slide['is_free'])
                                <span class="bg-green-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-gift mr-1"></i>Gratis
                                </span>
                                @else
                                <span class="bg-amber-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-tag mr-1"></i>{{ $slide['formatted_fee'] }}
                                </span>
                                @endif
                            </div>
                            
                            <!-- Registration Status Badge -->
                            <div class="absolute bottom-3 left-3">
                                @if($slide['registration_status'] === 'open')
                                <span class="bg-green-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-user-plus mr-1"></i>Daftar Sekarang
                                </span>
                                @elseif($slide['registration_status'] === 'upcoming')
                                <span class="bg-yellow-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-clock mr-1"></i>Segera
                                </span>
                                @else
                                <span class="bg-red-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-lock mr-1"></i>Tutup
                                </span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Content -->
                        <div class="p-6">
                            <h3 class="font-bold text-lg text-gray-800 mb-3 line-clamp-2">
                                {{ $slide['competition_title'] }}
                            </h3>
                            
                            <!-- Location -->
                            @if($slide['location'])
                            <div class="flex items-center text-sm text-gray-600 mb-4">
                                <i class="fas fa-map-marker-alt mr-2 text-red-500"></i>
                                <span class="truncate">{{ $slide['location'] }}</span>
                            </div>
                            @endif
                            
                            <!-- Action Button -->
                            <a href="{{ $slide['competition_url'] }}" 
                               class="block w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white text-center py-3 rounded-lg font-semibold transition-all duration-300 group-hover:shadow-lg">
                                <i class="fas fa-eye mr-2"></i>Lihat Detail Lomba
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination Dots (jika banyak gambar) -->
            @if(count($sliderData) > 3)
            <div class="flex justify-center mt-8 space-x-2">
                @for($i = 0; $i < ceil(count($sliderData) / 3); $i++)
                <button class="slider-dot w-3 h-3 rounded-full bg-gray-300 hover:bg-gray-400 transition-colors {{ $i === 0 ? 'bg-blue-600 w-6' : '' }}"
                        data-slide-group="{{ $i }}"></button>
                @endfor
            </div>
            @endif
        </div>
    </div>
</section>

<!-- Slider JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sliderTrack = document.getElementById('slider-track');
    const prevBtn = document.getElementById('slider-prev');
    const nextBtn = document.getElementById('slider-next');
    const dots = document.querySelectorAll('.slider-dot');
    
    if (!sliderTrack) return;
    
    // Slide width + gap
    const slideWidth = 320; // w-80 = 320px
    const gap = 16; // space-x-4 = 16px
    const slidesToShow = window.innerWidth < 768 ? 1 : 3; // Responsif
    const totalWidth = slideWidth + gap;
    
    // Auto slide every 5 seconds
    let autoSlide = setInterval(() => {
        nextSlide();
    }, 5000);
    
    // Reset auto slide on interaction
    function resetAutoSlide() {
        clearInterval(autoSlide);
        autoSlide = setInterval(() => {
            nextSlide();
        }, 5000);
    }
    
    function nextSlide() {
        const maxScroll = sliderTrack.scrollWidth - sliderTrack.clientWidth;
        const currentScroll = sliderTrack.scrollLeft;
        
        if (currentScroll >= maxScroll - 10) {
            // Go to start if at end
            sliderTrack.scrollTo({
                left: 0,
                behavior: 'smooth'
            });
            updatePagination(0);
        } else {
            sliderTrack.scrollBy({
                left: totalWidth * slidesToShow,
                behavior: 'smooth'
            });
            const newIndex = Math.floor((currentScroll + totalWidth * slidesToShow + 10) / (totalWidth * slidesToShow));
            updatePagination(newIndex);
        }
        resetAutoSlide();
    }
    
    function prevSlide() {
        const currentScroll = sliderTrack.scrollLeft;
        
        if (currentScroll <= 10) {
            // Go to end if at start
            const maxScroll = sliderTrack.scrollWidth - sliderTrack.clientWidth;
            sliderTrack.scrollTo({
                left: maxScroll,
                behavior: 'smooth'
            });
            updatePagination(Math.ceil(sliderTrack.children.length / slidesToShow) - 1);
        } else {
            sliderTrack.scrollBy({
                left: -totalWidth * slidesToShow,
                behavior: 'smooth'
            });
            const newIndex = Math.floor((currentScroll - totalWidth * slidesToShow + 10) / (totalWidth * slidesToShow));
            updatePagination(newIndex);
        }
        resetAutoSlide();
    }
    
    function updatePagination(activeIndex) {
        dots.forEach((dot, index) => {
            if (index === activeIndex) {
                dot.classList.add('bg-blue-600', 'w-6');
                dot.classList.remove('bg-gray-300', 'w-3');
            } else {
                dot.classList.remove('bg-blue-600', 'w-6');
                dot.classList.add('bg-gray-300', 'w-3');
            }
        });
    }
    
    // Event Listeners
    if (nextBtn) nextBtn.addEventListener('click', nextSlide);
    if (prevBtn) prevBtn.addEventListener('click', prevSlide);
    
    // Dot navigation
    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => {
            sliderTrack.scrollTo({
                left: index * totalWidth * slidesToShow,
                behavior: 'smooth'
            });
            updatePagination(index);
            resetAutoSlide();
        });
    });
    
    // Pause auto slide on hover
    sliderTrack.addEventListener('mouseenter', () => {
        clearInterval(autoSlide);
    });
    
    sliderTrack.addEventListener('mouseleave', () => {
        resetAutoSlide();
    });
    
    // Responsive adjustments
    window.addEventListener('resize', function() {
        const newSlidesToShow = window.innerWidth < 768 ? 1 : 3;
        if (newSlidesToShow !== slidesToShow) {
            location.reload(); // Simple refresh for demo
        }
    });
});
</script>

<style>
.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
.scrollbar-hide::-webkit-scrollbar {
    display: none;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Smooth scrolling */
#slider-track {
    scroll-behavior: smooth;
}
</style>
@endif

<!-- Categories Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Kategori Populer</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @isset($popularCategories)
                @foreach($popularCategories as $category)
                <a href="{{ route('public.competitions.byCategory', $category->slug ?? $category->name) }}" 
                   class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition duration-300 group">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                        @if(isset($category->icon) && $category->icon)
                            <img src="{{ $category->icon }}" alt="{{ $category->name }}" class="w-10 h-10">
                        @else
                            <i class="fas fa-tag text-blue-600 text-xl"></i>
                        @endif
                    </div>
                    <h3 class="font-semibold text-lg mb-2">{{ $category->name ?? 'Kategori' }}</h3>
                    <p class="text-sm text-gray-600">{{ $category->competitions_count ?? 0 }} Lomba</p>
                </a>
                @endforeach
            @else
                <!-- Fallback categories jika $popularCategories tidak ada -->
                <a href="{{ route('public.competitions.byCategory', 'seni') }}" 
                   class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition duration-300 group">
                    <div class="w-16 h-16 bg-gradient-to-br from-pink-100 to-red-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                        <i class="fas fa-palette text-pink-600 text-xl"></i>
                    </div>
                    <h3 class="font-semibold text-lg mb-2">Seni</h3>
                    <p class="text-sm text-gray-600">10+ Lomba</p>
                </a>
                
                <a href="{{ route('public.competitions.byCategory', 'programming') }}" 
                   class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition duration-300 group">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-100 to-cyan-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                        <i class="fas fa-code text-blue-600 text-xl"></i>
                    </div>
                    <h3 class="font-semibold text-lg mb-2">Programming</h3>
                    <p class="text-sm text-gray-600">15+ Lomba</p>
                </a>
                
                <a href="{{ route('public.competitions.byCategory', 'business') }}" 
                   class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition duration-300 group">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-100 to-emerald-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                        <i class="fas fa-chart-line text-green-600 text-xl"></i>
                    </div>
                    <h3 class="font-semibold text-lg mb-2">Business</h3>
                    <p class="text-sm text-gray-600">8+ Lomba</p>
                </a>
                
                <a href="{{ route('public.competitions.index') }}" 
                   class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition duration-300 group">
                    <div class="w-16 h-16 bg-gradient-to-br from-yellow-100 to-orange-100 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform">
                        <i class="fas fa-ellipsis-h text-yellow-600 text-xl"></i>
                    </div>
                    <h3 class="font-semibold text-lg mb-2">Lainnya</h3>
                    <p class="text-sm text-gray-600">Lihat semua</p>
                </a>
            @endisset
        </div>
    </div>
</section>

<!-- Popular Competitions Section -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Lomba Terpopuler</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @isset($popularCompetitions)
                @foreach($popularCompetitions as $competition)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                    <div class="h-48 bg-gray-100 overflow-hidden relative">
                        <!-- PERBAIKAN: image_url dengan fallback -->
                        <img src="{{ $competition->image_url ?? asset('images/default-competition.jpg') }}" 
                             alt="{{ $competition->title }}" 
                             class="w-full h-full object-cover hover:scale-105 transition duration-300">
                        
                        <!-- Status Badge di pojok kiri atas -->
                        <div class="absolute top-3 left-3">
                            @php
                                $now = now();
                                $isUpcoming = isset($competition->competition_start) && $now->lt($competition->competition_start);
                                $isOngoing = isset($competition->competition_start) && isset($competition->competition_end) && 
                                            $now->gte($competition->competition_start) && $now->lte($competition->competition_end);
                            @endphp
                            
                            @if($isUpcoming)
                                <span class="bg-blue-500 text-white px-2 py-1 rounded text-xs font-medium">
                                    <i class="fas fa-clock mr-1"></i>Akan Datang
                                </span>
                            @elseif($isOngoing)
                                <span class="bg-green-500 text-white px-2 py-1 rounded text-xs font-medium">
                                    <i class="fas fa-play-circle mr-1"></i>Berlangsung
                                </span>
                            @else
                                <span class="bg-gray-500 text-white px-2 py-1 rounded text-xs font-medium">
                                    <i class="fas fa-check-circle mr-1"></i>Selesai
                                </span>
                            @endif
                        </div>
                        
                        <!-- Countdown H-x di pojok kanan atas -->
                        @if($isUpcoming && isset($competition->competition_start))
                            @php
                                $daysUntil = $now->diffInDays($competition->competition_start, false);
                            @endphp
                            @if($daysUntil > 0 && $daysUntil <= 7)
                            <div class="absolute top-3 right-3">
                                <span class="bg-red-500 text-white px-2 py-1 rounded text-xs font-medium animate-pulse">
                                    <i class="fas fa-hourglass-half mr-1"></i>H-{{ $daysUntil }}
                                </span>
                            </div>
                            @endif
                        @endif
                        
                        <!-- Registration Status di pojok kiri bawah -->
                        <div class="absolute bottom-3 left-3">
                            @php
                                $regOpen = isset($competition->registration_end) && $now->lte($competition->registration_end);
                                $regUpcoming = isset($competition->registration_start) && $now->lt($competition->registration_start);
                            @endphp
                            
                            @if($regOpen)
                                <span class="bg-green-500 text-white px-2 py-1 rounded text-xs font-medium">
                                    <i class="fas fa-user-plus mr-1"></i>Daftar Sekarang
                                </span>
                            @elseif($regUpcoming)
                                <span class="bg-yellow-500 text-white px-2 py-1 rounded text-xs font-medium">
                                    <i class="fas fa-clock mr-1"></i>Pendaftaran Segera
                                </span>
                            @else
                                <span class="bg-red-500 text-white px-2 py-1 rounded text-xs font-medium">
                                    <i class="fas fa-lock mr-1"></i>Pendaftaran Ditutup
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="p-6">
                        <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full mb-2">
                            {{ $competition->category->name ?? 'Umum' }}
                        </span>
                        <h3 class="text-xl font-semibold mb-2">{{ Str::limit($competition->title ?? 'Judul Lomba', 50) }}</h3>
                        <p class="text-gray-600 mb-4 line-clamp-2">{{ Str::limit($competition->description ?? 'Deskripsi lomba', 100) }}</p>
                        <div class="flex justify-between items-center text-sm text-gray-500 mb-4">
                            <span><i class="fas fa-calendar mr-1"></i> 
                                {{ isset($competition->competition_start) ? $competition->competition_start->format('d M Y') : 'TBA' }}
                            </span>
                            <span><i class="fas fa-users mr-1"></i> 
                                {{ $competition->registrations_count ?? 0 }} peserta
                            </span>
                        </div>
                        <a href="{{ route('public.competitions.show', $competition->slug ?? $competition->id) }}" 
                           class="block w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-2 rounded text-center hover:from-blue-700 hover:to-purple-700 transition duration-300">
                            Lihat Detail
                        </a>
                    </div>
                </div>
                @endforeach
            @else
                <!-- Fallback jika tidak ada data lomba -->
                <div class="text-center col-span-3 py-12">
                    <i class="fas fa-trophy text-5xl text-gray-400 mb-4"></i>
                    <p class="text-xl text-gray-500">Belum ada lomba tersedia</p>
                    <p class="text-gray-400">Silakan kunjungi halaman lomba untuk melihat daftar lengkap</p>
                </div>
            @endisset
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-gradient-to-r from-blue-50 to-purple-50">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl font-bold text-blue-600 mb-2">{{ $totalCompetitions ?? 0 }}</div>
                <p class="text-gray-700">Total Lomba</p>
            </div>
            <div>
                <div class="text-4xl font-bold text-green-600 mb-2">{{ $totalParticipants ?? 0 }}</div>
                <p class="text-gray-700">Total Peserta</p>
            </div>
            <div>
                <div class="text-4xl font-bold text-purple-600 mb-2">{{ $totalCategories ?? 0 }}</div>
                <p class="text-gray-700">Kategori</p>
            </div>
            <div>
                <div class="text-4xl font-bold text-orange-600 mb-2">{{ $totalMitra ?? 0 }}</div>
                <p class="text-gray-700">Mitra Aktif</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gray-900 text-white">
    <div class="max-w-4xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-6">Siap Menunjukkan Bakatmu?</h2>
        <p class="text-xl text-gray-300 mb-8">Bergabunglah dengan ribuan peserta lainnya dan raih prestasimu!</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            @if(auth()->check())
                <a href="{{ route('public.competitions.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold transition duration-300">
                    Jelajahi Lomba
                </a>
                @if(auth()->user()->role === 'user')
                    <a href="{{ route('user.dashboard') }}" class="bg-transparent border-2 border-white hover:bg-white hover:text-gray-900 text-white px-8 py-3 rounded-lg font-semibold transition duration-300">
                        Dashboard Saya
                    </a>
                @endif
            @else
                <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-lg font-semibold transition duration-300">
                    Daftar Sekarang
                </a>
                <a href="{{ route('login') }}" class="bg-transparent border-2 border-white hover:bg-white hover:text-gray-900 text-white px-8 py-3 rounded-lg font-semibold transition duration-300">
                    Login
                </a>
            @endif
        </div>
    </div>
</section>
@endsection

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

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
</style>