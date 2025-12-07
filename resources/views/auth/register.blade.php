@extends('layouts.auth')

@section('title', 'Daftar - siLomba')

@section('content')
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-2">Buat Akun Baru</h2>
    <p class="text-gray-600 text-center mb-6">Bergabung dengan ribuan peserta lomba</p>
    
    <form method="POST" action="{{ route('register') }}">
        @csrf
        
        <!-- Nama Lengkap -->
        <div class="mb-4">
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-user mr-2 text-gray-500"></i>
                Nama Lengkap
            </label>
            <input type="text" 
                   id="name" 
                   name="name" 
                   value="{{ old('name') }}"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                   placeholder="Nama lengkap"
                   required
                   autofocus>
            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        
        <!-- Email -->
        <div class="mb-4">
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
                   required>
            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        
        <!-- Telepon -->
        <div class="mb-4">
            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-phone mr-2 text-gray-500"></i>
                Nomor Telepon
            </label>
            <input type="text" 
                   id="phone" 
                   name="phone" 
                   value="{{ old('phone') }}"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                   placeholder="081234567890"
                   required>
            @error('phone')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        
        <!-- Password -->
        <div class="mb-4">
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
            <p class="mt-1 text-xs text-gray-500">Minimal 8 karakter</p>
        </div>
        
        <!-- Confirm Password -->
        <div class="mb-6">
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                <i class="fas fa-lock mr-2 text-gray-500"></i>
                Konfirmasi Password
            </label>
            <input type="password" 
                   id="password_confirmation" 
                   name="password_confirmation" 
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-200"
                   placeholder="••••••••"
                   required>
            @error('password_confirmation')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        
        <!-- Terms & Conditions -->
        <div class="mb-6">
            <div class="flex items-start">
                <input type="checkbox" 
                       id="terms" 
                       name="terms"
                       class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded mt-1">
                <label for="terms" class="ml-2 text-sm text-gray-700">
                    Saya setuju dengan 
                    <a href="#" class="text-blue-600 hover:text-blue-800">Syarat & Ketentuan</a>
                    dan
                    <a href="#" class="text-blue-600 hover:text-blue-800">Kebijakan Privasi</a>
                    siLomba
                </label>
            </div>
            @error('terms')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
        
        <!-- Submit Button -->
        <button type="submit" 
                class="w-full bg-gradient-to-r from-green-600 to-green-700 text-white py-3 px-4 rounded-lg font-semibold hover:from-green-700 hover:to-green-800 transition duration-200 shadow-md hover:shadow-lg">
            <i class="fas fa-user-plus mr-2"></i>
            Daftar Sekarang
        </button>
        
        <!-- Login Link -->
        <div class="mt-6 text-center text-sm text-gray-600">
            Sudah punya akun? 
            <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-800 ml-1">
                Login di sini
            </a>
        </div>
    </form>
@endsection

@section('auth-footer')
    <div class="text-center text-sm text-gray-600">
        Dengan mendaftar, Anda dapat mengikuti berbagai lomba, 
        membuat permintaan menjadi mitra, dan mengelola pendaftaran dengan mudah.
    </div>
@endsection