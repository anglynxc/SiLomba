<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - @yield('title', 'Dashboard')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Custom color palette */
        :root {
            --sidebar-color: #435663;
            --sidebar-active: #344452;
            --sidebar-hover: #3c4d5a;
            --accent-color: #4f46e5;
        }
        
        /* Smooth transitions */
        .sidebar-item {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        /* Active indicator */
        .sidebar-active-indicator {
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 20px;
            background: white;
            border-radius: 0 2px 2px 0;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div class="w-20 lg:w-64 bg-[#435663] text-white transition-all duration-300 flex flex-col">
            <!-- Logo -->
            <div class="p-4 lg:p-6 border-b border-[#344452]">
                <div class="flex items-center justify-center lg:justify-start">
                    <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center">
                        <i class="fas fa-crown text-white"></i>
                    </div>
                    <div class="hidden lg:block ml-3">
                        <h1 class="text-lg font-bold">Admin Panel</h1>
                        <p class="text-white/60 text-xs mt-0.5">Management</p>
                    </div>
                </div>
            </div>
            
            <!-- Navigation -->
            <nav class="flex-1 px-2 lg:px-4 py-6 space-y-1">
                <!-- Dashboard -->
                <a href="{{ route('admin.dashboard') }}" 
                   class="sidebar-item flex flex-col lg:flex-row items-center justify-center lg:justify-start p-3 rounded-lg relative
                          {{ request()->routeIs('admin.dashboard') ? 'bg-[#344452] text-white' : 'text-white/80 hover:bg-[#3c4d5a] hover:text-white' }}">
                    @if(request()->routeIs('admin.dashboard'))
                        <div class="sidebar-active-indicator"></div>
                    @endif
                    <i class="fas fa-tachometer-alt text-lg lg:text-base lg:w-6"></i>
                    <span class="mt-1 lg:mt-0 lg:ml-3 text-xs lg:text-sm font-medium">Dashboard</span>
                </a>
                
                <!-- Users -->
                <a href="{{ route('admin.users.index') }}" 
                   class="sidebar-item flex flex-col lg:flex-row items-center justify-center lg:justify-start p-3 rounded-lg relative
                          {{ request()->routeIs('admin.users.*') ? 'bg-[#344452] text-white' : 'text-white/80 hover:bg-[#3c4d5a] hover:text-white' }}">
                    @if(request()->routeIs('admin.users.*'))
                        <div class="sidebar-active-indicator"></div>
                    @endif
                    <i class="fas fa-users text-lg lg:text-base lg:w-6"></i>
                    <span class="mt-1 lg:mt-0 lg:ml-3 text-xs lg:text-sm font-medium">User</span>
                </a>
                
                <!-- Competitions -->
                <a href="{{ route('admin.competitions.index') }}" 
                   class="sidebar-item flex flex-col lg:flex-row items-center justify-center lg:justify-start p-3 rounded-lg relative
                          {{ request()->routeIs('admin.competitions.*') ? 'bg-[#344452] text-white' : 'text-white/80 hover:bg-[#3c4d5a] hover:text-white' }}">
                    @if(request()->routeIs('admin.competitions.*'))
                        <div class="sidebar-active-indicator"></div>
                    @endif
                    <i class="fas fa-trophy text-lg lg:text-base lg:w-6"></i>
                    <span class="mt-1 lg:mt-0 lg:ml-3 text-xs lg:text-sm font-medium">Lomba</span>
                </a>
                
                <!-- Categories -->
                <a href="{{ route('admin.categories.index') }}" 
                   class="sidebar-item flex flex-col lg:flex-row items-center justify-center lg:justify-start p-3 rounded-lg relative
                          {{ request()->routeIs('admin.categories.*') ? 'bg-[#344452] text-white' : 'text-white/80 hover:bg-[#3c4d5a] hover:text-white' }}">
                    @if(request()->routeIs('admin.categories.*'))
                        <div class="sidebar-active-indicator"></div>
                    @endif
                    <i class="fas fa-tags text-lg lg:text-base lg:w-6"></i>
                    <span class="mt-1 lg:mt-0 lg:ml-3 text-xs lg:text-sm font-medium">Kategori</span>
                </a>
                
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
    <div class="relative">
        <span>Review Mitra</span>
        @if($pendingRequests > 0)
        <span class="absolute left-full ml-2 px-1.5 py-0.5 bg-red-500 text-white text-xs rounded-full -top-1">
            {{ $pendingRequests }}
        </span>
        @endif
    </div>
</a>
            </nav>
            
            <!-- User Profile & Logout -->
            <div class="border-t border-[#344452] p-4">
                <!-- User Profile -->
                <div class="flex items-center justify-center lg:justify-start mb-4">
                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-sm">
                        <span class="text-white font-semibold">{{ substr(auth()->user()->name, 0, 1) }}</span>
                    </div>
                    <div class="hidden lg:block ml-3">
                        <p class="text-sm font-medium">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-white/60 capitalize">{{ auth()->user()->role }}</p>
                    </div>
                </div>
                
                <!-- Logout -->
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" 
                            class="sidebar-item w-full flex flex-col lg:flex-row items-center justify-center lg:justify-start p-3 rounded-lg text-white/80 hover:bg-[#3c4d5a] hover:text-white">
                        <i class="fas fa-sign-out-alt text-lg lg:text-base lg:w-6"></i>
                        <span class="mt-1 lg:mt-0 lg:ml-3 text-xs lg:text-sm">Logout</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b">
                <div class="flex justify-between items-center px-6 lg:px-8 py-4">
                    <div class="flex items-center">
                        <!-- Mobile Sidebar Toggle -->
                        <button id="sidebarToggle" class="lg:hidden mr-4 text-gray-600">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        
                        <div>
                            <h1 class="text-xl lg:text-2xl font-bold text-gray-800">@yield('title', 'Dashboard')</h1>
                            <p class="text-gray-600 text-sm mt-0.5 hidden lg:block">
                                @hasSection('subtitle')
                                    @yield('subtitle')
                                @else
                                    Sistem Manajemen
                                @endif
                            </p>
                        </div>
                    </div>
                    
                    <!-- Search Bar -->
                    <div class="hidden lg:block flex-1 max-w-xl mx-8">
                        <div class="relative">
                            <input type="text" 
                                   placeholder="Search..." 
                                   class="w-full px-4 py-2 pl-10 bg-gray-100 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
                            <i class="fas fa-search absolute left-3 top-2.5 text-gray-400"></i>
                        </div>
                    </div>
                    
                    <!-- Notifications & User -->
                    <div class="flex items-center space-x-4">
                        <!-- Notifications -->
                        <button class="relative p-2 text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-lg transition">
                            <i class="fas fa-bell"></i>
                            <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                        </button>
                        
                        <!-- Mobile Search -->
                        <button class="lg:hidden p-2 text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-lg transition">
                            <i class="fas fa-search"></i>
                        </button>
                        
                        <!-- Settings -->
                        <button class="p-2 text-gray-600 hover:text-gray-800 hover:bg-gray-100 rounded-lg transition">
                            <i class="fas fa-cog"></i>
                        </button>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="flex-1 p-4 lg:p-8 overflow-auto">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            {{ session('success') }}
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="mb-6 bg-amber-50 border border-amber-200 text-amber-700 px-4 py-3 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            {{ session('warning') }}
                        </div>
                    </div>
                @endif

                @if(session('info'))
                    <div class="mb-6 bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-info-circle mr-2"></i>
                            {{ session('info') }}
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Mobile sidebar toggle
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            const sidebar = document.querySelector('[class*="bg-[#435663]"]');
            const isCollapsed = sidebar.classList.contains('w-20');
            
            if (isCollapsed) {
                sidebar.classList.remove('w-20');
                sidebar.classList.add('w-64');
            } else {
                sidebar.classList.remove('w-64');
                sidebar.classList.add('w-20');
            }
        });

        // Confirmation for actions
        function confirmAction(message) {
            return confirm(message || 'Apakah Anda yakin?');
        }

        // Auto-hide flash messages after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(function() {
                const flashMessages = document.querySelectorAll('[class*="bg-"]');
                flashMessages.forEach(function(message) {
                    if (message.textContent.includes('{{ session') || 
                        message.classList.contains('bg-emerald-50') || 
                        message.classList.contains('bg-red-50') ||
                        message.classList.contains('bg-amber-50') ||
                        message.classList.contains('bg-blue-50')) {
                        message.style.transition = 'opacity 0.3s';
                        message.style.opacity = '0';
                        setTimeout(() => message.remove(), 300);
                    }
                });
            }, 5000);
        });
    </script>
</body>
</html>