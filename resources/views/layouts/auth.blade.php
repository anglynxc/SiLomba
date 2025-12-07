<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'siLomba - Login')</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom Styles -->
    <style>
        .auth-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .card-shadow {
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        .logo-text {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
    </style>
</head>
<body class="auth-bg">
    <div class="min-h-screen flex flex-col justify-center items-center p-4">
        <!-- Logo -->
        <div class="mb-8 text-center">
            <a href="{{ url('/') }}" class="inline-block">
                <div class="flex items-center justify-center mb-4">
                    <div class="w-12 h-12 bg-white rounded-lg flex items-center justify-center shadow-lg">
                        <i class="fas fa-trophy text-2xl" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;"></i>
                    </div>
                </div>
                <h1 class="text-3xl font-bold text-white">siLomba</h1>
                <p class="text-gray-200 mt-2">Platform Lomba Terpercaya</p>
            </a>
        </div>

        <!-- Auth Card -->
        <div class="w-full max-w-md">
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                    <ul class="list-disc pl-4">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-2xl card-shadow overflow-hidden">
                <div class="p-8">
                    @yield('content')
                </div>
                
                <!-- Footer Links -->
                <div class="bg-gray-50 px-8 py-4 border-t border-gray-200">
                    @yield('auth-footer')
                    
                    <!-- Default footer jika tidak ada content -->
                    @hasSection('auth-footer')
                    @else
                        <div class="text-center text-sm text-gray-600">
                            @if(Route::currentRouteName() == 'login')
                                Belum punya akun? 
                                <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-800">
                                    Daftar di sini
                                </a>
                            @elseif(Route::currentRouteName() == 'register')
                                Sudah punya akun? 
                                <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-800">
                                    Login di sini
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
            

        </div>
    </div>

    <!-- Scripts -->
    @stack('scripts')
</body>
</html>