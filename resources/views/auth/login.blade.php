@extends('layouts.auth')

@section('title', 'Login - SiLomba')

@section('content')
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-2">Login ke Akun</h2>
    <p class="text-gray-600 text-center mb-6">Masukkan kredensial Anda untuk masuk</p>
    
    <form method="POST" action="{{ route('login') }}">
        @csrf
        
        <!-- Email -->
        <div class="mb-6">
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-envelope mr-2 text-gray-500"></i>
                Email
            </label>
            <input type="email" 
                   id="email" 
                   name="email" 
                   value="{{ old('email') }}"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                   placeholder="nama@email.com"
                   required
                   autofocus>
            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        
        <!-- Password -->
        <div class="mb-6">
            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-lock mr-2 text-gray-500"></i>
                Password
            </label>
            <input type="password" 
                   id="password" 
                   name="password" 
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                   placeholder="••••••••"
                   required>
            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        
        <!-- Remember Me -->
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center">
                <input type="checkbox" 
                       id="remember" 
                       name="remember"
                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                <label for="remember" class="ml-2 text-sm text-gray-700">
                    Ingat saya
                </label>
            </div>
            
            <!-- Forgot Password (opsional nanti) -->
            {{-- <a href="#" class="text-sm text-blue-600 hover:text-blue-800">
                Lupa password?
            </a> --}}
        </div>
        
        <!-- Submit Button -->
        <button type="submit" 
                class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white py-3 px-4 rounded-lg font-semibold hover:from-green-700 hover:to-green-800 transition duration-200 shadow-md hover:shadow-lg">
            <i class="fas fa-sign-in-alt mr-2"></i>
            Login
        </button>

        
        <!-- Register Link -->
        <div class="mt-6 text-center text-sm text-gray-600">
            Belum punya akun? 
            <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-800 ml-1">
                Daftar sekarang
            </a>
        </div>
    </form>
@endsection

@section('auth-footer')
    <div class="text-center text-sm text-gray-600">
        Dengan login, Anda menyetujui 
        <a href="#" class="text-blue-600 hover:text-blue-800">Syarat & Ketentuan</a>
        dan
        <a href="#" class="text-blue-600 hover:text-blue-800">Kebijakan Privasi</a>
    </div>
@endsection