<!-- resources/views/mitra/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mitra - @yield('title', 'siLomba')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <!-- Sidebar -->
    <div class="flex">
        <div class="w-64 bg-green-800 text-white min-h-screen">
            <div class="p-4">
                <h1 class="text-2xl font-bold">siLomba Mitra</h1>
                <p class="text-green-200 text-sm">{{ auth()->user()->organization }}</p>
            </div>
            <nav class="mt-6">
                <a href="{{ route('mitra.dashboard') }}" 
                   class="block py-2 px-4 hover:bg-green-700 {{ request()->routeIs('mitra.dashboard') ? 'bg-green-700' : '' }}">
                   <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                </a>
                <a href="{{ route('mitra.competitions.index') }}" 
                   class="block py-2 px-4 hover:bg-green-700 {{ request()->routeIs('mitra.competitions.*') ? 'bg-green-700' : '' }}">
                   <i class="fas fa-trophy mr-2"></i>Lomba Saya
                </a>
                <a href="{{ route('mitra.registrations.index') }}" 
                   class="block py-2 px-4 hover:bg-green-700 {{ request()->routeIs('mitra.registrations.*') ? 'bg-green-700' : '' }}">
                   <i class="fas fa-clipboard-list mr-2"></i>Pendaftaran
                </a>
                <form method="POST" action="{{ route('logout') }}" class="mt-4">
                    @csrf
                    <button type="submit" class="w-full text-left block py-2 px-4 hover:bg-green-700">
                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                    </button>
                </form>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1">
            <!-- Top Bar -->
            <header class="bg-white shadow">
                <div class="flex justify-between items-center px-6 py-4">
                    <h2 class="text-xl font-semibold">@yield('title', 'Dashboard')</h2>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-700">Halo, {{ auth()->user()->name }}</span>
                        <img src="{{ auth()->user()->avatar ?: 'https://via.placeholder.com/40' }}" 
                             alt="Avatar" class="w-8 h-8 rounded-full">
                    </div>
                </div>
            </header>

            <!-- Content -->
            <main class="p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>