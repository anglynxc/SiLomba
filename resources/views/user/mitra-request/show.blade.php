{{-- resources/views/user/mitra-request/show.blade.php --}}
@extends('layouts.user')

@section('title', 'Status Pengajuan Mitra - siLomba')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-8">
        <h1 class="text-2xl font-bold text-gray-800 mb-2">Status Pengajuan Mitra</h1>
        
        {{-- Session messages --}}
        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-r-lg">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-3"></i>
                    <span class="text-green-700">{{ session('success') }}</span>
                </div>
            </div>
        @endif
        
        {{-- ... kode session lainnya tetap ... --}}
        
        @if(!$mitraRequest)
            {{-- Tidak ada pengajuan --}}
            <div class="text-center py-12">
                {{-- ... kode tetap ... --}}
            </div>
        @else
            {{-- Ada pengajuan --}}
            <div class="mb-8">
                {{-- Status Badge --}}
                <div class="inline-block mb-6">
                    @if($mitraRequest->status == 'pending')
                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-800">
                            <i class="fas fa-clock mr-2"></i>Menunggu Persetujuan
                        </span>
                    @elseif($mitraRequest->status == 'approved')
                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-green-100 text-green-800">
                            <i class="fas fa-check-circle mr-2"></i>Disetujui
                        </span>
                    @elseif($mitraRequest->status == 'rejected')
                        <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold bg-red-100 text-red-800">
                            <i class="fas fa-times-circle mr-2"></i>Ditolak
                        </span>
                    @endif
                </div>
                
                {{-- Timeline Status --}}
                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Progress Pengajuan</h3>
                    <div class="flex items-center">
                        <div class="flex-1">
                            {{-- ... timeline code tetap ... --}}
                        </div>
                    </div>
                </div>
                
                {{-- Detail Pengajuan --}}
                <div class="bg-gray-50 rounded-lg p-6 mb-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Detail Pengajuan</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Nama Organisasi</p>
                            <p class="font-medium text-gray-900 break-words">{{ $mitraRequest->organization_name }}</p>
                        </div>
                        
                        <div>
                            <p class="text-sm text-gray-500 mb-1">Tanggal Pengajuan</p>
                            <p class="font-medium text-gray-900">{{ $mitraRequest->created_at->format('d M Y H:i') }}</p>
                        </div>
                        
                        {{-- PERBAIKAN DISINI: Alasan Pengajuan dengan word-wrap --}}
                        <div class="md:col-span-2">
                            <p class="text-sm text-gray-500 mb-2">Alasan Pengajuan</p>
                            <div class="bg-white rounded-lg border border-gray-200 p-4">
                                <p class="text-gray-900 whitespace-pre-wrap break-words leading-relaxed">
                                    {{ $mitraRequest->reason }}
                                </p>
                            </div>
                        </div>
                        
                        {{-- Deskripsi Organisasi --}}
                        @if($mitraRequest->organization_description)
                            <div class="md:col-span-2">
                                <p class="text-sm text-gray-500 mb-2">Deskripsi Organisasi</p>
                                <div class="bg-white rounded-lg border border-gray-200 p-4">
                                    <p class="text-gray-900 whitespace-pre-wrap break-words leading-relaxed">
                                        {{ $mitraRequest->organization_description }}
                                    </p>
                                </div>
                            </div>
                        @endif
                        
                        {{-- Alasan Penolakan --}}
                        @if($mitraRequest->status == 'rejected' && $mitraRequest->rejection_reason)
                            <div class="md:col-span-2">
                                <p class="text-sm text-gray-500 mb-2">Alasan Penolakan</p>
                                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                                    <p class="text-red-700 whitespace-pre-wrap break-words leading-relaxed">
                                        {{ $mitraRequest->rejection_reason }}
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                
                {{-- Actions --}}
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                    @if($mitraRequest->status == 'pending')
                        <div class="flex-1">
                            <p class="text-gray-600 text-sm sm:text-base">
                                <i class="fas fa-info-circle mr-1"></i>
                                Pengajuan Anda sedang diproses oleh admin. Silakan tunggu.
                            </p>
                        </div>
                        <a href="{{ route('user.dashboard') }}" 
                           class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition duration-200 whitespace-nowrap">
                            Kembali ke Dashboard
                        </a>
                    @elseif($mitraRequest->status == 'rejected')
                        <div class="flex-1">
                            <p class="text-gray-600 mb-3">Pengajuan Anda telah ditolak. Anda dapat mengajukan ulang.</p>
                            <a href="{{ route('user.mitra-request.create') }}" 
                               class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition duration-200 text-sm">
                                <i class="fas fa-redo mr-2"></i>Ajukan Ulang
                            </a>
                        </div>
                    @elseif($mitraRequest->status == 'approved')
                        <div class="w-full">
                            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-4">
                                <div class="flex items-start">
                                    <i class="fas fa-check-circle text-green-500 mr-3 text-xl mt-0.5"></i>
                                    <div>
                                        <p class="font-semibold text-green-800">Selamat! Pengajuan Anda telah disetujui.</p>
                                        <p class="text-green-700 text-sm mt-1">Anda sekarang dapat mengakses dashboard mitra.</p>
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('mitra.dashboard') }}" 
                               class="block w-full text-center px-6 py-3 bg-gradient-to-r from-green-600 to-emerald-600 text-white rounded-lg font-semibold hover:from-green-700 hover:to-emerald-700 transition duration-200">
                                <i class="fas fa-external-link-alt mr-2"></i>Buka Dashboard Mitra
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

{{-- Tambahkan style untuk handle long text --}}
<style>
/* Style untuk handle text panjang */
.break-words {
    word-wrap: break-word;
    overflow-wrap: break-word;
}

.whitespace-pre-wrap {
    white-space: pre-wrap;
}

.leading-relaxed {
    line-height: 1.625;
}

/* Responsive grid gap */
@media (max-width: 768px) {
    .grid-cols-1 {
        grid-template-columns: 1fr;
    }
    
    .md\\:col-span-2 {
        grid-column: span 1;
    }
}
</style>
@endsection