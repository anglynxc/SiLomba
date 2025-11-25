@extends('user.layouts.app')

@section('title', 'Ajukan Jadi Mitra - siLomba')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">Ajukan Jadi Mitra</h1>
        <p class="text-gray-600 mb-6">
            Dengan menjadi mitra, Anda dapat menyelenggarakan lomba sendiri dan menjangkau ribuan peserta.
        </p>

        <form action="{{ route('user.mitra-request.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Organisasi</label>
                <input type="text" name="organization_name" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Nama perusahaan/komunitas/organisasi">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Organisasi</label>
                <textarea name="organization_description" rows="3" required
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                          placeholder="Jelaskan tentang organisasi Anda"></textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                <input type="tel" name="phone" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                       placeholder="Nomor telepon yang dapat dihubungi">
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Alasan ingin menjadi mitra
                </label>
                <textarea name="reason" rows="4" required
                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                          placeholder="Jelaskan alasan dan rencana lomba yang ingin Anda selenggarakan..."></textarea>
            </div>

            <div class="flex space-x-4">
                <a href="{{ route('user.dashboard') }}" 
                   class="flex-1 bg-gray-300 text-gray-700 py-3 rounded-lg text-center hover:bg-gray-400 transition duration-300">
                    Batal
                </a>
                <button type="submit" 
                        class="flex-1 bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition duration-300">
                    Ajukan Sekarang
                </button>
            </div>
        </form>
    </div>
</div>
@endsection