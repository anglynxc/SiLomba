@extends('layouts.user')
@section('title', 'Detail Pendaftaran - ' . $competition->title)

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    @include('components.alert')
    
    <!-- Breadcrumb -->
    <div class="mb-6">
        <nav class="flex text-sm text-gray-600" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1">
                <li>
                    <a href="{{ route('user.dashboard') }}" class="text-blue-600 hover:text-blue-800">
                        Dashboard
                    </a>
                </li>
                <li>
                    <span class="mx-2">/</span>
                </li>
                <li>
                    <a href="{{ route('user.registrations.index') }}" class="text-blue-600 hover:text-blue-800">
                        Pendaftaran Saya
                    </a>
                </li>
                <li>
                    <span class="mx-2">/</span>
                </li>
                <li class="text-gray-900 font-medium truncate max-w-xs">
                    {{ $competition->title }}
                </li>
            </ol>
        </nav>
    </div>

    <!-- Status Banner -->
    <div class="mb-6">
        <div class="bg-white rounded-xl shadow-md border-l-4 
            @if($registration->status == 'approved') border-green-500 bg-green-50
            @elseif($registration->status == 'pending') border-yellow-500 bg-yellow-50
            @else border-red-500 bg-red-50 @endif
            p-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center">
                    <i class="fas 
                        @if($registration->status == 'approved') fa-check-circle text-green-600
                        @elseif($registration->status == 'pending') fa-clock text-yellow-600
                        @else fa-times-circle text-red-600 @endif
                        text-xl mr-3">
                    </i>
                    <div>
                        <p class="font-semibold text-gray-900">
                            Status Pendaftaran: 
                            <span class="
                                @if($registration->status == 'approved') text-green-700
                                @elseif($registration->status == 'pending') text-yellow-700
                                @else text-red-700 @endif">
                                {{ strtoupper($registration->status) }}
                            </span>
                        </p>
                        <p class="text-sm text-gray-600 mt-1">
                            @if($registration->status == 'approved')
                                Pendaftaran Anda telah disetujui oleh penyelenggara.
                            @elseif($registration->status == 'pending')
                                Pendaftaran Anda sedang menunggu persetujuan penyelenggara.
                            @else
                                Pendaftaran Anda ditolak oleh penyelenggara.
                            @endif
                        </p>
                    </div>
                </div>
                <div class="text-sm text-gray-500">
                    ID: #{{ str_pad($registration->id, 6, '0', STR_PAD_LEFT) }}
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <!-- Competition Card -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
                <!-- Competition Header -->
                <div class="bg-gradient-to-r from-blue-50 to-purple-50 p-6 border-b border-gray-100">
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex items-center space-x-4">
                            <div class="w-20 h-20 bg-gradient-to-br from-blue-100 to-purple-100 rounded-xl flex items-center justify-center shadow-md">
                                @if($competition->poster)
                                    <img src="{{ $competition->image_url }}" 
                                         alt="{{ $competition->title }}"
                                         class="w-full h-full rounded-xl object-cover">
                                @else
                                    <i class="fas fa-trophy text-blue-600 text-3xl"></i>
                                @endif
                            </div>
                            <div>
                                <h1 class="text-2xl font-bold text-gray-900">{{ $competition->title }}</h1>
                                <div class="flex items-center mt-2 space-x-3">
                                    <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full font-medium">
                                        <i class="fas fa-tag mr-1"></i>
                                        {{ $competition->category->name ?? 'Umum' }}
                                    </span>
                                    <span class="px-3 py-1 bg-purple-100 text-purple-800 text-sm rounded-full font-medium">
                                        <i class="fas {{ $competition->type == 'online' ? 'fa-globe' : 'fa-map-marker-alt' }} mr-1"></i>
                                        {{ ucfirst($competition->type) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Competition Status -->
                        <div class="flex-shrink-0">
                            <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold
                                {{ $registrationStatus['color'] == 'green' ? 'bg-green-100 text-green-800' : 
                                   ($registrationStatus['color'] == 'yellow' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                <i class="fas 
                                    {{ $registrationStatus['color'] == 'green' ? 'fa-check' : 
                                       ($registrationStatus['color'] == 'yellow' ? 'fa-clock' : 'fa-times') }} 
                                    mr-2"></i>
                                {{ $registrationStatus['message'] }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Competition Details -->
                <div class="p-6">
                    <!-- Stats Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-4 rounded-xl">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 w-12 h-12 bg-white rounded-lg flex items-center justify-center shadow-sm">
                                    <i class="fas fa-calendar-alt text-blue-600"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-700 text-sm mb-1">Pendaftaran</h4>
                                    <p class="text-sm font-medium text-gray-900 mb-1">
                                        {{ $competition->formatted_registration_start }} - {{ $competition->formatted_registration_end }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="bg-gradient-to-br from-green-50 to-green-100 p-4 rounded-xl">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 w-12 h-12 bg-white rounded-lg flex items-center justify-center shadow-sm">
                                    <i class="fas fa-flag-checkered text-green-600"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-700 text-sm mb-1">Pelaksanaan</h4>
                                    <p class="text-sm font-medium text-gray-900 mb-1">
                                        {{ $competition->formatted_start_date }} - {{ $competition->formatted_end_date }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-4 rounded-xl">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 w-12 h-12 bg-white rounded-lg flex items-center justify-center shadow-sm">
                                    <i class="fas fa-users text-purple-600"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-700 text-sm mb-1">Peserta</h4>
                                    <p class="text-sm font-medium text-gray-900 mb-1">
                                        {{ $stats['approved'] ?? 0 }} terdaftar
                                        @if($competition->max_participants)
                                            / {{ $competition->max_participants }}
                                        @endif
                                    </p>
                                    @if($competition->max_participants && isset($stats['available_slots']))
                                    <p class="text-xs text-gray-600">
                                        {{ $stats['available_slots'] }} slot tersedia
                                    </p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-br from-orange-50 to-orange-100 p-4 rounded-xl">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 w-12 h-12 bg-white rounded-lg flex items-center justify-center shadow-sm">
                                    <i class="fas {{ $competition->is_free ? 'fa-gift text-green-600' : 'fa-money-bill-wave text-red-600' }}"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-700 text-sm mb-1">Biaya</h4>
                                    <p class="text-sm font-bold text-gray-900">{{ $competition->formatted_fee }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Competition Description -->
                    <div class="mb-6">
                        <h3 class="text-lg font-bold mb-3 flex items-center text-gray-800">
                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                <i class="fas fa-info-circle text-blue-600 text-sm"></i>
                            </div>
                            Deskripsi Lomba
                        </h3>
                        <div class="text-gray-700 leading-relaxed whitespace-pre-wrap bg-gray-50 p-4 rounded-lg">
                            {!! nl2br(e($competition->description)) !!}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Registration Details Card -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
                <div class="bg-gradient-to-r from-green-50 to-emerald-50 p-6 border-b border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900 flex items-center">
                        <i class="fas fa-user-check text-green-600 mr-3"></i>
                        Detail Pendaftaran Anda
                    </h2>
                </div>

                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Personal Information -->
                        <div>
                            <h4 class="font-semibold text-gray-700 mb-4 pb-2 border-b">INFORMASI PRIBADI</h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Nama Lengkap</label>
                                    <p class="text-gray-900 font-medium">{{ auth()->user()->name }}</p>
                                </div>
                                
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Email</label>
                                    <p class="text-gray-900 font-medium">{{ $registration->email }}</p>
                                </div>
                                
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Nomor Telepon</label>
                                    <p class="text-gray-900 font-medium">{{ $registration->phone }}</p>
                                </div>
                                
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Alamat</label>
                                    <p class="text-gray-900 font-medium">{{ $registration->address }}</p>
                                </div>
                                
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Institusi/Sekolah</label>
                                    <p class="text-gray-900 font-medium">{{ $registration->institution }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Registration Information -->
                        <div>
                            <h4 class="font-semibold text-gray-700 mb-4 pb-2 border-b">INFORMASI PENDAFTARAN</h4>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">ID Pendaftaran</label>
                                    <p class="text-gray-900 font-medium">#{{ str_pad($registration->id, 6, '0', STR_PAD_LEFT) }}</p>
                                </div>
                                
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Tanggal Daftar</label>
                                    <p class="text-gray-900 font-medium">{{ $registration->created_at->format('d M Y, H:i:s') }}</p>
                                </div>
                                
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Terakhir Diperbarui</label>
                                    <p class="text-gray-900 font-medium">{{ $registration->updated_at->format('d M Y, H:i:s') }}</p>
                                </div>
                                
                                @if($registration->team_name)
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Nama Tim</label>
                                    <p class="text-gray-900 font-medium">{{ $registration->team_name }}</p>
                                </div>
                                @endif
                                
                                <div>
                                    <label class="block text-xs text-gray-500 mb-1">Status</label>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold
                                        {{ $registration->status == 'approved' ? 'bg-green-100 text-green-800' : 
                                           ($registration->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        <i class="fas 
                                            {{ $registration->status == 'approved' ? 'fa-check-circle' : 
                                               ($registration->status == 'pending' ? 'fa-clock' : 'fa-times-circle') }} 
                                            mr-1"></i>
                                        {{ strtoupper($registration->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    @if($registration->additional_info)
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <h4 class="font-semibold text-gray-700 mb-3">INFORMASI TAMBAHAN</h4>
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-gray-700 whitespace-pre-wrap">{{ $registration->additional_info }}</p>
                        </div>
                    </div>
                    @endif

                    <!-- Rejection Reason -->
                    @if($registration->status == 'rejected' && $registration->rejection_reason)
                    <div class="mt-6 pt-6 border-t border-red-200">
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                            <div class="flex items-start">
                                <i class="fas fa-exclamation-circle text-red-500 mt-0.5 mr-3"></i>
                                <div>
                                    <h4 class="font-semibold text-red-700 mb-1">ALASAN PENOLAKAN</h4>
                                    <p class="text-red-600">{{ $registration->rejection_reason }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Proof of Payment -->
                    @if($registration->proof_payment)
                    <div class="mt-6 pt-6 border-t border-green-200">
                        <h4 class="font-semibold text-gray-700 mb-3">BUKTI PEMBAYARAN</h4>
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <i class="fas fa-file-invoice-dollar text-green-600 text-xl mr-3"></i>
                                    <div>
                                        <p class="text-green-700 font-medium">Bukti pembayaran telah diunggah</p>
                                        <p class="text-sm text-green-600">File: {{ basename($registration->proof_payment) }}</p>
                                    </div>
                                </div>
                                <a href="{{ Storage::url($registration->proof_payment) }}" 
                                   target="_blank"
                                   class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors text-sm font-medium">
                                    <i class="fas fa-eye mr-2"></i> Lihat File
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Action Panel -->
            <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-xl shadow-lg p-6 border border-blue-200 sticky top-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                    <i class="fas fa-cogs text-blue-600 mr-2"></i>
                    Aksi
                </h3>
                
                <div class="space-y-3">
                    <a href="{{ route('public.competitions.show', $competition->slug) }}" 
                       class="block w-full bg-blue-600 text-white py-3 rounded-lg font-medium hover:bg-blue-700 transition duration-300 text-center shadow-sm">
                        <i class="fas fa-external-link-alt mr-2"></i>Lihat Halaman Lomba
                    </a>
                    
                    @if($registration->status == 'pending')
                    <form action="{{ route('registrations.destroy', $registration->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="block w-full bg-red-600 text-white py-3 rounded-lg font-medium hover:bg-red-700 transition duration-300 text-center shadow-sm"
                                onclick="return confirm('Yakin ingin membatalkan pendaftaran ini?')">
                            <i class="fas fa-times mr-2"></i>Batalkan Pendaftaran
                        </button>
                    </form>
                    @endif
                    
                    <a href="{{ route('user.registrations.index') }}" 
                       class="block w-full bg-gray-600 text-white py-3 rounded-lg font-medium hover:bg-gray-700 transition duration-300 text-center shadow-sm">
                        <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar
                    </a>
                </div>
                
                <!-- QR Code for Registration (Optional) -->
                <div class="mt-6 pt-6 border-t border-blue-200">
                    <p class="text-sm text-gray-600 mb-3 text-center">ID Pendaftaran</p>
                    <div class="bg-white p-3 rounded-lg border border-gray-200 flex justify-center">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-gray-900 mb-2">#{{ str_pad($registration->id, 6, '0', STR_PAD_LEFT) }}</div>
                            <div class="text-xs text-gray-500">Simpan untuk referensi</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Organizer Info -->
            <div class="bg-white rounded-xl shadow-md p-5">
                <h3 class="text-lg font-bold mb-4 flex items-center text-gray-800">
                    <i class="fas fa-building mr-2 text-blue-600"></i>
                    Penyelenggara
                </h3>
                <div class="flex items-center space-x-3 mb-5">
                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center shadow-sm">
                        @if($competition->mitra->avatar)
                            <img src="{{ $competition->mitra->avatar }}" 
                                 alt="{{ $competition->mitra->name }}" 
                                 class="w-12 h-12 rounded-full object-cover">
                        @else
                            <i class="fas fa-building text-blue-600"></i>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-bold text-gray-900 truncate">{{ $competition->mitra->name }}</p>
                        <p class="text-sm text-gray-600 truncate">{{ $competition->mitra->organization }}</p>
                    </div>
                </div>
                
                <div class="space-y-2">
                    @if($competition->mitra->phone)
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-phone mr-2 w-4 text-blue-500 text-xs"></i>
                        <span class="text-sm break-all">{{ $competition->mitra->phone }}</span>
                    </div>
                    @endif
                    
                    <div class="flex items-center text-gray-600">
                        <i class="fas fa-envelope mr-2 w-4 text-blue-500 text-xs"></i>
                        <span class="text-sm break-all">{{ $competition->mitra->email }}</span>
                    </div>
                </div>
            </div>

            <!-- Related Competitions -->
            @if($relatedCompetitions->count() > 0)
            <div class="bg-white rounded-xl shadow-md p-5">
                <h3 class="text-lg font-bold mb-4 flex items-center text-gray-800">
                    <i class="fas fa-thumbs-up mr-2 text-green-600"></i>
                    Lomba Serupa
                </h3>
                <div class="space-y-4">
                    @foreach($relatedCompetitions as $related)
                    <a href="{{ route('user.competitions.show', $related->id) }}" 
                       class="block group">
                        <div class="flex items-center p-3 rounded-lg hover:bg-green-50 transition">
                            <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-green-100 to-emerald-100 rounded-full flex items-center justify-center mr-3">
                                <i class="fas fa-trophy text-green-600"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium text-sm text-gray-900 group-hover:text-green-600 truncate">
                                    {{ $related->title }}
                                </p>
                                <div class="flex items-center text-xs text-gray-500 mt-1">
                                    <span>
                                        <i class="fas fa-calendar mr-1"></i>{{ $related->formatted_registration_start }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<style>
.sticky {
    position: sticky;
    top: 20px;
}

@media (max-width: 1024px) {
    .sticky {
        position: static;
    }
}

/* Custom styling */
.bg-gradient-to-br {
    background-size: 200% 200%;
    animation: gradient 15s ease infinite;
}

@keyframes gradient {
    0% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
    100% {
        background-position: 0% 50%;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Confirmation untuk pembatalan
    const cancelButton = document.querySelector('form[action*="registrations"] button[type="submit"]');
    if (cancelButton) {
        cancelButton.addEventListener('click', function(e) {
            if (!confirm('Apakah Anda yakin ingin membatalkan pendaftaran ini?')) {
                e.preventDefault();
            }
        });
    }
    
    // Copy registration ID
    const regId = document.querySelector('.text-2xl.font-bold.text-gray-900');
    if (regId) {
        regId.addEventListener('click', function() {
            const text = this.textContent;
            navigator.clipboard.writeText(text)
                .then(() => {
                    const original = this.textContent;
                    this.textContent = '✓ Disalin!';
                    setTimeout(() => {
                        this.textContent = original;
                    }, 2000);
                });
        });
    }
});
</script>
@endsection