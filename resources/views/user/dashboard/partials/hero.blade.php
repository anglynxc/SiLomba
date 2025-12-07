<div class="relative bg-gradient-to-br from-purple-800 to-indigo-900 shadow-xl overflow-hidden mb-8">
    
    <div class="relative pt-16 pb-32 px-4 sm:px-6 lg:px-8 z-10">
        <div class="max-w-7xl mx-auto text-center">
            
            <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight text-white mb-8">
                All in One <br class="sm:hidden">
                <span class="px-4 py-2 bg-white text-indigo-800 rounded-lg shadow-2xl inline-block transform -rotate-1">
                    Competition Hub
                </span>
                <span class="block mt-2">in Indonesia</span>
            </h1>
            
            {{-- <p class="text-lg text-blue-200 mb-10 max-w-xl mx-auto">
                Temukan lomba yang sesuai passionmu dan raih prestasi terbaik!
            </p> --}}
            
            <div class="flex flex-wrap justify-center gap-3 mt-10">
                <a href="{{ route('public.competitions.index') }}?fee=0" 
                   class="inline-flex items-center px-6 py-2 border-2 border-white bg-transparent text-white rounded-full font-medium hover:bg-white hover:text-blue-600 transition duration-200">
                    Gratis
                </a>
                <a href="{{ route('public.competitions.index') }}?fee=paid" 
                   class="inline-flex items-center px-6 py-2 border-2 border-white bg-transparent text-white rounded-full font-medium hover:bg-white hover:text-blue-600 transition duration-200">
                    Berbayar
                </a>
                <a href="{{ route('public.competitions.index') }}?type=online" 
                   class="inline-flex items-center px-6 py-2 border-2 border-white bg-transparent text-white rounded-full font-medium hover:bg-white hover:text-blue-600 transition duration-200">
                    Online
                </a>
            </div>
            
        </div>
    </div>
    
    <div class="absolute bottom-0 inset-x-0 z-0">
        <svg viewBox="0 0 1440 320" xmlns="http://www.w3.org/2000/svg" class="w-full h-auto" fill="currentColor" style="color: #F8FAFC;">
            <path fill-opacity="1" d="M0,224L60,234.7C120,245,240,267,360,266.7C480,267,600,245,720,234.7C840,224,960,224,1080,224C1200,224,1320,224,1380,224L1440,224L1440,320L1380,320C1320,320,1200,320,1080,320C960,320,840,320,720,320C600,320,480,320,360,320C240,320,120,320,60,320L0,320Z"></path>
        </svg>
    </div>
</div>