@extends('layouts.user')

@section('title', 'Dashboard User - siLomba')

@section('content')
<!-- Hero Section -->
@include('user.dashboard.partials.hero')

<!-- Most Wanted Section -->
@include('user.dashboard.partials.slider')

<!-- Explore Lomba Section -->
@include('user.dashboard.partials.explore')

<!-- My Competitions Section -->
@if($myUpcomingCompetitions->count() > 0)
<div class="bg-gradient-to-r from-gray-50 to-white rounded-2xl shadow-lg p-6 mb-8">
    <div class="flex justify-between items-center mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">🏆 Lomba yang Anda Ikuti</h2>
            <p class="text-gray-600 mt-1">Pantau perkembangan lomba yang sedang Anda ikuti</p>
        </div>
        <a href="{{ route('user.registrations.index') }}" 
           class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center bg-blue-50 hover:bg-blue-100 px-4 py-2 rounded-lg transition duration-200">
            <i class="fas fa-history mr-2"></i> Riwayat Lengkap
        </a>
    </div>
    
    <div class="overflow-x-auto rounded-xl border border-gray-200 bg-white">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Lomba</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Kategori</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Jadwal</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($myUpcomingCompetitions as $registration)
                <tr class="hover:bg-gray-50 transition duration-150">
                    <td class="px-6 py-4">
                        <div class="flex items-center">
                            @if($registration->competition->poster)
                            <div class="w-12 h-12 rounded-lg overflow-hidden mr-3 flex-shrink-0">
                                <img src="{{ $registration->competition->image_url }}" 
                                     alt="{{ $registration->competition->title }}"
                                     class="w-full h-full object-cover">
                            </div>
                            @else
                            <div class="w-12 h-12 rounded-lg bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center mr-3 flex-shrink-0">
                                <i class="fas fa-trophy text-gray-400"></i>
                            </div>
                            @endif
                            <div>
                                <div class="font-medium text-gray-900">{{ $registration->competition->title }}</div>
                                <div class="text-sm text-gray-500">{{ $registration->competition->mitra->name ?? 'Admin' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                            {{ $registration->competition->category->name ?? 'Umum' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ \Carbon\Carbon::parse($registration->competition->competition_start)->format('d M Y') }}</div>
                        <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($registration->competition->competition_start)->diffForHumans() }}</div>
                    </td>
                    <td class="px-6 py-4">
                        @php
                            $statusConfig = [
                                'pending' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-800', 'icon' => 'fas fa-clock'],
                                'approved' => ['bg' => 'bg-green-100', 'text' => 'text-green-800', 'icon' => 'fas fa-check-circle'],
                                'rejected' => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'icon' => 'fas fa-times-circle'],
                                'active' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-800', 'icon' => 'fas fa-play-circle'],
                                'completed' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-800', 'icon' => 'fas fa-flag-checkered'],
                            ];
                            $config = $statusConfig[$registration->status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-800', 'icon' => 'fas fa-question-circle'];
                        @endphp
                        <div class="flex items-center">
                            <span class="{{ $config['bg'] }} {{ $config['text'] }} px-3 py-1 rounded-full text-xs font-semibold flex items-center">
                                <i class="{{ $config['icon'] }} mr-1"></i> {{ ucfirst($registration->status) }}
                            </span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex space-x-2">
                            <a href="{{ route('user.competitions.show', $registration->competition->id) }}" 
                               class="inline-flex items-center px-3 py-1 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition duration-200 text-sm">
                                <i class="fas fa-eye mr-1"></i> Detail
                            </a>
                            @if($registration->status == 'approved')
                            <button class="inline-flex items-center px-3 py-1 bg-green-50 text-green-700 rounded-lg hover:bg-green-100 transition duration-200 text-sm">
                                <i class="fas fa-download mr-1"></i> Unduh
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@else
<!-- Empty State for My Competitions -->
<div class="bg-gradient-to-r from-green-50/40 to-emerald-50/20 rounded-2xl shadow-lg p-8 text-center mb-8 border border-green-100">
    <div class="mb-6">
        <!-- Icon dengan efek glow -->
        <div class="relative mb-4">
            <div class="absolute inset-0 w-24 h-24 bg-gradient-to-r from-green-300/30 to-emerald-300/30 rounded-full blur-xl mx-auto"></div>
            <div class="relative w-20 h-20 bg-gradient-to-r from-green-100 to-emerald-100 rounded-full flex items-center justify-center mx-auto border border-green-200">
                <i class="fas fa-trophy text-3xl text-green-600"></i>
            </div>
        </div>
        
        <!-- Text Content -->
        <h3 class="text-2xl font-bold text-gray-800 mb-2">Belum Ada Lomba yang Diikuti</h3>
        <p class="text-gray-600 mb-6 max-w-md mx-auto">Mulai petualangan kompetisi Anda dengan mendaftar lomba pertama!</p>
        
        <a href="{{ route('public.competitions.index') }}" 
           class="group inline-flex items-center bg-gradient-to-r from-green-500/20 to-emerald-500/20 hover:from-green-500/30 hover:to-emerald-500/30 text-green-800 hover:text-green-900 font-medium py-3 px-8 rounded-xl transition-all duration-300 border border-green-300/50 hover:border-green-400/70 shadow-sm hover:shadow-md hover:-translate-y-0.5">
            <i class="fas fa-rocket mr-3 text-green-700 group-hover:rotate-12 transition-transform duration-300"></i>
            Jelajahi Lomba Sekarang
            <i class="fas fa-arrow-right ml-3 text-xs group-hover:translate-x-2 transition-transform duration-300"></i>
        </a>
    </div>
    

@endif

<!-- Quick Tips Section -->
<div class="rounded-2xl  p-6">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">💡 Tips Sukses Mengikuti Lomba</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-blue-50 rounded-xl p-5 border border-blue-100">
            <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center mb-4">
                <i class="fas fa-book text-blue-600 text-xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Baca Syarat dengan Teliti</h3>
            <p class="text-gray-600 text-sm">Pastikan Anda memenuhi semua persyaratan sebelum mendaftar untuk menghindari diskualifikasi.</p>
        </div>
        <div class="bg-green-50 rounded-xl p-5 border border-green-100">
            <div class="w-12 h-12 rounded-lg bg-green-100 flex items-center justify-center mb-4">
                <i class="fas fa-clock text-green-600 text-xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Perhatikan Deadline</h3>
            <p class="text-gray-600 text-sm">Submit karya atau tugas sebelum batas waktu untuk menghindari keterlambatan.</p>
        </div>
        <div class="bg-purple-50 rounded-xl p-5 border border-purple-100">
            <div class="w-12 h-12 rounded-lg bg-purple-100 flex items-center justify-center mb-4">
                <i class="fas fa-users text-purple-600 text-xl"></i>
            </div>
            <h3 class="font-bold text-gray-800 mb-2">Bergabung Komunitas</h3>
            <p class="text-gray-600 text-sm">Diskusikan dengan peserta lain untuk mendapatkan insight dan pengalaman berharga.</p>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
/* Custom scrollbar hide */
.scrollbar-hide {
    -ms-overflow-style: none;
    scrollbar-width: none;
}
.scrollbar-hide::-webkit-scrollbar {
    display: none;
}

/* Hover effects */
.group:hover .group-hover\:scale-105 {
    transform: scale(1.05);
}

/* Custom transitions */
.transition-all {
    transition-property: all;
}

/* Custom shadows */
.shadow-md {
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
}

.shadow-lg {
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}

/* Aspect ratio */
.aspect-square {
    aspect-ratio: 1 / 1;
}

/* Line clamp */
.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endpush

@push('scripts')
<script>
// Simple slider functionality for Most Wanted section
document.addEventListener('DOMContentLoaded', function() {
    const sliderContainer = document.querySelector('.flex.overflow-x-auto');
    if (sliderContainer) {
        // You can add JavaScript for slider navigation here if needed
        // For now, it's just horizontal scroll
    }
    
    // Add loading state for buttons
    const registrationForms = document.querySelectorAll('form[action*="registrations.store"]');
    registrationForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const button = this.querySelector('button[type="submit"]');
            if (button) {
                button.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i> Memproses...';
                button.disabled = true;
            }
        });
    });
});
</script>
@endpush