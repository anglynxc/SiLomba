@if(isset($sliderData) && count($sliderData) > 0)
<div class="relative overflow-hidden bg-gradient-to-r from-blue-50 to-purple-50 py-8">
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
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            
                            <!-- Category Badge -->
                            <div class="absolute top-3 left-3">
                                <span class="bg-blue-600/90 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    {{ $slide['category_name'] }}
                                </span>
                            </div>
                            
                            <!-- Free/Paid Badge -->
                            <div class="absolute top-3 right-3">
                                @if($slide['is_free'] ?? false)
                                <span class="bg-green-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-gift mr-1"></i>Gratis
                                </span>
                                @else
                                <span class="bg-amber-500 text-white px-3 py-1 rounded-full text-xs font-semibold">
                                    <i class="fas fa-tag mr-1"></i>Berbayar
                                </span>
                                @endif
                            </div>
                            
                            <!-- Overlay Gradient -->
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>
                        
                        <!-- Content -->
                        <div class="p-6">
                            <h3 class="font-bold text-lg text-gray-800 mb-3 line-clamp-2">
                                {{ $slide['competition_title'] }}
                            </h3>
                            
                            <!-- Action Button -->
                            <a href="{{ $slide['competition_url'] ?? '#' }}" 
                               class="block w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white text-center py-3 rounded-lg font-semibold transition-all duration-300 group-hover:shadow-lg">
                                <i class="fas fa-eye mr-2"></i>Lihat Detail Lomba
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- Pagination Dots -->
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
</div>

<!-- Styles -->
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

<!-- JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const sliderTrack = document.getElementById('slider-track');
    const prevBtn = document.getElementById('slider-prev');
    const nextBtn = document.getElementById('slider-next');
    const dots = document.querySelectorAll('.slider-dot');
    
    // Slide width + gap
    const slideWidth = 320; // w-80 = 320px
    const gap = 16; // space-x-4 = 16px
    const slidesToShow = 3;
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
            updatePagination(Math.floor((currentScroll + totalWidth * slidesToShow) / (totalWidth * slidesToShow)));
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
            updatePagination(Math.floor((currentScroll - totalWidth * slidesToShow) / (totalWidth * slidesToShow)));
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
    
    // Keyboard navigation
    document.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowLeft') {
            prevSlide();
        } else if (e.key === 'ArrowRight') {
            nextSlide();
        }
    });
});
</script>
@endif