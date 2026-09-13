<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SiLomba - User')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- SWIPER CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    
    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    @stack('styles')
    <style>
        /* Custom Swiper Styles dengan tema hijau */
        .swiper {
            width: 100%;
            padding: 20px 0 40px 0 !important;
            overflow: visible !important;
        }
        
        .swiper-wrapper {
            transition-timing-function: linear !important;
        }
        
        .swiper-slide {
            width: auto !important;
            height: 280px !important;
            transition: transform 0.3s ease;
        }
        
        .swiper-slide:hover {
            transform: translateY(-8px);
        }
        
        .swiper-autoplay-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: rgba(213, 237, 159, 0.2);
            z-index: 10;
        }
        
        .swiper-autoplay-progress-fill {
            height: 100%;
            background: linear-gradient(to right, #D5ED9F, #00712D);
            width: 0;
            transition: width 0.1s linear;
        }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: rgba(213, 237, 159, 0.1);
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #D5ED9F 0%, #9DD87F 50%, #00712D 100%);
            border-radius: 4px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #E3F4B9 0%, #B8E4A3 50%, #1B8A3E 100%);
        }
        
        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fade-in {
            animation: fadeIn 0.5s ease-out;
        }
        
        /* Glass morphism effect */
        .glass-effect {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(213, 237, 159, 0.3);
        }
        
        /* Custom color classes */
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
        
        .border-D5ED9F {
            border-color: #D5ED9F;
        }
        
        .bg-00712D\/10 {
            background-color: rgba(0, 113, 45, 0.1);
        }
        
        .bg-D5ED9F\/10 {
            background-color: rgba(213, 237, 159, 0.1);
        }
        
        .from-D5ED9F {
            --tw-gradient-from: #D5ED9F;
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
        
        /* Badge styles */
        .badge-success {
            background: linear-gradient(135deg, #D5ED9F, #9DD87F);
            color: #00712D;
        }
        
        .badge-warning {
            background: linear-gradient(135deg, #FEF3C7, #FDE68A);
            color: #92400E;
        }
        
        .badge-danger {
            background: linear-gradient(135deg, #FECACA, #FCA5A5);
            color: #991B1B;
        }
        
        .badge-info {
            background: linear-gradient(135deg, #DBEAFE, #93C5FD);
            color: #1E40AF;
        }
    </style>
</head>
<body class="bg-gradient-to-b from-green-50 to-white min-h-screen">
    
    <!-- Navbar User dengan tema hijau -->
    <nav class="sticky top-0 z-50 glass-effect shadow-sm">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-3">
                
                <!-- LOGO dengan tema hijau -->
                <a href="{{ url('/') }}" class="text-2xl font-bold text-00712D flex items-center group">
                    <div class="w-10 h-10 bg-gradient-to-r from-D5ED9F to-00712D rounded-xl flex items-center justify-center mr-3 group-hover:rotate-12 transition-transform duration-300">
                        <i class="fas fa-trophy text-white"></i>
                    </div>
                    <span class="group-hover:text-green-800 transition-colors duration-300">SiLomba</span>
                </a>
                
                <!-- Menu Utama User -->
                <div class="hidden md:flex space-x-1">
                    <a href="{{ route('user.dashboard') }}" 
                       class="flex items-center px-4 py-2 rounded-lg text-gray-700 hover:bg-00712D/10 hover:text-00712D transition-all duration-300 {{ request()->routeIs('user.dashboard') ? 'bg-00712D/10 text-00712D font-semibold' : '' }}">
                        <i class="fas fa-home mr-2"></i>
                        <span>Dashboard</span>
                    </a>
                    
                    <a href="{{ route('user.competitions.index') }}" 
                       class="flex items-center px-4 py-2 rounded-lg text-gray-700 hover:bg-00712D/10 hover:text-00712D transition-all duration-300 {{ request()->routeIs('user.competitions.*') ? 'bg-00712D/10 text-00712D font-semibold' : '' }}">
                        <i class="fas fa-trophy mr-2"></i>
                        <span>Lomba</span>
                    </a>
                    
                    <a href="{{ route('user.registrations.index') }}" 
                       class="flex items-center px-4 py-2 rounded-lg text-gray-700 hover:bg-00712D/10 hover:text-00712D transition-all duration-300 {{ request()->routeIs('user.registrations.*') ? 'bg-00712D/10 text-00712D font-semibold' : '' }}">
                        <i class="fas fa-clipboard-list mr-2"></i>
                        <span>Daftar Saya</span>
                    </a>
                </div>
                
                <!-- Profile Dropdown User -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" 
                            class="flex items-center space-x-3 p-2 rounded-lg hover:bg-00712D/10 transition-all duration-300 group">
                        <div class="text-right hidden md:block">
                            <p class="text-sm font-medium text-gray-700 group-hover:text-00712D">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-gray-500 group-hover:text-green-600 capitalize">{{ auth()->user()->role }}</p>
                        </div>
                        <div class="w-10 h-10 bg-gradient-to-r from-D5ED9F to-00712D rounded-full flex items-center justify-center shadow-sm group-hover:shadow-md transition-shadow duration-300">
                            @if(auth()->user()->avatar_url)
                            <img src="{{ auth()->user()->avatar_url }}" 
                                 alt="{{ auth()->user()->name }}"
                                 class="w-full h-full rounded-full object-cover border-2 border-white"
                                 onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=00712D&color=fff&size=100'">
                            @else
                            <span class="text-white font-semibold">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </span>
                            @endif
                        </div>
                        <i class="fas fa-chevron-down text-gray-400 text-sm group-hover:text-00712D transition-colors duration-300"></i>
                    </button>
                    
                    <!-- Dropdown Menu -->
                    <div x-show="open" 
                         @click.away="open = false"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-D5ED9F/30 z-50 animate-fade-in">
                        <div class="py-1">
                            <!-- Home -->
                            <a href="{{ url('/') }}" 
                               class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-00712D/10 hover:text-00712D transition-colors duration-300">
                                <i class="fas fa-home mr-3 text-00712D w-5"></i>
                                <span>Home</span>
                            </a>
                            
                            <!-- Dashboard -->
                            <a href="{{ route('user.dashboard') }}" 
                               class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-00712D/10 hover:text-00712D transition-colors duration-300">
                                <i class="fas fa-tachometer-alt mr-3 text-green-600 w-5"></i>
                                <span>Dashboard</span>
                            </a>
                            
                            <!-- Profil Saya -->
                            <a href="{{ route('user.profile.edit') }}" 
                               class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-00712D/10 hover:text-00712D transition-colors duration-300">
                                <i class="fas fa-user mr-3 text-gray-600 w-5"></i>
                                <span>Profil Saya</span>
                            </a>
                            
                            <!-- Ajukan Mitra (hanya untuk user biasa) -->
                            @if(auth()->user()->role === 'user')
                            <a href="{{ route('user.mitra-request.create') }}" 
                               class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-00712D/10 hover:text-00712D transition-colors duration-300">
                                <i class="fas fa-handshake mr-3 text-green-500 w-5"></i>
                                <span>Ajukan Mitra</span>
                            </a>
                            @endif
                            
                            <div class="border-t border-gray-100 my-1"></div>
                            
                            <!-- Logout -->
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" 
                                        class="flex items-center w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors duration-300">
                                    <i class="fas fa-sign-out-alt mr-3 w-5"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </nav>

    <!-- Notifikasi dengan tema hijau -->
    <div class="max-w-7xl mx-auto px-4 mt-4">
        @if(session('success'))
        <div class="bg-gradient-to-r from-green-50 to-D5ED9F/30 border-l-4 border-green-500 p-4 rounded-lg shadow-sm animate-fade-in">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center mr-3">
                    <i class="fas fa-check text-white text-sm"></i>
                </div>
                <div>
                    <p class="text-green-800 font-medium">Berhasil!</p>
                    <p class="text-green-700 text-sm">{{ session('success') }}</p>
                </div>
            </div>
        </div>
        @endif
        
        @if(session('error'))
        <div class="bg-gradient-to-r from-red-50 to-red-100 border-l-4 border-red-500 p-4 rounded-lg shadow-sm animate-fade-in">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-red-500 rounded-full flex items-center justify-center mr-3">
                    <i class="fas fa-exclamation text-white text-sm"></i>
                </div>
                <div>
                    <p class="text-red-800 font-medium">Perhatian!</p>
                    <p class="text-red-700 text-sm">{{ session('error') }}</p>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Konten Utama User -->
    <main class="max-w-7xl mx-auto px-4 py-8 animate-fade-in">
        @yield('content')
    </main>

    <!-- Footer Minimalis -->
    <footer class="bg-gradient-to-r from-green-50 to-white border-t border-green-100 mt-12">
        <div class="max-w-7xl mx-auto px-4 py-6">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <a href="{{ url('/') }}" class="text-xl font-bold text-00712D flex items-center">
                        <div class="w-8 h-8 bg-gradient-to-r from-D5ED9F to-00712D rounded-lg flex items-center justify-center mr-2">
                            <i class="fas fa-trophy text-white text-sm"></i>
                        </div>
                        SiLomba
                    </a>
                    <p class="text-gray-600 text-sm mt-2">Platform kompetisi terdepan di Indonesia</p>
                </div>
                
                <div class="flex space-x-4">
                    <a href="#" class="text-gray-500 hover:text-00712D transition-colors duration-300">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" class="text-gray-500 hover:text-00712D transition-colors duration-300">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="#" class="text-gray-500 hover:text-00712D transition-colors duration-300">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="#" class="text-gray-500 hover:text-00712D transition-colors duration-300">
                        <i class="fab fa-linkedin"></i>
                    </a>
                </div>
            </div>
            
            <div class="border-t border-green-100 mt-6 pt-6 text-center">
                <p class="text-gray-500 text-sm">
                    &copy; {{ date('Y') }} SiLomba. Hak cipta dilindungi undang-undang.
                </p>
            </div>
        </div>
    </footer>

    <!-- SWIPER JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    
    @stack('scripts')
</body>
</html>