<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- TAMBAHKAN INI -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'siLomba - User')</title>
    
    <!-- GANTI Tailwind CDN dengan versi yang benar -->
    <script src="https://cdn.tailwindcss.com/3.4.1"></script>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    @stack('styles')
</head>
<body class="bg-gray-50">
    <!-- Navbar User -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- LOGO - PERBAIKAN DISINI -->
                <a href="{{ url('/') }}" class="text-2xl font-bold text-blue-600 flex items-center">
                    <i class="fas fa-trophy mr-2"></i>siLomba
                </a>
                
                <!-- Menu Utama User -->
                <div class="hidden md:flex space-x-6">
                    <a href="{{ route('user.dashboard') }}" 
                       class="text-gray-700 hover:text-blue-600 {{ request()->routeIs('user.dashboard') ? 'text-blue-600 font-semibold border-b-2 border-blue-600' : '' }}">
                        <i class="fas fa-home mr-1"></i> Dashboard
                    </a>
                    <a href="{{ route('user.competitions.index') }}" 
                       class="text-gray-700 hover:text-blue-600 {{ request()->routeIs('user.competitions.*') ? 'text-blue-600 font-semibold border-b-2 border-blue-600' : '' }}">
                        <i class="fas fa-trophy mr-1"></i> Lomba
                    </a>
                    <a href="{{ route('user.registrations.index') }}" 
                       class="text-gray-700 hover:text-blue-600 {{ request()->routeIs('user.registrations.*') ? 'text-blue-600 font-semibold border-b-2 border-blue-600' : '' }}">
                        <i class="fas fa-clipboard-list mr-1"></i> Daftar Saya
                    </a>
                </div>
                
                <!-- Profile Dropdown User -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" 
                            class="flex items-center space-x-2 text-gray-700 hover:text-blue-600">
                        <!-- Avatar -->
                        @if(auth()->user()->avatar_url && !str_contains(auth()->user()->avatar_url, 'ui-avatars.com'))
                            <img src="{{ auth()->user()->avatar_url }}" 
                                 alt="{{ auth()->user()->name }}"
                                 class="w-8 h-8 rounded-full border-2 border-blue-500">
                        @else
                            <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white font-bold text-sm">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                        @endif
                        <span class="hidden md:inline">{{ auth()->user()->name }}</span>
                        <i class="fas fa-chevron-down text-xs"></i>
                    </button>
                    
                    <div x-show="open" @click.away="open = false"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 z-50">
                        <div class="py-1">
                            <a href="{{ route('user.profile.edit') }}" 
                               class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-user-circle mr-2 text-blue-500"></i>
                                Profil Saya
                            </a>
                            
                            <!-- Hanya user biasa yang bisa ajukan mitra -->
                            @if(auth()->user()->role === 'user')
                            <a href="{{ route('user.mitra-request.create') }}" 
                               class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-handshake mr-2 text-green-500"></i>
                                Ajukan Mitra
                            </a>
                            @endif
                            
                            <div class="border-t border-gray-100 my-1"></div>
                            
                            <form method="POST" action="{{ route('logout') }}">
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
        </div>
    </nav>

    <!-- Notifikasi -->
    @if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 p-4 mx-4 mt-4">
        <div class="flex items-center">
            <i class="fas fa-check-circle text-green-500 mr-3"></i>
            <span class="text-green-700">{{ session('success') }}</span>
        </div>
    </div>
    @endif
    
    @if(session('error'))
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mx-4 mt-4">
        <div class="flex items-center">
            <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
            <span class="text-red-700">{{ session('error') }}</span>
        </div>
    </div>
    @endif

    <!-- Konten Utama User -->
    <main class="max-w-7xl mx-auto px-4 py-8">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>