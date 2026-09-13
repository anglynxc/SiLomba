@extends('layouts.app')

@section('title', $competition->title . ' - SiLomba')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    @include('components.alert')
    
    <!-- Countdown Banner -->
    @isset($countdownInfo)
    <div class="mb-6">
        <div class="bg-gradient-to-r 
            @if($countdownInfo['type'] == 'upcoming') from-blue-50 to-blue-100 border-l-4 border-blue-500
            @elseif($countdownInfo['type'] == 'ongoing') from-green-50 to-green-100 border-l-4 border-green-500
            @else from-gray-50 to-gray-100 border-l-4 border-gray-500 @endif
            p-4 rounded-r-lg">
            <div class="flex items-center">
                <i class="fas 
                    @if($countdownInfo['type'] == 'upcoming') fa-clock text-blue-600
                    @elseif($countdownInfo['type'] == 'ongoing') fa-running text-green-600
                    @else fa-check-circle text-gray-600 @endif
                    text-xl mr-3">
                </i>
                <div>
                    <p class="font-semibold text-gray-900">{{ $countdownInfo['message'] }}</p>
                    <p class="text-sm text-gray-600 mt-1">
                        @if($countdownInfo['type'] == 'upcoming')
                            Waktu pendaftaran: 
                            {{ $competition->formatted_registration_start }} - {{ $competition->formatted_registration_end }}
                        @elseif($countdownInfo['type'] == 'ongoing')
                            Kompetisi berakhir pada: {{ $competition->formatted_end_date }}
                        @else
                            Kompetisi telah selesai pada: {{ $competition->formatted_end_date }}
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
    @endisset

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <!-- Poster & Status Badges -->
            <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-8">
                <!-- Main Image - DIUBAH DISINI -->
                <div class="relative bg-gradient-to-br from-blue-50 to-gray-50 p-4">
                    <div class="flex justify-center items-center">
                        <div class="relative w-full max-w-md">
                            <div class="aspect-[3/4] relative overflow-hidden rounded-xl shadow-lg border-4 border-white">
                                <img src="{{ $competition->image_url }}" 
                                     alt="{{ $competition->title }}" 
                                     class="w-full h-full object-cover"
                                     onerror="this.src='{{ asset('images/default-competition.jpg') }}'">
                                
                                <!-- Status Badge - Pojok Kiri Atas -->
                                <div class="absolute top-3 left-3">
                                    @php
                                        $now = now();
                                        $badgeText = '';
                                        $badgeClass = '';
                                        
                                        if ($competition->registration_end && $now->greaterThan($competition->registration_end)) {
                                            $badgeText = 'SELESAI';
                                            $badgeClass = 'bg-gray-800 text-white';
                                        } elseif ($competition->registration_end && $now->lessThanOrEqualTo($competition->registration_end)) {
                                            $daysLeft = $now->diffInDays($competition->registration_end, false);
                                            
                                            if ($daysLeft <= 3 && $daysLeft > 0) {
                                                $badgeText = 'H-' . $daysLeft;
                                                $badgeClass = 'bg-red-600 text-white animate-pulse';
                                            } else {
                                                $badgeText = 'BUKA';
                                                $badgeClass = 'bg-green-600 text-white';
                                            }
                                        } else {
                                            $badgeText = 'BUKA';
                                            $badgeClass = 'bg-green-600 text-white';
                                        }
                                    @endphp
                                    
                                    <span class="px-3 py-1.5 rounded-lg text-sm font-bold {{ $badgeClass }} shadow-lg">
                                        {{ $badgeText }}
                                    </span>
                                </div>
                                
                                <!-- Category Badge - Pojok Kanan Atas -->
                                <div class="absolute top-3 right-3">
                                    <span class="px-3 py-1.5 bg-blue-600 text-white rounded-lg text-sm font-bold shadow-lg">
                                        <i class="fas fa-tag mr-1"></i>
                                        {{ $competition->category->name ?? 'Umum' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Basic Info -->
                <div class="p-6 md:p-8">
                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4 leading-tight">
                        {{ $competition->title }}
                    </h1>
                    
                    <!-- Badges - DIUBAH DISINI -->
                    <div class="flex flex-wrap gap-2 mb-6">
                        <!-- Type Badge -->
                        <span class="inline-flex items-center px-3 py-1.5 bg-purple-100 text-purple-800 text-sm rounded-full font-medium">
                            <i class="fas 
                                @if($competition->type == 'online') fa-globe
                                @elseif($competition->type == 'offline') fa-map-marker-alt
                                @else fa-exchange-alt @endif
                                mr-1.5 text-xs">
                            </i>
                            {{ ucfirst($competition->type) }}
                        </span>
                        
                        <!-- Fee Badge -->
                        <span class="inline-flex items-center px-3 py-1.5 {{ $competition->is_free ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} text-sm rounded-full font-medium">
                            <i class="fas {{ $competition->is_free ? 'fa-gift' : 'fa-money-bill-wave' }} mr-1.5 text-xs"></i>
                            {{ $competition->formatted_fee }}
                        </span>
                        
                        <!-- Participants Status -->
                        @if($competition->max_participants)
                        <span class="inline-flex items-center px-3 py-1.5 {{ $stats['is_full'] ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }} text-sm rounded-full font-medium">
                            <i class="fas fa-users mr-1.5 text-xs"></i>
                            {{ $stats['approved'] ?? 0 }}/{{ $competition->max_participants }}
                        </span>
                        @endif
                    </div>

                    <!-- Stats Grid - DIUBAH DISINI (layout yang lebih rapi) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                        <!-- Registration Dates -->
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-4 rounded-xl">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 w-10 h-10 bg-white rounded-lg flex items-center justify-center shadow-sm">
                                    <i class="fas fa-calendar-alt text-blue-600"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-semibold text-gray-700 text-sm mb-1">Pendaftaran</h4>
                                    <p class="text-sm font-medium text-gray-900 mb-1 truncate">
                                        {{ $competition->formatted_registration_start }} - {{ $competition->formatted_registration_end }}
                                    </p>
                                    @if($competition->is_upcoming)
                                    <p class="text-xs text-blue-600 truncate">
                                        <i class="fas fa-clock mr-1"></i>
                                        Dibuka dalam {{ $competition->registration_start->diffForHumans() }}
                                    </p>
                                    @elseif($competition->registration_status == 'open')
                                    <p class="text-xs text-green-600 truncate">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Berakhir {{ $competition->registration_end->diffForHumans() }}
                                    </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                        
                        <!-- Competition Dates -->
                        <div class="bg-gradient-to-br from-green-50 to-green-100 p-4 rounded-xl">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 w-10 h-10 bg-white rounded-lg flex items-center justify-center shadow-sm">
                                    <i class="fas fa-flag-checkered text-green-600"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-semibold text-gray-700 text-sm mb-1">Pelaksanaan</h4>
                                    <p class="text-sm font-medium text-gray-900 mb-1 truncate">
                                        {{ $competition->formatted_start_date }} - {{ $competition->formatted_end_date }}
                                    </p>
                                    @if($competition->is_upcoming && $competition->days_until_start)
                                    <p class="text-xs text-blue-600 truncate">
                                        <i class="fas fa-hourglass-start mr-1"></i>
                                        Dimulai dalam {{ $competition->days_until_start }} hari
                                    </p>
                                    @elseif($competition->is_ongoing && $competition->days_until_end)
                                    <p class="text-xs text-green-600 truncate">
                                        <i class="fas fa-hourglass-end mr-1"></i>
                                        Berakhir dalam {{ $competition->days_until_end }} hari
                                    </p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Participants Stats -->
                        <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-4 rounded-xl">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 w-10 h-10 bg-white rounded-lg flex items-center justify-center shadow-sm">
                                    <i class="fas fa-users text-purple-600"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-semibold text-gray-700 text-sm mb-1">Peserta</h4>
                                    <p class="text-sm font-medium text-gray-900 mb-1">
                                        {{ $stats['approved'] ?? 0 }} terdaftar
                                        @if(isset($stats['pending']) && $stats['pending'] > 0)
                                            <span class="text-yellow-600 text-xs">(+{{ $stats['pending'] }})</span>
                                        @endif
                                    </p>
                                    @if($competition->max_participants && isset($stats['available_slots']))
                                    <p class="text-xs text-gray-600 truncate">
                                        {{ $stats['available_slots'] }} slot tersedia
                                    </p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Views -->
                        <div class="bg-gradient-to-br from-orange-50 to-orange-100 p-4 rounded-xl">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0 w-10 h-10 bg-white rounded-lg flex items-center justify-center shadow-sm">
                                    <i class="fas fa-eye text-orange-600"></i>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="font-semibold text-gray-700 text-sm mb-1">Dilihat</h4>
                                    <p class="text-sm font-bold text-gray-900">{{ number_format($competition->views ?? 0) }} kali</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Location & Website -->
                    @if($competition->location && in_array($competition->type, ['offline', 'hybrid']))
                    <div class="flex items-start mb-4 p-3 bg-red-50 rounded-lg border border-red-100">
                        <div class="flex-shrink-0 w-8 h-8 bg-red-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-map-marker-alt text-red-600 text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-700 text-sm mb-1">Lokasi</h4>
                            <p class="text-sm text-gray-900">{{ $competition->location }}</p>
                        </div>
                    </div>
                    @endif

                    @if($competition->website)
                    <div class="flex items-start mb-6 p-3 bg-blue-50 rounded-lg border border-blue-100">
                        <div class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                            <i class="fas fa-globe text-blue-600 text-sm"></i>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-700 text-sm mb-1">Website Resmi</h4>
                            <a href="{{ $competition->website }}" target="_blank" 
                               class="text-sm text-blue-600 hover:text-blue-800 hover:underline break-all">
                                {{ Str::limit($competition->website, 50) }}
                                <i class="fas fa-external-link-alt ml-1 text-xs"></i>
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Description -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6 border border-gray-100">
                <h2 class="text-xl font-bold mb-4 flex items-center">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-info-circle text-blue-600 text-sm"></i>
                    </div>
                    Deskripsi Lomba
                </h2>
                <div class="text-gray-700 leading-relaxed whitespace-pre-wrap bg-gray-50 p-4 rounded-lg">
                    {!! nl2br(e($competition->description)) !!}
                </div>
            </div>

            <!-- Requirements -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6 border border-gray-100">
                <h2 class="text-xl font-bold mb-4 flex items-center">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-list-check text-green-600 text-sm"></i>
                    </div>
                    Persyaratan
                </h2>
                <div class="text-gray-700 leading-relaxed whitespace-pre-wrap bg-gray-50 p-4 rounded-lg">
                    {!! nl2br(e($competition->requirements)) !!}
                </div>
            </div>

            <!-- Benefits -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-6 border border-gray-100">
                <h2 class="text-xl font-bold mb-4 flex items-center">
                    <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-trophy text-yellow-600 text-sm"></i>
                    </div>
                    Hadiah & Benefit
                </h2>
                <div class="text-gray-700 leading-relaxed whitespace-pre-wrap bg-gray-50 p-4 rounded-lg">
                    {!! nl2br(e($competition->benefits)) !!}
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Organizer Info -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-100">
                <h3 class="text-lg font-bold mb-4 flex items-center">
                    <i class="fas fa-building mr-2 text-blue-600"></i>
                    Penyelenggara
                </h3>
                <div class="flex items-center space-x-3 mb-5">
                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center shadow border-2 border-white">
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
                    
                    @if($competition->mitra->address)
                    <div class="flex items-start text-gray-600">
                        <i class="fas fa-map-marker-alt mr-2 mt-0.5 w-4 text-red-500 text-xs"></i>
                        <span class="text-sm break-words">{{ Str::limit($competition->mitra->address, 80) }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Registration Panel -->
            <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-xl shadow-sm p-5 sticky top-6 border border-blue-200">
                <div class="text-center mb-6">
                    <div class="text-3xl font-bold {{ $competition->is_free ? 'text-green-600' : 'text-red-600' }} mb-1">
                        {{ $competition->formatted_fee }}
                    </div>
                    @if(!$competition->is_free)
                    <p class="text-sm text-gray-600">Biaya pendaftaran</p>
                    @endif
                </div>

                <!-- Registration Status Messages -->
                @if(isset($registrationStatus) && $registrationStatus['status'] != 'open')
                    <div class="bg-{{ $registrationStatus['color'] }}-100 border border-{{ $registrationStatus['color'] }}-300 text-{{ $registrationStatus['color'] }}-700 px-3 py-2.5 rounded-lg mb-4 text-sm">
                        <p class="font-medium">{{ $registrationStatus['message'] }}</p>
                        @if($registrationStatus['status'] == 'upcoming')
                            <p class="text-xs mt-1">Pendaftaran dibuka {{ $competition->registration_start->diffForHumans() }}</p>
                        @elseif($registrationStatus['status'] == 'closed')
                            <p class="text-xs mt-1">Ditutup {{ $competition->registration_end->diffForHumans() }}</p>
                        @endif
                    </div>
                @endif

                @if(isset($stats['is_full']) && $stats['is_full'])
                    <div class="bg-red-100 border border-red-300 text-red-700 px-3 py-2.5 rounded-lg mb-4 text-sm">
                        <p class="font-medium">Kuota peserta sudah penuh</p>
                    </div>
                @endif

                @if($isRegistered)
                    <div class="bg-green-100 border border-green-300 text-green-700 px-3 py-2.5 rounded-lg mb-4 text-sm">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-1.5 text-sm"></i>
                            <p class="font-medium">Anda sudah terdaftar</p>
                        </div>
                        @if($userRegistration)
                            <p class="text-xs mt-1">
                                Status: 
                                <span class="font-semibold {{ $userRegistration->status == 'approved' ? 'text-green-600' : ($userRegistration->status == 'pending' ? 'text-yellow-600' : 'text-red-600') }}">
                                    {{ ucfirst($userRegistration->status) }}
                                </span>
                            </p>
                        @endif
                    </div>
                    
                    @if($userRegistration && $userRegistration->status == 'pending')
                    <a href="{{ route('user.registrations.index') }}" 
                       class="block w-full bg-yellow-600 text-white py-2.5 rounded-lg font-medium hover:bg-yellow-700 transition duration-300 text-center mb-4 text-sm shadow-sm">
                        <i class="fas fa-history mr-1.5"></i>Cek Status
                    </a>
                    @endif
                @elseif(auth()->check() && auth()->user()->role === 'user')
                    @if(isset($registrationStatus) && $registrationStatus['status'] == 'open' && isset($hasAvailableSlots) && $hasAvailableSlots)
                        <!-- Registration Form -->
                        <form action="{{ route('registrations.store', $competition->id) }}" method="POST" enctype="multipart/form-data" id="registration-form">
                            @csrf
                            
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">
                                        Nama Tim <span class="text-gray-400">(Opsional)</span>
                                    </label>
                                    <input type="text" name="team_name" value="{{ old('team_name') }}"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500 text-sm">
                                </div>

                                <button type="submit" 
                                        class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-lg font-bold hover:from-blue-700 hover:to-purple-700 transition duration-300 shadow-md text-sm">
                                    <i class="fas fa-user-plus mr-1.5"></i>DAFTAR SEKARANG
                                </button>
                            </div>
                        </form>
                    @endif
                @elseif(!auth()->check())
                    <div class="text-center">
                        <p class="text-sm text-gray-600 mb-3">Login untuk mendaftar lomba</p>
                        <a href="{{ route('login') }}" 
                           class="block w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-2.5 rounded-lg font-medium hover:from-blue-700 hover:to-blue-800 transition duration-300 shadow-sm text-sm">
                            <i class="fas fa-sign-in-alt mr-1.5"></i>Login Sekarang
                        </a>
                    </div>
                @endif
                
                <!-- Share Buttons -->
                <div class="mt-6 pt-5 border-t border-blue-200">
                    <p class="text-xs text-gray-600 mb-2">Bagikan lomba ini:</p>
                    <div class="flex space-x-2">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                           target="_blank"
                           class="flex-1 bg-blue-600 text-white py-2 rounded text-center hover:bg-blue-700 transition shadow-sm text-xs">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($competition->title) }}" 
                           target="_blank"
                           class="flex-1 bg-blue-400 text-white py-2 rounded text-center hover:bg-blue-500 transition shadow-sm text-xs">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($competition->title . ' - ' . url()->current()) }}" 
                           target="_blank"
                           class="flex-1 bg-green-500 text-white py-2 rounded text-center hover:bg-green-600 transition shadow-sm text-xs">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
