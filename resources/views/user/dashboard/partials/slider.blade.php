@if($upcomingCompetitions->count() > 0)
<div class="mb-8">
<div class="relative text-center mb-10">
    <div class="inline-block">
        <!-- Decorative background -->
        <div class="absolute -top-2 -left-4 -right-4 h-12 bg-gradient-to-r from-red-100 to-orange-100 rounded-full blur-md opacity-50"></div>
        
        <!-- Main heading with gradient -->
        <div class="relative">
            <h2 class="text-3xl md:text-4xl font-bold mb-3 bg-gradient-to-r from-red-600 to-orange-500 bg-clip-text text-transparent">
                🔥 Most Wanted! Wajib Join
            </h2>
            <p class="text-gray-600 text-lg">Lomba-lomba populer yang sedang viral</p>
            
            <!-- Decorative underline -->
            <div class="mt-4 mx-auto w-24 h-1 bg-gradient-to-r from-red-500 to-orange-400 rounded-full"></div>
        </div>
    </div>
</div>
    
    <div class="relative">
        <div class="flex overflow-x-hidden pb-4 space-x-6 scrollbar-hide" id="mostWantedSlider">
            
            @foreach($upcomingCompetitions as $i => $competition)
                <a href="{{ route('user.competitions.show', $competition->id) }}" 
                   class="group relative block min-w-[194px] max-w-[194px] h-[280px] rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                    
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

            @foreach($upcomingCompetitions as $i => $competition)
                <a href="{{ route('user.competitions.show', $competition->id) }}" 
                   class="group relative block min-w-[194px] max-w-[194px] h-[280px] rounded-xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                    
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

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const slider = document.getElementById('mostWantedSlider');
    const scrollSpeed = 0.5; // Kecepatan scroll (semakin kecil, semakin halus)
    const intervalTime = 20; // Interval waktu dalam milidetik
    let scrollInterval;

    if (slider) {
        function autoScroll() {
            // Logika Loop Tanpa Batas: Jika scroll mencapai setengah lebar konten, reset scroll ke awal
            if (slider.scrollLeft >= slider.scrollWidth / 2) {
                slider.scrollLeft = 0;
            } else {
                // Geser posisi scroll ke kanan (menciptakan ilusi item bergerak ke kiri)
                slider.scrollLeft += scrollSpeed; 
            }
        }

        // Fungsi untuk memulai scroll
        function startScroll() {
            if (!scrollInterval) {
                scrollInterval = setInterval(autoScroll, intervalTime);
            }
        }
        
        // Fungsi untuk menghentikan scroll
        function stopScroll() {
            clearInterval(scrollInterval);
            scrollInterval = null;
        }

        // Mulai autoscroll
        startScroll();

        // Pause saat hover pada area slider utama
        slider.addEventListener('mouseenter', stopScroll);
        slider.addEventListener('mouseleave', startScroll);

        // Tambahan: Pastikan hover pada kartu individu juga menghentikan scroll
        document.querySelectorAll('#mostWantedSlider > a.group').forEach(card => {
            card.addEventListener('mouseenter', stopScroll);
            card.addEventListener('mouseleave', startScroll);
        });
    }


});
</script>
@endpush
@endif