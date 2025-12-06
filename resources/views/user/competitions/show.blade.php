@extends('layouts.user') {{-- atau layouts.user tergantung kebutuhan --}}

@section('title', $competition->title . ' - siLomba')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    @include('components.alert')
    @php
    // Fallback untuk variable yang mungkin tidak ada
    if (!isset($stats)) {
        $approvedCount = $competition->registrations->where('status', 'approved')->count() ?? 0;
        $pendingCount = $competition->registrations->where('status', 'pending')->count() ?? 0;
        
        $stats = [
            'approved' => $approvedCount,
            'pending' => $pendingCount,
            'is_full' => $competition->max_participants && $approvedCount >= $competition->max_participants,
            'available_slots' => $competition->max_participants ? 
                                max(0, $competition->max_participants - $approvedCount) : 
                                null,
        ];
    }
    
    if (!isset($registrationStatus)) {
        $now = now();
        if ($competition->registration_start && $now->lessThan($competition->registration_start)) {
            $registrationStatus = ['status' => 'upcoming', 'color' => 'blue', 'message' => 'Pendaftaran akan segera dibuka'];
        } elseif ($competition->registration_end && $now->greaterThan($competition->registration_end)) {
            $registrationStatus = ['status' => 'closed', 'color' => 'gray', 'message' => 'Pendaftaran telah ditutup'];
        } else {
            $registrationStatus = ['status' => 'open', 'color' => 'green', 'message' => 'Pendaftaran sedang dibuka'];
        }
    }
    
    if (!isset($isRegistered)) {
        $isRegistered = false;
        if (auth()->check()) {
            $userRegistration = \App\Models\Registration::where('user_id', auth()->id())
                ->where('competition_id', $competition->id)
                ->first();
            $isRegistered = $userRegistration ? true : false;
        }
    }
    
    if (!isset($hasAvailableSlots)) {
        $approvedCount = $stats['approved'] ?? 0;
        $hasAvailableSlots = !$competition->max_participants || $approvedCount < $competition->max_participants;
    }
