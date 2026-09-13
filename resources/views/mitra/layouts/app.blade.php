<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mitra - @yield('title', 'SiLomba')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        .sidebar-fixed {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: 16rem;
            z-index: 40;
            transform: translateX(-100%);
            transition: transform 0.3s ease-in-out;
        }
        
        .sidebar-fixed.active {
            transform: translateX(0);
        }
        
        .content-with-sidebar {
            margin-left: 0;
            width: 100%;
            transition: margin-left 0.3s ease-in-out;
        }
        
        @media (min-width: 1024px) {
            .sidebar-fixed {
                transform: translateX(0);
            }
            
            .content-with-sidebar {
                margin-left: 16rem;
                width: calc(100% - 16rem);
            }
        }
        
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 30;
        }
        
        .sidebar-overlay.active {
            display: block;
        }
        
        .mobile-bottom-nav {
            display: none;
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            border-top: 1px solid #e5e7eb;
            z-index: 40;
            box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.1);
        }
        
        @media (max-width: 1023px) {
            .mobile-bottom-nav {
                display: flex;
            }
            
            .content-with-sidebar {
                padding-bottom: 64px;
            }
        }
        
        .dropdown-menu {
            display: none;
            position: absolute;
            right: 0;
            margin-top: 0.5rem;
            width: 12rem;
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            border: 1px solid #e5e7eb;
            z-index: 50;
        }
        
        .dropdown-menu.active {
            display: block;
        }
        
        .mobile-dropdown-menu {
            display: none;
            position: absolute;
            bottom: 100%;
            right: 0;
            margin-bottom: 0.5rem;
            width: 10rem;
            background: white;
            border-radius: 0.5rem;
            box-shadow: 0 -4px 6px -1px rgba(0, 0, 0, 0.1), 0 -2px 4px -1px rgba(0, 0, 0, 0.06);
            border: 1px solid #e5e7eb;
            z-index: 50;
        }
        
        .mobile-dropdown-menu.active {
            display: block;
        }
        
        @supports (-webkit-touch-callout: none) {
            .min-h-screen {
                min-height: -webkit-fill-available;
            }
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="sidebar-overlay lg:hidden" id="sidebarOverlay"></div>
    
    <div class="flex min-h-screen">
        <div class="sidebar-fixed bg-white border-r-2 border-green-200 text-gray-800 shadow-xl lg:shadow-none" id="sidebar">
            <div class="p-6 border-b-2 border-green-200 flex justify-between items-center lg:block">
                <div>
                    <h1 class="text-xl font-bold flex items-center">
                        <i class="fas fa-handshake mr-2 text-green-600"></i>
                        Mitra Panel
                    </h1>
                    <p class="text-green-600 text-sm mt-1">SiLomba Partners</p>
                </div>
                <button class="lg:hidden text-gray-500 hover:text-gray-700" onclick="toggleSidebar()">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <nav class="mt-6 space-y-1">
                <a href="{{ route('mitra.dashboard') }}"
                   class="flex items-center px-6 py-3 transition duration-200
                          {{ request()->routeIs('mitra.dashboard') 
                             ? 'bg-green-50 text-green-900 rounded-l-2xl ml-3 border-l-4 border-green-500' 
                             : 'text-gray-700 hover:bg-green-50 hover:text-green-800 hover:border-l-4 hover:border-green-300' }}"
                   onclick="closeSidebarOnMobile()">

                    <div class="w-8 h-8
                        {{ request()->routeIs('mitra.dashboard') 
                           ? 'bg-green-100 text-green-700'
                           : 'bg-gray-100 text-gray-600' }}
                        rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-tachometer-alt text-xs"></i>
                    </div>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('mitra.competitions.index') }}"
                   class="flex items-center px-6 py-3 transition duration-200
                          {{ request()->routeIs('mitra.competitions.*') 
                             ? 'bg-green-50 text-green-900 rounded-l-2xl ml-3 border-l-4 border-green-500' 
                             : 'text-gray-700 hover:bg-green-50 hover:text-green-800 hover:border-l-4 hover:border-green-300' }}"
                   onclick="closeSidebarOnMobile()">

                    <div class="w-8 h-8
                        {{ request()->routeIs('mitra.competitions.*') 
                           ? 'bg-green-100 text-green-700' 
                           : 'bg-gray-100 text-gray-600' }}
                        rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-trophy text-xs"></i>
                    </div>
                    <span>Lomba Saya</span>
                </a>

                <a href="{{ route('mitra.registrations.index') }}"
                   class="flex items-center px-6 py-3 transition duration-200
                          {{ request()->routeIs('mitra.registrations.*') 
                             ? 'bg-green-50 text-green-900 rounded-l-2xl ml-3 border-l-4 border-green-500' 
                             : 'text-gray-700 hover:bg-green-50 hover:text-green-800 hover:border-l-4 hover:border-green-300' }}"
                   onclick="closeSidebarOnMobile()">
                    
                    <div class="w-8 h-8
                        {{ request()->routeIs('mitra.registrations.*') 
                           ? 'bg-green-100 text-green-700' 
                           : 'bg-gray-100 text-gray-600' }}
                        rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-clipboard-list text-xs"></i>
                    </div>
                    <span>Pendaftaran</span>
                </a>

                @if(auth()->user()->organization)
                <div class="px-6 py-3 mt-8 border-t border-gray-100">
                    <p class="text-xs text-green-600 uppercase tracking-wider mb-1">Organisasi</p>
                    <p class="text-sm font-medium text-gray-700 truncate">{{ auth()->user()->organization }}</p>
                </div>
                @endif
                
                <div class="lg:hidden px-6 py-4 border-t border-gray-100 mt-auto">
                    <form action="{{ route('logout') }}" method="POST" id="sidebarLogoutForm">
                        @csrf
                        <button type="button" onclick="confirmLogout()" 
                                class="flex items-center w-full px-4 py-2 text-red-600 hover:bg-red-50 rounded-lg transition duration-200">
                            <i class="fas fa-sign-out-alt mr-3"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                </div>
            </nav>
        </div>

        <div class="content-with-sidebar flex-1 flex flex-col">
            <header class="bg-white shadow-sm border-b sticky top-0 z-20">
                <div class="flex justify-between items-center px-4 sm:px-6 lg:px-8 py-3 sm:py-4">
                    <div class="flex items-center">
                        <button class="lg:hidden mr-3 text-gray-600 hover:text-gray-800" onclick="toggleSidebar()">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        
                        <div>
                            <h1 class="text-lg sm:text-xl lg:text-2xl font-bold text-gray-800">
                                @yield('title', 'Dashboard')
                            </h1>
                            @hasSection('subtitle')
                            <p class="text-xs sm:text-sm text-gray-600 mt-0.5">@yield('subtitle')</p>
                            @endif
                        </div>
                    </div>
                    
                    <div class="hidden lg:block relative" id="profileDropdown">
                        <button class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-100 transition duration-200"
                                onclick="toggleProfileDropdown()">
                            <div class="text-right">
                                <p class="text-sm font-medium text-gray-700">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500">Mitra</p>
                            </div>
                            <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-green-600 rounded-full flex items-center justify-center">
                                @if(auth()->user()->avatar)
                                    <img src="{{ auth()->user()->avatar_url }}" 
                                         alt="{{ auth()->user()->name }}"
                                         class="w-full h-full rounded-full object-cover"
                                         onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=10b981&color=fff&size=100'">
                                @else
                                    <span class="text-white font-semibold">
                                        {{ substr(auth()->user()->name, 0, 1) }}
                                    </span>
                                @endif
                            </div>
                            <i class="fas fa-chevron-down text-gray-400 text-sm"></i>
                        </button>
                        
                        <div class="dropdown-menu" id="profileMenu">
                            <div class="py-1">
                                <a href="{{ url('/') }}" 
                                   class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-home mr-2 text-gray-400"></i>
                                    Home
                                </a>
                                
                                <a href="{{ route('mitra.dashboard') }}" 
                                   class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-tachometer-alt mr-2 text-gray-400"></i>
                                    Dashboard
                                </a>
                                
                                @if(auth()->user()->organization)
                                <div class="px-4 py-2 text-xs text-gray-500 border-t border-gray-100 mt-1 pt-2">
                                    <p class="font-medium">Organisasi:</p>
                                    <p class="truncate">{{ auth()->user()->organization }}</p>
                                </div>
                                @endif
                                
                                <div class="border-t border-gray-100"></div>
                                
                                <button type="button" onclick="confirmLogout()" 
                                        class="flex items-center w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                    <i class="fas fa-sign-out-alt mr-2"></i>
                                    Logout
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <div class="lg:hidden">
                        <div class="flex items-center space-x-2">
                            <div class="text-right hidden sm:block">
                                <p class="text-sm font-medium text-gray-700">{{ Str::limit(auth()->user()->name, 15) }}</p>
                                <p class="text-xs text-gray-500">Mitra</p>
                            </div>
                            <div class="w-9 h-9 bg-gradient-to-r from-green-500 to-green-600 rounded-full flex items-center justify-center">
                                @if(auth()->user()->avatar)
                                    <img src="{{ auth()->user()->avatar_url }}" 
                                         alt="{{ auth()->user()->name }}"
                                         class="w-full h-full rounded-full object-cover"
                                         onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=10b981&color=fff&size=100'">
                                @else
                                    <span class="text-white font-semibold">
                                        {{ substr(auth()->user()->name, 0, 1) }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 overflow-auto">
                @if(session('success'))
                    <div class="mb-4 sm:mb-6 bg-green-50 border-l-4 border-green-500 text-green-700 p-3 sm:p-4 rounded-r-lg">
                        <div class="flex items-start">
                            <i class="fas fa-check-circle mr-3 text-green-500 mt-0.5"></i>
                            <div>
                                <p class="font-medium text-sm sm:text-base">Berhasil!</p>
                                <p class="text-xs sm:text-sm mt-0.5">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 sm:mb-6 bg-red-50 border-l-4 border-red-500 text-red-700 p-3 sm:p-4 rounded-r-lg">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-circle mr-3 text-red-500 mt-0.5"></i>
                            <div>
                                <p class="font-medium text-sm sm:text-base">Error!</p>
                                <p class="text-xs sm:text-sm mt-0.5">{{ session('error') }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                @if(session('info'))
                    <div class="mb-4 sm:mb-6 bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-3 sm:p-4 rounded-r-lg">
                        <div class="flex items-start">
                            <i class="fas fa-info-circle mr-3 text-blue-500 mt-0.5"></i>
                            <p class="text-xs sm:text-sm">{{ session('info') }}</p>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
        
        <nav class="mobile-bottom-nav">
            <div class="flex justify-around items-center w-full py-2">
                <a href="{{ route('mitra.dashboard') }}" 
                   class="flex flex-col items-center px-2 py-1 rounded-lg transition duration-200 {{ request()->routeIs('mitra.dashboard') ? 'text-green-600' : 'text-gray-500' }}">
                    <i class="fas fa-tachometer-alt text-lg mb-1"></i>
                    <span class="text-xs font-medium">Dashboard</span>
                </a>
                
                <a href="{{ route('mitra.competitions.index') }}" 
                   class="flex flex-col items-center px-2 py-1 rounded-lg transition duration-200 {{ request()->routeIs('mitra.competitions.*') ? 'text-green-600' : 'text-gray-500' }}">
                    <i class="fas fa-trophy text-lg mb-1"></i>
                    <span class="text-xs font-medium">Lomba</span>
                </a>
                
                <a href="{{ route('mitra.registrations.index') }}" 
                   class="flex flex-col items-center px-2 py-1 rounded-lg transition duration-200 {{ request()->routeIs('mitra.registrations.*') ? 'text-green-600' : 'text-gray-500' }}">
                    <i class="fas fa-clipboard-list text-lg mb-1"></i>
                    <span class="text-xs font-medium">Daftar</span>
                </a>
                
                <div class="relative">
                    <button class="flex flex-col items-center px-2 py-1 rounded-lg transition duration-200 text-gray-500"
                            onclick="toggleMobileProfileMenu()">
                        <i class="fas fa-user text-lg mb-1"></i>
                        <span class="text-xs font-medium">Profil</span>
                    </button>
                    
                    <div class="mobile-dropdown-menu" id="mobileProfileMenu">
                        <div class="py-2">
                            <a href="{{ url('/') }}" class="flex items-center px-3 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-home mr-2 text-gray-400"></i>
                                Home
                            </a>
                            <a href="{{ route('user.profile.edit') }}" class="flex items-center px-3 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                <i class="fas fa-user-edit mr-2 text-gray-400"></i>
                                Edit Profil
                            </a>
                            <button type="button" onclick="confirmLogout()" 
                                    class="flex items-center w-full text-left px-3 py-2 text-sm text-red-600 hover:bg-gray-100">
                                <i class="fas fa-sign-out-alt mr-2"></i>
                                Logout
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            
            if (sidebar && overlay) {
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
                
                if (sidebar.classList.contains('active')) {
                    document.body.style.overflow = 'hidden';
                } else {
                    document.body.style.overflow = '';
                }
            }
        }
        
        function closeSidebarOnMobile() {
            if (window.innerWidth < 1024) {
                toggleSidebar();
            }
        }
        
        function toggleProfileDropdown() {
            const menu = document.getElementById('profileMenu');
            if (menu) {
                menu.classList.toggle('active');
            }
        }
        
        function toggleMobileProfileMenu() {
            const menu = document.getElementById('mobileProfileMenu');
            if (menu) {
                menu.classList.toggle('active');
            }
        }
        
        function confirmLogout() {
            if (confirm('Apakah Anda yakin ingin logout?')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '{{ route("logout") }}';
                
                const csrfToken = document.createElement('input');
                csrfToken.type = 'hidden';
                csrfToken.name = '_token';
                csrfToken.value = '{{ csrf_token() }}';
                
                form.appendChild(csrfToken);
                document.body.appendChild(form);
                form.submit();
            }
        }
        
        document.addEventListener('click', function(event) {
            const profileDropdown = document.getElementById('profileDropdown');
            const profileMenu = document.getElementById('profileMenu');
            
            if (profileDropdown && profileMenu && 
                !profileDropdown.contains(event.target) && 
                profileMenu.classList.contains('active')) {
                profileMenu.classList.remove('active');
            }
            
            const mobileMenu = document.getElementById('mobileProfileMenu');
            const mobileMenuBtn = document.querySelector('[onclick="toggleMobileProfileMenu()"]');
            
            if (mobileMenu && mobileMenuBtn &&
                !mobileMenuBtn.contains(event.target) &&
                mobileMenu.classList.contains('active')) {
                mobileMenu.classList.remove('active');
            }
            
            const overlay = document.getElementById('sidebarOverlay');
            if (overlay && overlay.contains(event.target)) {
                toggleSidebar();
            }
        });
        
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                const sidebar = document.getElementById('sidebar');
                if (sidebar && sidebar.classList.contains('active')) {
                    toggleSidebar();
                }
                
                const profileMenu = document.getElementById('profileMenu');
                if (profileMenu && profileMenu.classList.contains('active')) {
                    profileMenu.classList.remove('active');
                }
                
                const mobileMenu = document.getElementById('mobileProfileMenu');
                if (mobileMenu && mobileMenu.classList.contains('active')) {
                    mobileMenu.classList.remove('active');
                }
            }
        });
        
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1024) {
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebarOverlay');
                
                if (sidebar && sidebar.classList.contains('active')) {
                    sidebar.classList.remove('active');
                }
                
                if (overlay && overlay.classList.contains('active')) {
                    overlay.classList.remove('active');
                }
                
                document.body.style.overflow = '';
            }
        });
        
        document.addEventListener('DOMContentLoaded', function() {
            const profileMenu = document.getElementById('profileMenu');
            const mobileMenu = document.getElementById('mobileProfileMenu');
            
            if (profileMenu) profileMenu.classList.remove('active');
            if (mobileMenu) mobileMenu.classList.remove('active');
            
            const overlay = document.getElementById('sidebarOverlay');
            if (overlay) {
                overlay.addEventListener('click', toggleSidebar);
            }
        });
    </script>
    
    @stack('scripts')
</body>
</html>