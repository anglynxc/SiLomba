<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User - @yield('title', 'SiLomba')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-gradient-to-b from-purple-800 to-purple-900 text-white shadow-xl">
            <div class="p-6 border-b border-purple-700">
                <h1 class="text-xl font-bold flex items-center">
                    <i class="fas fa-user mr-2 text-yellow-300"></i>
                    User Dashboard
                </h1>
                <p class="text-purple-200 text-sm mt-1">SiLomba Participant</p>
            </div>
            
            <nav class="mt-6 space-y-1">
                <a href="{{ route('user.dashboard') }}" 
                   class="flex items-center px-6 py-3 text-purple-100 hover:bg-purple-700 transition duration-200 {{ request()->routeIs('user.dashboard') ? 'bg-purple-700 border-r-4 border-yellow-300' : '' }}">
                    <i class="fas fa-tachometer-alt w-5 text-center"></i>
                    <span class="ml-3">Dashboard</span>
                </a>
                
                <a href="{{ route('user.profile.edit') }}" 
                   class="flex items-center px-6 py-3 text-purple-100 hover:bg-purple-700 transition duration-200 {{ request()->routeIs('user.profile.*') ? 'bg-purple-700 border-r-4 border-yellow-300' : '' }}">
                    <i class="fas fa-user w-5 text-center"></i>
                    <span class="ml-3">Profile Saya</span>
                </a>
                
                <a href="{{ route('user.competitions.index') }}" 
                   class="flex items-center px-6 py-3 text-purple-100 hover:bg-purple-700 transition duration-200 {{ request()->routeIs('user.competitions.*') ? 'bg-purple-700 border-r-4 border-yellow-300' : '' }}">
                    <i class="fas fa-trophy w-5 text-center"></i>
                    <span class="ml-3">Lomba Saya</span>
                </a>
                
             <a href="{{ route('public.competitions.index') }}" 
   class="flex items-center px-6 py-3 text-purple-100 hover:bg-purple-700 transition duration-200">
    <i class="fas fa-search w-5 text-center"></i>
    <span class="ml-3">Cari Lomba</span>
</a>
                
                <a href="{{ route('user.registrations.index') }}" 
                   class="flex items-center px-6 py-3 text-purple-100 hover:bg-purple-700 transition duration-200 {{ request()->routeIs('user.registrations.*') ? 'bg-purple-700 border-r-4 border-yellow-300' : '' }}">
                    <i class="fas fa-clipboard-list w-5 text-center"></i>
                    <span class="ml-3">Pendaftaran</span>
                </a>
                
                <a href="{{ route('user.mitra-request.create') }}" 
                   class="flex items-center px-6 py-3 text-purple-100 hover:bg-purple-700 transition duration-200">
                    <i class="fas fa-handshake w-5 text-center"></i>
                    <span class="ml-3">Jadi Mitra</span>
                </a>
            </nav>
            
            <!-- User info di sidebar -->
            <div class="absolute bottom-0 w-64 p-6 border-t border-purple-700">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-purple-500 rounded-full flex items-center justify-center mr-3">
                        @if(auth()->user()->avatar_url)
                        <img src="{{ auth()->user()->avatar_url }}" 
                             alt="{{ auth()->user()->name }}"
                             class="w-full h-full rounded-full object-cover"
                             onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=8b5cf6&color=fff&size=100'">
                        @else
                        <span class="text-white font-semibold">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </span>
                        @endif
                    </div>
                    <div>
                        <p class="text-sm font-medium">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-purple-200">User</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Header dengan Dropdown Profil -->
            <header class="bg-white shadow-sm border-b">
                <div class="flex justify-between items-center px-8 py-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">@yield('title', 'Dashboard')</h1>
                        @hasSection('subtitle')
                        <p class="text-gray-600 text-sm mt-1">@yield('subtitle')</p>
                        @endif
                    </div>
                    
                