/* Custom styles */
.animate-pulse {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.7;
    }
}

.sticky {
    position: sticky;
    top: 20px;
}

/* Responsive */
@media (max-width: 1024px) {
    .sticky {
        position: static;
    }
}

/* Better form styling */
input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 1px rgba(59, 130, 246, 0.1);
}

/* Card hover effects */
.bg-white {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.bg-white:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
}

/* Improved image container */
.aspect-\[3\/4\] {
    aspect-ratio: 3/4;
}

.aspect-\[3\/4\] img {
    transition: transform 0.3s ease;
}

.aspect-\[3\/4\] img:hover {
    transform: scale(1.02);
}

/* Better text readability */
.text-gray-700 {
    line-height: 1.7;
}

/* Responsive typography */
@media (max-width: 640px) {
    .text-2xl {
        font-size: 1.5rem;
    }
    .text-3xl {
        font-size: 1.75rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alerts
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
    
    // Form validation
    const form = document.getElementById('registration-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const phone = form.querySelector('input[name="phone"]');
            if (phone && !/^[0-9+\-\s]+$/.test(phone.value)) {
                e.preventDefault();
                alert('Nomor telepon hanya boleh berisi angka, +, atau -');
                phone.focus();
                return false;
            }
            
            // Show loading
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memproses...';
                submitBtn.disabled = true;
                
                // Re-enable after 30 seconds
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }, 30000);
            }
        });
    }
    
    // Add smooth scroll for better UX
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            if(targetId === '#') return;
            
            const targetElement = document.querySelector(targetId);
            if(targetElement) {
                window.scrollTo({
                    top: targetElement.offsetTop - 80,
                    behavior: 'smooth'
                });
            }
        });
    });
});
</script>
@endsection