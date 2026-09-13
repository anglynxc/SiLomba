<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SiLomba')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Alpine.js (optional, untuk interaktivitas) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    @stack('styles')
</head>
<body class="bg-gray-50">
    <!-- Header/Navigation -->
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-trophy text-white"></i>
                        </div>
                        <span class="text-xl font-bold text-gray-800">SiLomba</span>
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('public.competitions.index') }}" 
                       class="text-gray-700 hover:text-blue-600 font-medium {{ request()->routeIs('public.competitions*') ? 'text-blue-600' : '' }}">
                        <i class="fas fa-trophy mr-1"></i> Lomba
                    </a>
                    
                    @auth
                   <div x-show="open" @click.away="open = false" 
     class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50">
    
    <!-- Dashboard Link (sudah ada route 'dashboard' dari web.php) -->
    <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
        <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
    </a>
    
    <!-- Profile Link - hanya untuk user biasa -->
    @if(auth()->user()->role === 'user')
        <a href="{{ route('user.profile.edit') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
            <i class="fas fa-user-circle mr-2"></i> Profil
        </a>
    @else
        <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
            <i class="fas fa-user-circle mr-2"></i> Profil
        </a>
    @endif
    
    <hr class="my-2">
    
    <!-- Logout -->
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="block w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
            <i class="fas fa-sign-out-alt mr-2"></i> Logout
        </button>
    </form>
</div>
                    @else
                        <div class="flex items-center space-x-4">
                            <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600">
                                <i class="fas fa-sign-in-alt mr-1"></i> Login
                            </a>
                            <a href="{{ route('register') }}" 
                               class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-4 py-2 rounded-lg">
                                <i class="fas fa-user-plus mr-1"></i> Daftar
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="flex flex-col md:flex-row justify-between items-center">
                <div class="mb-4 md:mb-0">
                    <a href="{{ url('/') }}" class="flex items-center space-x-2">
                        <div class="w-8 h-8 bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg flex items-center justify-center">
                            <i class="fas fa-trophy text-white"></i>
                        </div>
                        <span class="text-xl font-bold text-gray-800">SiLomba</span>
                    </a>
                    <p class="text-gray-600 mt-2">Platform lomba terpercaya untuk mengasah bakat dan kemampuan.</p>
                </div>
                
                <div class="text-gray-600">
                    <p>&copy; {{ date('Y') }} SiLomba. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Simple JS untuk dropdown dan interaksi
        document.addEventListener('DOMContentLoaded', function() {
            // Close dropdowns when clicking outside
            document.addEventListener('click', function(event) {
                if (!event.target.matches('.dropdown-button')) {
                    const dropdowns = document.querySelectorAll('.dropdown-menu');
                    dropdowns.forEach(function(dropdown) {
                        dropdown.classList.add('hidden');
                    });
                }
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>