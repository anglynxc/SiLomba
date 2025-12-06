<!-- resources/views/admin/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - @yield('title', 'Dashboard')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js (hanya untuk dashboard) -->
    @if(request()->routeIs('admin.dashboard'))
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @endif
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-gradient-to-b from-blue-800 to-blue-900 text-white shadow-xl">
            <div class="p-6 border-b border-blue-700">
                <h1 class="text-xl font-bold flex items-center">
                    <i class="fas fa-crown mr-2 text-yellow-400"></i>
                    Admin Panel
                </h1>
                <p class="text-blue-200 text-sm mt-1">siLomba Management</p>
            </div>
            
            <nav class="mt-6 space-y-1">
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center px-6 py-3 text-blue-100 hover:bg-blue-700 transition duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-blue-700 border-r-4 border-yellow-400' : '' }}">
                    <i class="fas fa-tachometer-alt w-5 text-center"></i>
                    <span class="ml-3">Dashboard</span>
                </a>
                
                <!-- HANYA 4 MENU -->
                <div class="px-6 pt-4">
                    <p class="text-xs font-semibold text-blue-300 uppercase tracking-wider mb-3">Menu Admin</p>
                </div>
                
                <!-- 1. Kelola User -->
                <a href="{{ route('admin.users.index') }}" 
                   class="flex items-center px-6 py-3 text-blue-100 hover:bg-blue-700 transition duration-200 {{ request()->routeIs('admin.users.*') ? 'bg-blue-700 border-r-4 border-yellow-400' : '' }}">
                    <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-users text-xs"></i>
                    </div>
                    <span class="flex-1">Kelola User</span>
                </a>
                
                <!-- 2. Kelola Lomba -->
                <a href="{{ route('admin.competitions.index') }}" 
                   class="flex items-center px-6 py-3 text-blue-100 hover:bg-blue-700 transition duration-200 {{ request()->routeIs('admin.competitions.*') ? 'bg-blue-700 border-r-4 border-yellow-400' : '' }}">
                    <div class="w-8 h-8 bg-green-600 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-trophy text-xs"></i>
                    </div>
                    <span class="flex-1">Kelola Lomba</span>
                </a>
                
                <!-- 3. Kelola Kategori -->
                <a href="{{ route('admin.categories.index') }}" 
                   class="flex items-center px-6 py-3 text-blue-100 hover:bg-blue-700 transition duration-200 {{ request()->routeIs('admin.categories.*') ? 'bg-blue-700 border-r-4 border-yellow-400' : '' }}">
                    <div class="w-8 h-8 bg-yellow-600 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-tags text-xs"></i>
                    </div>
                    <span class="flex-1">Kelola Kategori</span>
                </a>
                
      <!-- Di bagian sidebar -->
<!-- 4. Review Mitra -->
@php
    $pendingRequests = App\Models\MitraRequest::where('status', 'pending')->count();
@endphp
<a href="{{ route('admin.mitra-requests.pending') }}" 
   class="flex items-center px-6 py-3 text-blue-100 hover:bg-blue-700 transition duration-200 {{ request()->routeIs('admin.mitra-requests.*') ? 'bg-blue-700 border-r-4 border-yellow-400' : '' }}">
    <div class="w-8 h-8 bg-orange-600 rounded-full flex items-center justify-center mr-3 relative">
        <i class="fas fa-clock text-xs"></i>
        @if($pendingRequests > 0)
        <span class="absolute -top-1 -right-1 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center">
            {{ $pendingRequests }}
        </span>
        @endif
    </div>
    <div class="flex-1">
        <span>Review Mitra</span>
        @if($pendingRequests > 0)
        <span class="text-xs text-red-300 block">{{ $pendingRequests }} pending</span>
        @endif
    </div>
</a>
            </nav>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b">
                <div class="flex justify-between items-center px-8 py-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800">@yield('title', 'Dashboard')</h1>
                        @hasSection('subtitle')
                        <p class="text-gray-600 text-sm mt-1">@yield('subtitle')</p>
                        @endif
                    </div>
                    
                    <!-- User Dropdown -->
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
                                <!-- HOME - ke landing page utama -->
                                <a href="{{ url('/') }}" 
                                   class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-home mr-2 text-gray-400"></i>
                                    Home
                                </a>
                                
                                <!-- PROFIL SAYA - ke halaman edit profil user -->
                                <a href="{{ route('user.profile.edit') }}" 
                                   class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-user mr-2 text-gray-400"></i>
                                    Profil Saya
                                </a>
                                
                                <div class="border-t border-gray-100"></div>
                                
                                <!-- LOGOUT -->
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

            <!-- Main Content -->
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

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Alpine.js -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <script>
        // Auto-hide flash messages
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                const flashMessages = document.querySelectorAll('[class*="bg-"] p-4');
                flashMessages.forEach(msg => {
                    msg.style.transition = 'opacity 0.5s';
                    msg.style.opacity = '0';
                    setTimeout(() => msg.remove(), 500);
                });
            }, 5000);
        });
    </script>
    
    @stack('scripts')
</body>
</html>