@endphp
    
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
            <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6 relative">
                <!-- Main Image -->
                <div class="relative h-64 md:h-80 bg-gray-100">
                    <img src="{{ $competition->image_url }}" 
                         alt="{{ $competition->title }}" 
                         class="w-full h-full object-cover">
                    
                    <!-- Status Badge -->
                    <div class="absolute top-2 left-2">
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
                        
                        <span class="px-2 py-1 rounded text-xs font-bold {{ $badgeClass }} shadow">
                            {{ $badgeText }}
                        </span>
                    </div>
                </div>
                
                <!-- Basic Info -->
                <div class="p-6">
                    <div class="flex flex-wrap gap-2 mb-4">
                        <!-- Category Badge -->
                        <span class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full">
                            <i class="fas fa-tag mr-1 text-xs"></i>
                            {{ $competition->category->name ?? 'Umum' }}
                        </span>
                        
                        <!-- Type Badge -->
                        <span class="inline-flex items-center px-3 py-1 bg-purple-100 text-purple-800 text-sm rounded-full">
                            <i class="fas 
                                @if($competition->type == 'online') fa-globe
                                @elseif($competition->type == 'offline') fa-map-marker-alt
                                @else fa-exchange-alt @endif
                                mr-1 text-xs">
                            </i>
                            {{ ucfirst($competition->type) }}
                        </span>
                        
                        <!-- Fee Badge -->
                        <span class="inline-flex items-center px-3 py-1 {{ $competition->is_free ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} text-sm rounded-full">
                            <i class="fas {{ $competition->is_free ? 'fa-gift' : 'fa-money-bill-wave' }} mr-1 text-xs"></i>
                            {{ $competition->formatted_fee }}
                        </span>
                        
                        <!-- Participants Status -->
                        @if($competition->max_participants)
                        <span class="inline-flex items-center px-3 py-1 {{ $stats['is_full'] ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }} text-sm rounded-full">
                            <i class="fas fa-users mr-1 text-xs"></i>
{{ isset($stats['approved']) ? $stats['approved'] : 0 }}/{{ $competition->max_participants }}
                        </span>
                        @endif
                    </div>

                    <h1 class="text-2xl md:text-3xl font-bold text-gray-900 mb-4 break-words">
                        {{ $competition->title }}
                    </h1>
                    
                    <!-- Stats Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <!-- Registration Dates -->
                        <div class="flex items-start text-gray-600">
                            <i class="fas fa-calendar-alt text-blue-600 mr-3 mt-1 w-5"></i>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm text-gray-500">Pendaftaran</p>
                                <p class="font-semibold break-words">
                                    {{ $competition->formatted_registration_start }} - {{ $competition->formatted_registration_end }}
                                </p>
                                @if($competition->is_upcoming)
                                <p class="text-xs text-blue-600 mt-1 break-words">
                                    <i class="fas fa-clock mr-1"></i>
                                    Dibuka dalam {{ $competition->registration_start->diffForHumans() }}
                                </p>
                                @elseif($competition->registration_status == 'open')
                                <p class="text-xs text-green-600 mt-1 break-words">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Berakhir {{ $competition->registration_end->diffForHumans() }}
                                </p>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Competition Dates -->
                        <div class="flex items-start text-gray-600">
                            <i class="fas fa-flag-checkered text-green-600 mr-3 mt-1 w-5"></i>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm text-gray-500">Pelaksanaan</p>
                                <p class="font-semibold break-words">
                                    {{ $competition->formatted_start_date }} - {{ $competition->formatted_end_date }}
                                </p>
                                @if($competition->is_upcoming && $competition->days_until_start)
                                <p class="text-xs text-blue-600 mt-1 break-words">
                                    <i class="fas fa-hourglass-start mr-1"></i>
                                    Dimulai dalam {{ $competition->days_until_start }} hari
                                </p>
                                @elseif($competition->is_ongoing && $competition->days_until_end)
                                <p class="text-xs text-green-600 mt-1 break-words">
                                    <i class="fas fa-hourglass-end mr-1"></i>
                                    Berakhir dalam {{ $competition->days_until_end }} hari
                                </p>
                                @endif
                            </div>
                        </div>

                    <!-- Participants Stats -->
<div class="flex items-center text-gray-600">
    <i class="fas fa-users text-purple-600 mr-3 w-5"></i>
    <div class="min-w-0 flex-1">
        <p class="text-sm text-gray-500">Peserta</p>
        <p class="font-semibold break-words">
            {{ isset($stats['approved']) ? $stats['approved'] : 0 }} terdaftar
            @if(isset($stats['pending']) && $stats['pending'] > 0)
                <span class="text-yellow-600 text-sm break-words">(+{{ $stats['pending'] }} pending)</span>
            @endif
        </p>
        @if($competition->max_participants && isset($stats['available_slots']))
        <p class="text-xs text-gray-500 mt-1 break-words">
            {{ $stats['available_slots'] }} slot tersedia
        </p>
        @endif
    </div>
