@extends('layouts.user')

@section('title', $competition->title . ' - SiLomba')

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
            $registrationStatus = ['status' => 'upcoming', 'message' => 'Pendaftaran akan segera dibuka'];
        } elseif ($competition->registration_end && $now->greaterThan($competition->registration_end)) {
            $registrationStatus = ['status' => 'closed', 'message' => 'Pendaftaran telah ditutup'];
        } else {
            $registrationStatus = ['status' => 'open', 'message' => 'Pendaftaran sedang dibuka'];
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
        <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg">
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
            <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
                <!-- Main Image - Poster Vertikal -->
                <div class="relative bg-gray-50 p-6">
                    <div class="flex justify-center items-center">
                        <div class="relative w-full max-w-md">
                            <div class="aspect-[3/4] relative overflow-hidden rounded-lg shadow-lg">
                                <img src="{{ $competition->image_url }}" 
                                     alt="{{ $competition->title }}" 
                                     class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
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
                    
                    <!-- Badges -->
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

                    <!-- Stats Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-8">
                        <!-- Registration Dates -->
                        <div class="flex items-start space-x-3 bg-blue-50 p-4 rounded-lg">
                            <div class="flex-shrink-0 w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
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
                        
                        <!-- Competition Dates -->
                        <div class="flex items-start space-x-3 bg-green-50 p-4 rounded-lg">
                            <div class="flex-shrink-0 w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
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

                        <!-- Participants Stats -->
                        <div class="flex items-start space-x-3 bg-purple-50 p-4 rounded-lg">
                            <div class="flex-shrink-0 w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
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

                        <!-- Views -->
                        <div class="flex items-start space-x-3 bg-orange-50 p-4 rounded-lg">
                            <div class="flex-shrink-0 w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-eye text-orange-600"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-semibold text-gray-700 text-sm mb-1">Dilihat</h4>
                                <p class="text-sm font-bold text-gray-900">{{ number_format($competition->views ?? 0) }} kali</p>
                            </div>
                        </div>
                    </div>

                    <!-- Location & Website -->
                    @if($competition->location && in_array($competition->type, ['offline', 'hybrid']))
                    <div class="flex items-start mb-4 p-3 bg-red-50 rounded-lg">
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
                    <div class="flex items-start mb-6 p-3 bg-blue-50 rounded-lg">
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

            <!-- Description dengan Formatting -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-bold mb-4 flex items-center text-gray-800">
                    <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-info-circle text-blue-600 text-sm"></i>
                    </div>
                    Deskripsi Lomba
                </h2>
                <div class="content-format text-gray-700 leading-relaxed">
                    @php
                        // Mengubah format teks menjadi HTML dengan support list
                        $description = nl2br(e($competition->description));
                        // Format bullet points dan list
                        $description = preg_replace('/^-\s*(.*)$/m', '<li>$1</li>', $description);
                        $description = preg_replace('/(<li>.*<\/li>)/s', '<ul class="list-disc pl-5 my-3 space-y-1">$1</ul>', $description);
                        // Format nomor list
                        $description = preg_replace('/^\d+\.\s*(.*)$/m', '<li>$1</li>', $description);
                        $description = preg_replace('/(<li>.*<\/li>(?:(?!<\/?ul>).)*<\/li>)/s', '<ol class="list-decimal pl-5 my-3 space-y-1">$1</ol>', $description);
                        // Format bold
                        $description = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $description);
                        // Format italic
                        $description = preg_replace('/\*(.*?)\*/', '<em>$1</em>', $description);
                    @endphp
                    {!! $description !!}
                </div>
            </div>

            <!-- Requirements dengan Formatting -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-bold mb-4 flex items-center text-gray-800">
                    <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-list-check text-green-600 text-sm"></i>
                    </div>
                    Persyaratan
                </h2>
                <div class="content-format text-gray-700 leading-relaxed">
                    @php
                        // Mengubah format teks menjadi HTML dengan support list
                        $requirements = nl2br(e($competition->requirements));
                        // Format bullet points dan list
                        $requirements = preg_replace('/^-\s*(.*)$/m', '<li>$1</li>', $requirements);
                        $requirements = preg_replace('/(<li>.*<\/li>)/s', '<ul class="list-disc pl-5 my-3 space-y-2">$1</ul>', $requirements);
                        // Format nomor list
                        $requirements = preg_replace('/^\d+\.\s*(.*)$/m', '<li>$1</li>', $requirements);
                        $requirements = preg_replace('/(<li>.*<\/li>(?:(?!<\/?ol>).)*<\/li>)/s', '<ol class="list-decimal pl-5 my-3 space-y-2">$1</ol>', $requirements);
                        // Format bold
                        $requirements = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $requirements);
                        // Format italic
                        $requirements = preg_replace('/\*(.*?)\*/', '<em>$1</em>', $requirements);
                    @endphp
                    {!! $requirements !!}
                </div>
            </div>

            <!-- Benefits dengan Formatting -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-bold mb-4 flex items-center text-gray-800">
                    <div class="w-8 h-8 bg-yellow-100 rounded-lg flex items-center justify-center mr-3">
                        <i class="fas fa-trophy text-yellow-600 text-sm"></i>
                    </div>
                    Hadiah & Benefit
                </h2>
                <div class="content-format text-gray-700 leading-relaxed">
                    @php
                        // Mengubah format teks menjadi HTML dengan support list
                        $benefits = nl2br(e($competition->benefits));
                        // Format bullet points dan list
                        $benefits = preg_replace('/^-\s*(.*)$/m', '<li>$1</li>', $benefits);
                        $benefits = preg_replace('/(<li>.*<\/li>)/s', '<ul class="list-disc pl-5 my-3 space-y-2">$1</ul>', $benefits);
                        // Format nomor list
                        $benefits = preg_replace('/^\d+\.\s*(.*)$/m', '<li>$1</li>', $benefits);
                        $benefits = preg_replace('/(<li>.*<\/li>(?:(?!<\/?ol>).)*<\/li>)/s', '<ol class="list-decimal pl-5 my-3 space-y-2">$1</ol>', $benefits);
                        // Format bold
                        $benefits = preg_replace('/\*\*(.*?)\*\*/', '<strong>$1</strong>', $benefits);
                        // Format italic
                        $benefits = preg_replace('/\*(.*?)\*/', '<em>$1</em>', $benefits);
                    @endphp
                    {!! $benefits !!}
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Organizer Info -->
            <div class="bg-white rounded-lg shadow-md p-6">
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
                    
                    @if($competition->mitra->address)
                    <div class="flex items-start text-gray-600">
                        <i class="fas fa-map-marker-alt mr-2 mt-0.5 w-4 text-red-500 text-xs"></i>
                        <span class="text-sm break-words">{{ Str::limit($competition->mitra->address, 80) }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Registration Panel -->
            <div class="bg-gradient-to-br from-blue-50 to-purple-50 rounded-lg shadow-lg p-6 sticky top-6 border border-blue-100">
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

                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">
                                        Nomor Telepon <span class="text-red-500">*</span>
                                    </label>
                                    <input type="tel" name="phone" value="{{ auth()->user()->phone ?? old('phone') }}" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500 text-sm">
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">
                                        Email <span class="text-red-500">*</span>
                                    </label>
                                    <input type="email" name="email" value="{{ auth()->user()->email ?? old('email') }}" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500 text-sm">
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">
                                        Alamat Lengkap <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="address" rows="2" required
                                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500 text-sm">{{ old('address', auth()->user()->address ?? '') }}</textarea>
                                </div>

                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">
                                        Institusi/Sekolah <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="institution" value="{{ old('institution', auth()->user()->institution ?? '') }}" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500 text-sm">
                                </div>

                                @if(!$competition->is_free)
                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">
                                        Bukti Pembayaran <span class="text-red-500">*</span>
                                    </label>
                                    <input type="file" name="proof_payment" accept="image/*,.pdf" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500 text-sm">
                                    <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, PDF (maks. 2MB)</p>
                                </div>
                                @endif

                                <div>
                                    <label class="block text-xs font-medium text-gray-700 mb-1">
                                        Informasi Tambahan
                                    </label>
                                    <textarea name="additional_info" rows="2"
                                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-1 focus:ring-blue-500 text-sm"
                                              placeholder="Pengalaman, portfolio, atau informasi lain yang relevan...">{{ old('additional_info') }}</textarea>
                                </div>

                                <button type="submit" 
                                        class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-lg font-bold hover:from-blue-700 hover:to-purple-700 transition duration-300 shadow-md text-sm mt-2">
                                    <i class="fas fa-user-plus mr-1.5"></i>DAFTAR SEKARANG
                                </button>
                            </div>
                        </form>
                    @endif
                @elseif(!auth()->check())
                    <div class="text-center">
                        <p class="text-sm text-gray-600 mb-3">Login untuk mendaftar lomba</p>
                        <a href="{{ route('login') }}" 
                           class="block w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-2.5 rounded-lg font-medium hover:from-blue-700 hover:to-blue-800 transition duration-300 text-sm shadow-sm">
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
input:focus, textarea:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 1px rgba(59, 130, 246, 0.1);
}

/* Card hover effects */
.bg-white {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.bg-white:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

/* Improved image container */
.aspect-\[3\/4\] {
    aspect-ratio: 3/4;
}

.aspect-\[3\/4\] img {
    transition: transform 0.3s ease;
}

/* Content Formatting */
.content-format {
    line-height: 1.7;
}

.content-format ul {
    margin: 1rem 0;
    padding-left: 1.5rem;
}

.content-format ol {
    margin: 1rem 0;
    padding-left: 1.5rem;
}

.content-format li {
    margin-bottom: 0.5rem;
}

.content-format strong {
    font-weight: 700;
    color: #1f2937;
}

.content-format em {
    font-style: italic;
    color: #4b5563;
}

.content-format p {
    margin-bottom: 1rem;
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
            
            // File size validation
            const fileInput = form.querySelector('input[name="proof_payment"]');
            if (fileInput && fileInput.files.length > 0) {
                const fileSize = fileInput.files[0].size;
                const maxSize = 2 * 1024 * 1024; // 2MB
                
                if (fileSize > maxSize) {
                    e.preventDefault();
                    alert('Ukuran file maksimal 2MB');
                    fileInput.focus();
                    return false;
                }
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