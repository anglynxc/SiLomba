{{-- resources/views/user/mitra-request/create.blade.php --}}
@extends('layouts.user')

@section('title', 'Ajukan Jadi Mitra - siLomba')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Ajukan Jadi Mitra</h1>
        <p class="text-gray-600 mb-6">Isi form di bawah ini untuk mengajukan diri menjadi mitra penyelenggara lomba.</p>
        
        <!-- Debug Info -->
        <div class="mb-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
            <p class="text-yellow-700 text-sm">
                <i class="fas fa-bug mr-2"></i>
                Mode Debug: Form sederhana untuk testing
            </p>
        </div>
        
        <!-- Error Messages -->
        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-500"></i>
                    </div>
                    <div class="ml-3">
                        <h4 class="text-sm font-medium text-red-800">Ada kesalahan:</h4>
                        <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif
        
        @if(session('error'))
            <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                    <span class="text-red-700">{{ session('error') }}</span>
                </div>
            </div>
        @endif
        
        <!-- Form Sederhana -->
        <form action="{{ route('user.mitra-request.store') }}" method="POST">
            @csrf
            
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Nama Organisasi/Institusi <span class="text-red-500">*</span>
                </label>
                <input type="text" name="organization_name" 
                       value="{{ old('organization_name') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                       placeholder="Contoh: Universitas ABC"
                       required>
                <p class="mt-1 text-xs text-gray-500">Nama lengkap organisasi atau institusi Anda</p>
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Deskripsi Organisasi (Opsional)
                </label>
                <textarea name="organization_description" rows="2"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                          placeholder="Deskripsi singkat tentang organisasi...">{{ old('organization_description') }}</textarea>
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Alasan ingin menjadi mitra <span class="text-red-500">*</span>
                </label>
                <textarea name="reason" rows="4"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                          placeholder="Jelaskan mengapa Anda ingin menjadi mitra dan rencana lomba yang akan dibuat..."
                          required>{{ old('reason') }}</textarea>
                <p class="mt-1 text-xs text-gray-500">Minimal 10 karakter</p>
            </div>
            
            <!-- Button -->
            <div class="flex justify-between items-center">
                <a href="{{ route('user.dashboard') }}" 
                   class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition duration-200">
                    Kembali
                </a>
                <button type="submit" 
                        class="px-8 py-2 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-lg font-semibold hover:from-green-700 hover:to-emerald-700 transition duration-200">
                    <i class="fas fa-paper-plane mr-2"></i>Ajukan Sekarang
                </button>
            </div>
        </form>
    </div>
    
    <!-- Info -->
    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-xl p-6">
        <h3 class="text-lg font-semibold text-blue-800 mb-3 flex items-center">
            <i class="fas fa-info-circle mr-2"></i> Proses Pengajuan
        </h3>
        <ol class="space-y-3 text-blue-700 list-decimal list-inside">
            <li>Isi form pengajuan</li>
            <li>Admin akan memverifikasi dalam 1-3 hari kerja</li>
            <li>Cek status pengajuan di halaman status</li>
            <li>Jika disetujui, Anda akan menjadi mitra dan bisa membuat lomba</li>
        </ol>
    </div>
</div>
@endsection