</div>

                        <!-- Views -->
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-eye text-orange-600 mr-3 w-5"></i>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm text-gray-500">Dilihat</p>
                                <p class="font-semibold break-words">{{ number_format($competition->views ?? 0) }} kali</p>
                            </div>
                        </div>
                    </div>

                    <!-- Location & Website -->
                    @if($competition->location && in_array($competition->type, ['offline', 'hybrid']))
                    <div class="flex items-start text-gray-600 mb-4">
                        <i class="fas fa-map-marker-alt text-red-600 mr-3 mt-1 w-5"></i>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm text-gray-500">Lokasi</p>
                            <p class="font-semibold break-words">{{ $competition->location }}</p>
                        </div>
                    </div>
                    @endif

                    @if($competition->website)
                    <div class="flex items-start text-gray-600 mb-6">
                        <i class="fas fa-globe text-blue-600 mr-3 mt-1 w-5"></i>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm text-gray-500">Website Resmi</p>
                            <a href="{{ $competition->website }}" target="_blank" 
                               class="font-semibold text-blue-600 hover:text-blue-800 hover:underline break-all">
                                {{ $competition->website }}
                                <i class="fas fa-external-link-alt ml-1 text-xs"></i>
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Description -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-semibold mb-4 flex items-center">
                    <i class="fas fa-info-circle text-blue-600 mr-2"></i>
                    Deskripsi Lomba
                </h2>
                <div class="prose max-w-none">
                    <div class="text-gray-700 whitespace-pre-wrap break-words leading-relaxed">
                        {!! nl2br(e($competition->description)) !!}
                    </div>
                </div>
            </div>

            <!-- Requirements -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-semibold mb-4 flex items-center">
                    <i class="fas fa-list-check text-green-600 mr-2"></i>
                    Persyaratan
                </h2>
                <div class="prose max-w-none">
                    <div class="text-gray-700 whitespace-pre-wrap break-words leading-relaxed">
                        {!! nl2br(e($competition->requirements)) !!}
                    </div>
                </div>
            </div>

            <!-- Benefits -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold mb-4 flex items-center">
                    <i class="fas fa-trophy text-yellow-600 mr-2"></i>
                    Hadiah & Benefit
                </h2>
                <div class="prose max-w-none">
                    <div class="text-gray-700 whitespace-pre-wrap break-words leading-relaxed">
                        {!! nl2br(e($competition->benefits)) !!}
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Organizer Info -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4 flex items-center">
                    <i class="fas fa-building mr-2 text-blue-600"></i>
                    Penyelenggara
                </h3>
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-16 h-16 rounded-full bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center shadow-sm flex-shrink-0">
                        @if($competition->mitra->avatar)
                            <img src="{{ $competition->mitra->avatar }}" 
                                 alt="{{ $competition->mitra->name }}" 
                                 class="w-14 h-14 rounded-full object-cover">
                        @else
                            <i class="fas fa-building text-blue-600 text-xl"></i>
                        @endif
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold text-gray-900 break-words">{{ $competition->mitra->name }}</p>
                        <p class="text-sm text-gray-600 break-words">{{ $competition->mitra->organization }}</p>
                    </div>
                </div>
                
                <div class="space-y-2">
                    @if($competition->mitra->phone)
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-phone mr-2 w-4 flex-shrink-0"></i>
                        <span class="break-words">{{ $competition->mitra->phone }}</span>
                    </div>
                    @endif
                    
                    <div class="flex items-center text-sm text-gray-600">
                        <i class="fas fa-envelope mr-2 w-4 flex-shrink-0"></i>
                        <span class="break-all">{{ $competition->mitra->email }}</span>
                    </div>
                    
                    @if($competition->mitra->address)
                    <div class="flex items-start text-sm text-gray-600">
                        <i class="fas fa-map-marker-alt mr-2 mt-0.5 w-4 flex-shrink-0"></i>
                        <span class="break-words">{{ $competition->mitra->address }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Registration Panel -->
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-6">
                <div class="text-center mb-6">
                    <div class="text-3xl font-bold {{ $competition->is_free ? 'text-green-600' : 'text-red-600' }} break-words">
                        {{ $competition->formatted_fee }}
                    </div>
                    @if(!$competition->is_free)
                    <p class="text-sm text-gray-500 mt-1 break-words">Biaya pendaftaran</p>
                    @endif
                </div>
<!-- Registration Status Messages -->
@if(isset($registrationStatus) && $registrationStatus['status'] != 'open')
    <div class="bg-{{ $registrationStatus['color'] }}-100 border border-{{ $registrationStatus['color'] }}-400 text-{{ $registrationStatus['color'] }}-700 px-4 py-3 rounded mb-4">
        <p class="text-sm font-medium break-words">{{ $registrationStatus['message'] }}</p>
        @if($registrationStatus['status'] == 'upcoming')
            <p class="text-xs mt-1 break-words">Pendaftaran dibuka {{ $competition->registration_start->diffForHumans() }}</p>
        @elseif($registrationStatus['status'] == 'closed')
            <p class="text-xs mt-1 break-words">Ditutup {{ $competition->registration_end->diffForHumans() }}</p>
        @endif
    </div>
@endif

@if(isset($stats['is_full']) && $stats['is_full'])
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <p class="text-sm font-medium break-words">Kuota peserta sudah penuh</p>
                    </div>
                @endif

             @if($isRegistered)
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            <p class="text-sm font-medium break-words">Anda sudah terdaftar</p>
        </div>
        @if($userRegistration)
            <p class="text-xs mt-1 break-words">Status: 
                <span class="font-semibold {{ $userRegistration->status == 'approved' ? 'text-green-600' : ($userRegistration->status == 'pending' ? 'text-yellow-600' : 'text-red-600') }}">
                    {{ ucfirst($userRegistration->status) }}
                </span>
            </p>
        @endif
    </div>
                    
                    @if($userRegistration && $userRegistration->status == 'pending')
                    <a href="{{ route('user.registrations.index') }}" 
                       class="block w-full bg-yellow-600 text-white py-3 rounded-lg font-semibold hover:bg-yellow-700 transition duration-300 text-center mb-4">
                        <i class="fas fa-history mr-2"></i>Cek Status Pendaftaran
                    </a>
                    @endif
@elseif(auth()->check() && auth()->user()->role === 'user')
    @if(isset($registrationStatus) && $registrationStatus['status'] == 'open' && isset($hasAvailableSlots) && $hasAvailableSlots)
                        <!-- Registration Form -->
                        <form action="{{ route('registrations.store', $competition->id) }}" method="POST" enctype="multipart/form-data" id="registration-form">
                            @csrf
                            
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1 break-words">
                                        Nama Tim <span class="text-gray-400 text-xs">(Opsional)</span>
                                    </label>
                                    <input type="text" name="team_name" value="{{ old('team_name') }}"
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 break-words">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1 break-words">
                                        Nomor Telepon <span class="text-red-500">*</span>
                                    </label>
                                    <input type="tel" name="phone" value="{{ auth()->user()->phone ?? old('phone') }}" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 break-words">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1 break-words">
                                        Email <span class="text-red-500">*</span>
                                    </label>
                                    <input type="email" name="email" value="{{ auth()->user()->email ?? old('email') }}" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 break-words">
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1 break-words">
                                        Alamat Lengkap <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="address" rows="3" required
                                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 break-words whitespace-pre-wrap">{{ old('address', auth()->user()->address ?? '') }}</textarea>
                                </div>

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1 break-words">
                                        Institusi/Sekolah <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="institution" value="{{ old('institution', auth()->user()->institution ?? '') }}" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 break-words">
                                </div>

                                @if(!$competition->is_free)
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1 break-words">
                                        Bukti Pembayaran <span class="text-red-500">*</span>
                                    </label>
                                    <input type="file" name="proof_payment" accept="image/*,.pdf" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <p class="text-xs text-gray-500 mt-1 break-words">Format: JPG, PNG, PDF (maks. 2MB)</p>
                                </div>
                                @endif

                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1 break-words">
                                        Informasi Tambahan
                                    </label>
                                    <textarea name="additional_info" rows="3"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 break-words whitespace-pre-wrap"
                                              placeholder="Pengalaman, portfolio, atau informasi lain yang relevan...">{{ old('additional_info') }}</textarea>
                                </div>

                                <button type="submit" 
                                        class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 transition duration-300 shadow-md hover:shadow-lg">
                                    <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                                </button>
                            </div>
                        </form>
                    @endif
                @elseif(!auth()->check())
                    <div class="text-center">
                        <p class="text-gray-600 mb-4 break-words">Login untuk mendaftar lomba</p>
                        <a href="{{ route('login') }}" 
                           class="block w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                            <i class="fas fa-sign-in-alt mr-2"></i>Login
                        </a>
                    </div>
                @endif
                
                <!-- Share Buttons -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <p class="text-sm text-gray-600 mb-2 break-words">Bagikan lomba ini:</p>
                    <div class="flex space-x-2">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" 
                           target="_blank"
                           class="flex-1 bg-blue-600 text-white py-2 rounded text-center hover:bg-blue-700 transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode($competition->title) }}" 
                           target="_blank"
                           class="flex-1 bg-blue-400 text-white py-2 rounded text-center hover:bg-blue-500 transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($competition->title . ' - ' . url()->current()) }}" 
                           target="_blank"
                           class="flex-1 bg-green-500 text-white py-2 rounded text-center hover:bg-green-600 transition">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Related Competitions -->
            @if(isset($relatedCompetitions) && $relatedCompetitions->count() > 0)
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4 flex items-center">
                    <i class="fas fa-bolt text-yellow-600 mr-2"></i>
                    Lomba Serupa
                </h3>
                <div class="space-y-4">
                    @foreach($relatedCompetitions as $related)
                    <a href="{{ route('public.competitions.show', $related->slug) }}" 
                       class="block border border-gray-200 rounded-lg p-3 hover:bg-gray-50 transition">
                        <div class="flex items-center">
                            @if($related->poster)
                            <img src="{{ $related->image_url }}" 
                                 alt="{{ $related->title }}" 
                                 class="w-16 h-16 object-cover rounded-lg mr-3 flex-shrink-0">
                            @else
                            <div class="w-16 h-16 bg-gradient-to-br from-blue-100 to-purple-100 rounded-lg flex items-center justify-center mr-3 flex-shrink-0">
                                <i class="fas fa-trophy text-blue-600"></i>
                            </div>
                            @endif
                            <div class="min-w-0 flex-1">
                                <p class="font-medium text-sm text-gray-900 truncate">{{ $related->title }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    <i class="fas fa-calendar mr-1"></i>
                                    {{ $related->formatted_start_date }}
                                </p>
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
/* Text handling utilities */
.break-words {
    word-wrap: break-word;
    overflow-wrap: break-word;
    word-break: break-word;
}

.break-all {
    word-break: break-all;
}

.whitespace-pre-wrap {
    white-space: pre-wrap;
}

.leading-relaxed {
    line-height: 1.625;
}

.min-w-0 {
    min-width: 0;
}

.flex-shrink-0 {
    flex-shrink: 0;
}

.flex-1 {
    flex: 1 1 0%;
}

/* Prose improvements */
.prose {
    max-width: none;
    color: #374151;
    line-height: 1.75;
}

.prose p {
    margin-bottom: 1rem;
}

/* Scrollbar styling */
.scrollbar-thin {
    scrollbar-width: thin;
}

.scrollbar-thin::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}

.scrollbar-thin::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.scrollbar-thin::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.scrollbar-thin::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Animation */
.animate-pulse {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.5;
    }
}

