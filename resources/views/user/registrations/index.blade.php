@extends('layouts.user')
@section('title', 'Pendaftaran Saya')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Header Section -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">Pendaftaran Saya</h1>
        <p class="text-gray-600 mt-2">Lihat dan kelola semua pendaftaran lomba Anda</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-2xl p-6 shadow-lg transform hover:-translate-y-1 transition-transform duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Total</p>
                    <p class="text-3xl font-bold mt-2">{{ $registrations->total() ?? 0 }}</p>
                    <p class="text-blue-100 text-xs mt-1">Pendaftaran</p>
                </div>
                <div class="bg-blue-400 bg-opacity-30 p-3 rounded-xl">
                    <i class="fas fa-clipboard-list text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-emerald-600 text-white rounded-2xl p-6 shadow-lg transform hover:-translate-y-1 transition-transform duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Disetujui</p>
                    <p class="text-3xl font-bold mt-2">{{ $approvedCount ?? 0 }}</p>
                    <p class="text-green-100 text-xs mt-1">Sukses</p>
                </div>
                <div class="bg-green-400 bg-opacity-30 p-3 rounded-xl">
                    <i class="fas fa-check-circle text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-yellow-500 to-amber-600 text-white rounded-2xl p-6 shadow-lg transform hover:-translate-y-1 transition-transform duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm font-medium">Menunggu</p>
                    <p class="text-3xl font-bold mt-2">{{ $pendingCount ?? 0 }}</p>
                    <p class="text-yellow-100 text-xs mt-1">Pending</p>
                </div>
                <div class="bg-yellow-400 bg-opacity-30 p-3 rounded-xl">
                    <i class="fas fa-clock text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-red-500 to-rose-600 text-white rounded-2xl p-6 shadow-lg transform hover:-translate-y-1 transition-transform duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-sm font-medium">Ditolak</p>
                    <p class="text-3xl font-bold mt-2">{{ $rejectedCount ?? 0 }}</p>
                    <p class="text-red-100 text-xs mt-1">Tidak disetujui</p>
                </div>
                <div class="bg-red-400 bg-opacity-30 p-3 rounded-xl">
                    <i class="fas fa-times-circle text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Registration Cards -->
    @if($registrations && $registrations->count() > 0)
        <div class="space-y-6">
            @foreach($registrations as $registration)
                @php
                    $competition = $registration->competition;
                @endphp
                
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 hover:shadow-xl transition-all duration-300">
                    <div class="p-6">
                        <!-- Header Row -->
                        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-6">
                            <!-- Competition Info -->
                            <div class="flex items-start space-x-4">
                                <div class="w-16 h-16 bg-gradient-to-br from-blue-100 to-purple-100 rounded-xl flex items-center justify-center shadow-md flex-shrink-0">
                                    @if($competition && $competition->poster)
                                        <img src="{{ $competition->image_url }}" 
                                             alt="{{ $competition->title }}"
                                             class="w-full h-full rounded-xl object-cover">
                                    @else
                                        <i class="fas fa-trophy text-blue-600 text-2xl"></i>
                                    @endif
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900">
                                        {{ $competition->title ?? 'Lomba tidak ditemukan' }}
                                    </h3>
                                    <div class="flex flex-wrap items-center gap-2 mt-2">
                                        @if($competition)
                                            <span class="px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full font-medium">
                                                <i class="fas fa-tag mr-1"></i>
                                                {{ $competition->category->name ?? 'Umum' }}
                                            </span>
                                            <span class="px-3 py-1 bg-purple-100 text-purple-800 text-sm rounded-full font-medium">
                                                <i class="fas {{ $competition->type == 'online' ? 'fa-globe' : 'fa-map-marker-alt' }} mr-1"></i>
                                                {{ ucfirst($competition->type) }}
                                            </span>
                                            <span class="px-3 py-1 {{ $competition->is_free ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} text-sm rounded-full font-medium">
                                                <i class="fas {{ $competition->is_free ? 'fa-gift' : 'fa-money-bill-wave' }} mr-1"></i>
                                                {{ $competition->formatted_fee ?? 'Gratis' }}
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Status & Date -->
                            <div class="flex flex-col items-start md:items-end gap-2">
                                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold
                                    {{ $registration->status == 'approved' ? 'bg-green-100 text-green-800 border border-green-200' : 
                                       ($registration->status == 'pending' ? 'bg-yellow-100 text-yellow-800 border border-yellow-200' : 
                                       'bg-red-100 text-red-800 border border-red-200') }}">
                                    <i class="fas 
                                        {{ $registration->status == 'approved' ? 'fa-check-circle' : 
                                           ($registration->status == 'pending' ? 'fa-clock' : 'fa-times-circle') }} 
                                        mr-2"></i>
                                    {{ strtoupper($registration->status) }}
                                </span>
                                <div class="text-sm text-gray-500">
                                    <i class="fas fa-calendar-alt mr-1"></i>
                                    {{ $registration->created_at->format('d M Y, H:i') }}
                                </div>
                            </div>
                        </div>
                        
                        <!-- Details Row -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <!-- Registration Details -->
                            <div class="space-y-4">
                                <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Informasi Pendaftaran</h4>
                                <div class="space-y-3">
                                    <div class="flex items-center text-gray-700">
                                        <i class="fas fa-id-card w-5 text-blue-500 mr-2"></i>
                                        <span class="text-sm">ID: #{{ str_pad($registration->id, 6, '0', STR_PAD_LEFT) }}</span>
                                    </div>
                                    @if($registration->team_name)
                                    <div class="flex items-center text-gray-700">
                                        <i class="fas fa-users w-5 text-green-500 mr-2"></i>
                                        <span class="text-sm">Tim: {{ $registration->team_name }}</span>
                                    </div>
                                    @endif
                                    <div class="flex items-center text-gray-700">
                                        <i class="fas fa-building w-5 text-purple-500 mr-2"></i>
                                        <span class="text-sm">Institusi: {{ $registration->institution ?? 'Tidak diisi' }}</span>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Competition Timeline -->
                            @if($competition)
                            <div class="space-y-4">
                                <h4 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Timeline Lomba</h4>
                                <div class="space-y-3">
                                    <div class="flex items-center text-gray-700">
                                        <i class="fas fa-calendar-check w-5 text-blue-500 mr-2"></i>
                                        <span class="text-sm">Pendaftaran: {{ $competition->formatted_registration_end }}</span>
                                    </div>
                                    <div class="flex items-center text-gray-700">
                                        <i class="fas fa-flag-checkered w-5 text-green-500 mr-2"></i>
                                        <span class="text-sm">Pelaksanaan: {{ $competition->formatted_end_date }}</span>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="flex flex-wrap gap-3 pt-6 border-t border-gray-100">
                            <a href="{{ route('user.registrations.show', $registration->id) }}" 
                               class="inline-flex items-center px-4 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200 text-sm font-medium shadow-sm">
                                <i class="fas fa-eye mr-2"></i> Lihat Detail
                            </a>
                            
                            <a href="{{ route('public.competitions.show', $competition->slug ?? '#') }}" 
                               class="inline-flex items-center px-4 py-2.5 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors duration-200 text-sm font-medium shadow-sm">
                                <i class="fas fa-external-link-alt mr-2"></i> Lihat Lomba
                            </a>
                            
                            @if($registration->status == 'pending')
                            <form action="{{ route('registrations.destroy', $registration->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="inline-flex items-center px-4 py-2.5 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200 text-sm font-medium shadow-sm"
                                        onclick="return confirm('Yakin ingin membatalkan pendaftaran ini?')">
                                    <i class="fas fa-times mr-2"></i> Batalkan
                                </button>
                            </form>
                            @endif
                            
                            @if($registration->proof_payment)
                            <a href="{{ Storage::url($registration->proof_payment) }}" 
                               target="_blank"
                               class="inline-flex items-center px-4 py-2.5 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors duration-200 text-sm font-medium shadow-sm">
                                <i class="fas fa-file-invoice-dollar mr-2"></i> Bukti Bayar
                            </a>
                            @endif
                        </div>
                        
                        <!-- Additional Info Preview -->
                        @if($registration->additional_info)
                        <div class="mt-4 pt-4 border-t border-gray-100">
                            <h4 class="text-sm font-semibold text-gray-500 mb-2">Catatan Tambahan</h4>
                            <p class="text-gray-600 text-sm line-clamp-2">{{ $registration->additional_info }}</p>
                        </div>
                        @endif
                        
                        <!-- Rejection Reason -->
                        @if($registration->status == 'rejected' && $registration->rejection_reason)
                        <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                            <div class="flex items-start">
                                <i class="fas fa-exclamation-circle text-red-500 mt-0.5 mr-2"></i>
                                <p class="text-red-600 text-sm"><strong>Alasan:</strong> {{ $registration->rejection_reason }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        @if($registrations->hasPages())
        <div class="mt-8">
            <div class="bg-white rounded-xl shadow-md px-6 py-4">
                {{ $registrations->links() }}
            </div>
        </div>
        @endif

    @else
        <!-- Empty State -->
        <div class="bg-white rounded-2xl shadow-lg p-12 text-center">
            <div class="max-w-md mx-auto">
                <div class="w-24 h-24 bg-gradient-to-br from-blue-100 to-purple-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-clipboard-list text-3xl text-blue-600"></i>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Belum ada pendaftaran</h3>
                <p class="text-gray-600 mb-6">Mulai petualangan kompetisi Anda dengan mendaftar lomba pertama</p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="{{ route('user.competitions.index') }}" 
                       class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-600 to-purple-600 text-white rounded-lg hover:from-blue-700 hover:to-purple-700 transition-all duration-300 font-medium shadow-md">
                        <i class="fas fa-search mr-2"></i> Cari Lomba
                    </a>
                    <a href="{{ route('user.dashboard') }}" 
                       class="inline-flex items-center px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-all duration-300 font-medium shadow-md">
                        <i class="fas fa-home mr-2"></i> Dashboard
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>

<style>
/* Custom styling untuk status badges */
.bg-green-100.text-green-800 {
    background-color: #d1fae5;
    color: #065f46;
}

.bg-yellow-100.text-yellow-800 {
    background-color: #fef3c7;
    color: #92400e;
}

.bg-red-100.text-red-800 {
    background-color: #fee2e2;
    color: #991b1b;
}

/* Hover effects */
.hover\:shadow-xl:hover {
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

/* Smooth transitions */
.transition-all {
    transition-property: all;
}

/* Line clamp untuk text */
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Custom pagination styling */
.pagination {
    display: flex;
    justify-content: center;
    list-style: none;
    padding: 0;
}

.pagination li {
    margin: 0 4px;
}

.pagination li a,
.pagination li span {
    display: inline-block;
    padding: 8px 16px;
    border-radius: 8px;
    text-decoration: none;
    transition: all 0.3s;
}

.pagination li.active span {
    background: linear-gradient(to right, #3b82f6, #8b5cf6);
    color: white;
    font-weight: 600;
}

.pagination li a:hover:not(.active) {
    background-color: #f3f4f6;
}

/* Gradient animation */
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

.bg-gradient-to-br {
    background-size: 200% 200%;
    animation: gradient 15s ease infinite;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Confirmation untuk batalkan pendaftaran
    const cancelForms = document.querySelectorAll('form[action*="registrations"] button[type="submit"]');
    cancelForms.forEach(button => {
        button.addEventListener('click', function(e) {
            if (!confirm('Apakah Anda yakin ingin membatalkan pendaftaran ini?')) {
                e.preventDefault();
            }
        });
    });

    // Animasi untuk card hover
    const cards = document.querySelectorAll('.bg-white.rounded-2xl');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-4px)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
    
    // Tooltip untuk tombol
    const buttons = document.querySelectorAll('a, button');
    buttons.forEach(btn => {
        btn.addEventListener('mouseenter', function() {
            if (this.title) {
                const tooltip = document.createElement('div');
                tooltip.className = 'fixed bg-gray-900 text-white text-xs px-2 py-1 rounded z-50';
                tooltip.textContent = this.title;
                tooltip.style.top = (this.getBoundingClientRect().top - 30) + 'px';
                tooltip.style.left = (this.getBoundingClientRect().left + this.offsetWidth/2 - tooltip.offsetWidth/2) + 'px';
                document.body.appendChild(tooltip);
                this.dataset.tooltipId = tooltip;
            }
        });
        
        btn.addEventListener('mouseleave', function() {
            if (this.dataset.tooltipId) {
                this.dataset.tooltipId.remove();
                delete this.dataset.tooltipId;
            }
        });
    });
});
</script>
@endsection