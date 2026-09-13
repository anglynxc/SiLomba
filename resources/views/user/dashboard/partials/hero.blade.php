<div class="relative bg-gradient-to-br from-green-50 to-green-100 shadow-xl overflow-hidden mb-8">
    
    <!-- Pattern Overlay -->
    <div class="absolute inset-0 opacity-10 z-0">
        <div class="absolute top-0 left-0 w-64 h-64 bg-D5ED9F rounded-full -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-00712D rounded-full translate-x-1/3 translate-y-1/3"></div>
    </div>
    
    <div class="relative pt-16 pb-32 px-4 sm:px-6 lg:px-8 z-10">
        <div class="max-w-7xl mx-auto text-center">
            
            <!-- Main Heading with Green Accent -->
            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight text-gray-800 mb-8">
                All in One <br class="sm:hidden">
                <span class="px-4 py-2 bg-gradient-to-r from-D5ED9F to-00712D text-white rounded-lg shadow-xl inline-block transform -rotate-1 my-4">
                    Competition Hub
                </span>
                <span class="block mt-4 text-gray-700">in Indonesia</span>
            </h1>
            
            <!-- Description -->
            <p class="text-lg text-gray-600 mb-10 max-w-xl mx-auto">
                Temukan lomba yang sesuai passionmu dan raih prestasi terbaik bersama komunitas!
            </p>
            
            <!-- Filter Buttons -->
            <div class="flex flex-wrap justify-center gap-4 mt-10">
                <a href="{{ route('public.competitions.index') }}?fee=0" 
                   class="group inline-flex items-center px-6 py-3 border-2 border-00712D bg-white text-00712D rounded-full font-semibold hover:bg-00712D hover:text-white transition-all duration-300 transform hover:-translate-y-1 shadow-sm hover:shadow-md">
                    <svg class="w-5 h-5 mr-2 text-D5ED9F group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM7 9a1 1 0 000 2h6a1 1 0 100-2H7z" clip-rule="evenodd" />
                    </svg>
                    Gratis
                </a>
                
                <a href="{{ route('public.competitions.index') }}?fee=paid" 
                   class="group inline-flex items-center px-6 py-3 border-2 border-00712D bg-white text-00712D rounded-full font-semibold hover:bg-00712D hover:text-white transition-all duration-300 transform hover:-translate-y-1 shadow-sm hover:shadow-md">
                    <svg class="w-5 h-5 mr-2 text-D5ED9F group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2h2v2a2 2 0 002 2h8a2 2 0 002-2V8a2 2 0 00-2-2h-2V4a2 2 0 00-2-2H4zm2 2h2v4H6V6zm6 0h2v4h-2V6z" clip-rule="evenodd" />
                    </svg>
                    Berbayar
                </a>
                
                <a href="{{ route('public.competitions.index') }}?type=online" 
                   class="group inline-flex items-center px-6 py-3 border-2 border-00712D bg-white text-00712D rounded-full font-semibold hover:bg-00712D hover:text-white transition-all duration-300 transform hover:-translate-y-1 shadow-sm hover:shadow-md">
                    <svg class="w-5 h-5 mr-2 text-D5ED9F group-hover:text-white transition-colors" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd" />
                    </svg>
                    Online
                </a>
            </div>
            
    
            
        </div>
    </div>
    
    <!-- Wave Design Bottom -->
    <div class="absolute bottom-0 inset-x-0 z-0">
        <svg viewBox="0 0 1440 320" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto" fill="currentColor" style="color: #F8FAFC;">
            <path fill-opacity="0.2" d="M0,224L60,234.7C120,245,240,267,360,266.7C480,267,600,245,720,234.7C840,224,960,224,1080,224C1200,224,1320,224,1380,224L1440,224L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z"></path>
            <path fill-opacity="0.4" d="M0,288L60,272C120,256,240,224,360,218.7C480,213,600,235,720,240C840,245,960,235,1080,213.3C1200,192,1320,160,1380,144L1440,128L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z"></path>
        </svg>
    </div>
</div>

<style>
    /* Custom CSS untuk warna hijau kombinasi */
    .bg-D5ED9F {
        background-color: #D5ED9F;
    }
    
    .bg-00712D {
        background-color: #00712D;
    }
    
    .text-00712D {
        color: #00712D;
    }
    
    .text-D5ED9F {
        color: #D5ED9F;
    }
    
    .border-00712D {
        border-color: #00712D;
    }
    
    .from-D5ED9F {
        --tw-gradient-from: #D5ED9F;
        --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to, rgba(213, 237, 159, 0));
    }
    
    .to-00712D {
        --tw-gradient-to: #00712D;
    }
    
    .hover\:bg-00712D:hover {
        background-color: #00712D;
    }
    
    .hover\:text-white:hover {
        color: #ffffff;
    }
    
    .border-green-100 {
        border-color: #dcfce7;
    }
    
    .bg-white\/70 {
        background-color: rgba(255, 255, 255, 0.7);
    }
    
    /* Animasi untuk pattern circles */
    @keyframes float {
        0%, 100% {
            transform: translate(-50%, -50%) scale(1);
        }
        50% {
            transform: translate(-50%, -50%) scale(1.05);
        }
    }
    
    @keyframes floatReverse {
        0%, 100% {
            transform: translate(33%, 33%) scale(1);
        }
        50% {
            transform: translate(33%, 33%) scale(1.03);
        }
    }
    
    .absolute.top-0.left-0.w-64.h-64 {
        animation: float 8s ease-in-out infinite;
    }
    
    .absolute.bottom-0.right-0.w-96.h-96 {
        animation: floatReverse 10s ease-in-out infinite;
    }
</style>