/* Responsive fixes */
@media (max-width: 768px) {
    .lg\:grid-cols-3 {
        grid-template-columns: 1fr;
    }
    
    .lg\:col-span-2 {
        grid-column: span 1;
    }
    
    .sticky {
        position: static;
    }
}

/* Long text with read more */
.long-text-container {
    position: relative;
}

.long-text-collapsed {
    max-height: 200px;
    overflow: hidden;
    position: relative;
}

.long-text-collapsed::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 60px;
    background: linear-gradient(to bottom, transparent, white);
}

.read-more-btn {
    background: none;
    border: none;
    color: #3b82f6;
    font-weight: 500;
    cursor: pointer;
    padding: 0;
    margin-top: 0.5rem;
}

.read-more-btn:hover {
    color: #1d4ed8;
    text-decoration: underline;
}
</style>

<script>
// Auto-hide alert messages
document.addEventListener('DOMContentLoaded', function() {
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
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
            }
        });
    }
    
    // Read more functionality for long text
    const longTextElements = document.querySelectorAll('.long-text-container');
    longTextElements.forEach(container => {
        const textElement = container.querySelector('.long-text-content');
        const button = container.querySelector('.read-more-btn');
        
        if (textElement && button) {
            // Check if text is longer than max height
            if (textElement.scrollHeight > 200) {
                textElement.classList.add('long-text-collapsed');
                button.style.display = 'block';
                
                button.addEventListener('click', function() {
                    textElement.classList.toggle('long-text-collapsed');
                    this.textContent = textElement.classList.contains('long-text-collapsed') 
                        ? 'Baca selengkapnya...' 
                        : 'Tampilkan lebih sedikit';
                });
            } else {
                button.style.display = 'none';
            }
        }
    });
});
</script>
@endsection