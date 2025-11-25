<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - siLomba</title>
    
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
      <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('mitra.dashboard') }}" class="text-xl font-bold text-blue-600">
                        siLomba Mitra
                    </a>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-500 hover:text-gray-700">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="py-6">
        @yield('content')
    </main>

    <script>
        function toggleLocationField() {
            const typeSelect = document.querySelector('select[name="type"]');
            const locationField = document.getElementById('location-field');
            
            if (typeSelect) {
                typeSelect.addEventListener('change', function() {
                    if (this.value && this.value !== 'online') {
                        locationField.classList.remove('hidden');
                    } else {
                        locationField.classList.add('hidden');
                    }
                });
            }
        }
        
        document.addEventListener('DOMContentLoaded', toggleLocationField);
    </script>
</body>
</html>