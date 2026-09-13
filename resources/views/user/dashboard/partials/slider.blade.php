@if($upcomingCompetitions->count() > 0)
<div class="mb-8">
    <div class="relative text-center mb-10">
        <div class="inline-block">
            <div class="absolute -top-2 -left-4 -right-4 h-12 bg-gradient-to-r from-red-100 to-orange-100 rounded-full blur-md opacity-50"></div>
            <div class="relative">
                <h2 class="text-3xl md:text-4xl font-bold mb-3 bg-gradient-to-r from-red-600 to-orange-500 bg-clip-text text-transparent">
                    🔥 Most Wanted! Wajib Join
                </h2>
                <p class="text-gray-600 text-lg">Lomba-lomba populer yang sedang viral</p>
                <div class="mt-4 mx-auto w-24 h-1 bg-gradient-to-r from-red-500 to-orange-400 rounded-full"></div>
            </div>
        </div>
    </div>
    
    <div class="relative overflow-hidden">
        <!-- WRAPPER untuk infinite scroll -->
        <div class="flex" id="mostWantedSlider">
            <!-- Item asli (pertama) -->
            @foreach($upcomingCompetitions as $i => $competition)
                <a href="{{ route('user.competitions.show', $competition->id) }}" 
                   class="most-wanted-item group relative block min-w-[194px] max-w-[194px] h-[280px] rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 mx-2 flex-shrink-0">
                    <div class="relative w-full h-full">
                        @if($competition->poster)
                        <img src="{{ $competition->image_url }}" 
                             alt="{{ $competition->title }}"
                             class="w-full h-full object-cover transition-all duration-500 group-hover:scale-105">
                        @else
                        <div class="w-full h-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                            <i class="fas fa-trophy text-5xl text-white"></i>
                        </div>
                        @endif
                    </div>
                    
                    <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-black via-black/80 to-transparent text-white 
                                transform translate-y-full group-hover:translate-y-0 transition-transform duration-500 ease-out">
                        <h3 class="font-bold text-lg line-clamp-2 mb-1">{{ $competition->title }}</h3>
                        <div class="flex justify-between items-end text-sm mt-2">
                            <div class="flex flex-col">
                                <span class="text-xs text-gray-300">Biaya Pendaftaran:</span>
                                <span class="font-bold text-yellow-400">
                                    {{ $competition->fee > 0 ? 'Rp ' . number_format($competition->fee, 0, ',', '.') : 'Gratis' }}
                                </span>
                            </div>
                            <div class="text-right">
                                <span class="text-xs text-gray-300">Pendaftaran ditutup:</span>
                                <span class="font-medium block">{{ \Carbon\Carbon::parse($competition->registration_end)->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach

            <!-- Item duplikat (kedua) -->
            @foreach($upcomingCompetitions as $i => $competition)
                <a href="{{ route('user.competitions.show', $competition->id) }}" 
                   class="most-wanted-item group relative block min-w-[194px] max-w-[194px] h-[280px] rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 mx-2 flex-shrink-0">
                    <div class="relative w-full h-full">
                        @if($competition->poster)
                        <img src="{{ $competition->image_url }}" 
                             alt="{{ $competition->title }}"
                             class="w-full h-full object-cover transition-all duration-500 group-hover:scale-105">
                        @else
                        <div class="w-full h-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                            <i class="fas fa-trophy text-5xl text-white"></i>
                        </div>
                        @endif
                    </div>
                    
                    <div class="absolute inset-x-0 bottom-0 p-4 bg-gradient-to-t from-black via-black/80 to-transparent text-white 
                                transform translate-y-full group-hover:translate-y-0 transition-transform duration-500 ease-out">
                        <h3 class="font-bold text-lg line-clamp-2 mb-1">{{ $competition->title }}</h3>
                        <div class="flex justify-between items-end text-sm mt-2">
                            <div class="flex flex-col">
                                <span class="text-xs text-gray-300">Biaya Pendaftaran:</span>
                                <span class="font-bold text-yellow-400">
                                    {{ $competition->fee > 0 ? 'Rp ' . number_format($competition->fee, 0, ',', '.') : 'Gratis' }}
                                </span>
                            </div>
                            <div class="text-right">
                                <span class="text-xs text-gray-300">Pendaftaran ditutup:</span>
                                <span class="font-medium block">{{ \Carbon\Carbon::parse($competition->registration_end)->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>

@push('styles')
<style>
/* Style untuk infinite scroll */
#mostWantedSlider {
    /* Menghapus overflow-hidden dari container utama */
    animation: slideInfinite 30s linear infinite;
    will-change: transform;
}

.most-wanted-item {
    scroll-snap-align: start;
}

/* Animation untuk infinite scroll */
@keyframes slideInfinite {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-50%);
    }
}

/* Container luar tetap overflow-hidden */
.relative.overflow-hidden {
    overflow: hidden;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const slider = document.getElementById('mostWantedSlider');
    if (!slider) return;
    
    // Mulai animasi segera
    slider.style.animationPlayState = 'running';
    
    // Fungsi untuk pause animasi saat hover
    slider.addEventListener('mouseenter', function() {
        slider.style.animationPlayState = 'paused';
        
        // Juga pause untuk semua item
        const items = document.querySelectorAll('.most-wanted-item');
        items.forEach(item => {
            item.style.transform = 'none'; // Hapus transform hover saat pause
        });
    });
    
    slider.addEventListener('mouseleave', function() {
        slider.style.animationPlayState = 'running';
    });
    
    // Optional: Pause saat window tidak aktif
    document.addEventListener('visibilitychange', function() {
        if (document.hidden) {
            slider.style.animationPlayState = 'paused';
        } else {
            slider.style.animationPlayState = 'running';
        }
    });
});
</script>
@endpush
@endif