<div class="relative" x-data="{ open: false }">
    <button @click="open = !open" 
            class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-100 transition duration-200">
        <div class="text-right">
            <p class="text-sm font-medium text-gray-700">{{ auth()->user()->name }}</p>
            <p class="text-xs text-gray-500 capitalize">{{ auth()->user()->role }}</p>
        </div>
        <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
            @if(auth()->user()->avatar_url)
            <img src="{{ auth()->user()->avatar_url }}" 
                 alt="{{ auth()->user()->name }}"
                 class="w-full h-full rounded-full object-cover"
                 onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=6366f1&color=fff&size=100'">
            @else
            <span class="text-white font-semibold">
                {{ substr(auth()->user()->name, 0, 1) }}
            </span>
            @endif
        </div>
        <i class="fas fa-chevron-down text-gray-400 text-sm"></i>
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
         class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-50">
        <div class="py-1">
            
            
            <!-- Dashboard -->
            <a href="{{ route('user.dashboard') }}" 
               class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                <i class="fas fa-tachometer-alt mr-2 text-purple-500"></i>
                Dashboard
            </a>
            
            <!-- Profil Saya -->
            <a href="{{ route('user.profile.edit') }}" 
               class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                <i class="fas fa-user mr-2 text-gray-400"></i>
                Profil Saya
            </a>
            
            <!-- Ajukan Mitra (hanya untuk user biasa) -->
            @if(auth()->user()->role === 'user')
            <a href="{{ route('user.mitra-request.create') }}" 
               class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                <i class="fas fa-handshake mr-2 text-green-500"></i>
                Ajukan Mitra
            </a>
            @endif
            
            <div class="border-t border-gray-100"></div>
            
            <!-- Logout -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" 
                        class="flex items-center w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                    <i class="fas fa-sign-out-alt mr-2"></i>
                    Logout
                </button>
            </form>
        </div>
    </div>
</div>
                        <button @click="open = !open" 
                                class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-100 transition duration-200">
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-700">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500 capitalize">User</p>
                            </div>
                            <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-pink-600 rounded-full flex items-center justify-center">
                                @if(auth()->user()->avatar_url)
                                <img src="{{ auth()->user()->avatar_url }}" 
                                     alt="{{ auth()->user()->name }}"
                                     class="w-full h-full rounded-full object-cover"
                                     onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=8b5cf6&color=fff&size=100'">
                                @else
                                <span class="text-white font-semibold">
                                    {{ substr(auth()->user()->name, 0, 1) }}
                                </span>
                                @endif
                            </div>
                            <i class="fas fa-chevron-down text-gray-400 text-sm"></i>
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
                             class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-50">
                            <div class="py-1">
                                <!-- Home -->
                                <a href="{{ url('/') }}" 
                                   class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-home mr-2 text-gray-400"></i>
                                    Home
                                </a>
                                
                                <!-- Dashboard -->
                                <a href="{{ route('user.dashboard') }}" 
                                   class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-tachometer-alt mr-2 text-purple-500"></i>
                                    Dashboard
                                </a>
                                
                                <!-- Profil Saya -->
                                <a href="{{ route('user.profile.edit') }}" 
                                   class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-user mr-2 text-gray-500"></i>
                                    Profil Saya
                                </a>
                                
                                <div class="border-t border-gray-100"></div>
                                
                                <!-- Logout -->
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="flex items-center w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt mr-2"></i>
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 p-8 overflow-auto">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="mb-6 bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-r-lg">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-3 text-green-500"></i>
                            <div>
                                <p class="font-medium">Berhasil!</p>
                                <p class="text-sm mt-1">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-r-lg">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-3 text-red-500"></i>
                            <div>
                                <p class="font-medium">Error!</p>
                                <p class="text-sm mt-1">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if(session('info'))
                    <div class="mb-6 bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 rounded-r-lg">
                        <div class="flex items-center">
                            <i class="fas fa-info-circle mr-3 text-blue-500"></i>
                            <p class="text-sm">{{ session('info') }}</p>
                        </div>
                    </div>
                @endif

                <!-- Konten Halaman -->
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Auto-hide flash messages
        document.addEventListener('DOMContentLoaded', function() {
            const flashMessages = document.querySelectorAll('[class*="bg-"] p-4');
            flashMessages.forEach(message => {
                setTimeout(() => {
                    message.style.transition = 'opacity 0.5s';
                    message.style.opacity = '0';
                    setTimeout(() => message.remove(), 500);
                }, 5000);
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>