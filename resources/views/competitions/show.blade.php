@extends('layouts.app')

@section('title', $competition->title . ' - siLomba')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    @include('components.alert')
    
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <!-- Poster & Basic Info -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
                <img src="{{ $competition->poster ?: 'https://via.placeholder.com/800x400' }}" 
                     alt="{{ $competition->title }}" class="w-full h-64 object-cover">
                
                <div class="p-6">
                    <div class="flex flex-wrap gap-2 mb-4">
                        <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full">
                            {{ $competition->category->name }}
                        </span>
                        <span class="inline-block px-3 py-1 bg-green-100 text-green-800 text-sm rounded-full">
                            {{ ucfirst($competition->type) }}
                        </span>
                        <span class="inline-block px-3 py-1 {{ $competition->fee > 0 ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }} text-sm rounded-full">
                            {{ $competition->fee > 0 ? 'Berbayar' : 'Gratis' }}
                        </span>
                    </div>

                    <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $competition->title }}</h1>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-calendar text-blue-600 mr-3 w-5"></i>
                            <div>
                                <p class="text-sm">Pendaftaran</p>
                                <p class="font-semibold">
                                    {{ $competition->registration_start->format('d M Y') }} - {{ $competition->registration_end->format('d M Y') }}
                                </p>
                            </div>
                        </div>
                        
                        @if($competition->competition_start)
                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-flag-checkered text-green-600 mr-3 w-5"></i>
                            <div>
                                <p class="text-sm">Pelaksanaan</p>
                                <p class="font-semibold">
                                    {{ $competition->competition_start->format('d M Y') }} - {{ $competition->competition_end->format('d M Y') }}
                                </p>
                            </div>
                        </div>
                        @endif

                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-users text-purple-600 mr-3 w-5"></i>
                            <div>
                                <p class="text-sm">Peserta</p>
                                <p class="font-semibold">
                                    {{ $competition->current_participants }} 
                                    @if($competition->max_participants)
                                    / {{ $competition->max_participants }}
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center text-gray-600">
                            <i class="fas fa-eye text-orange-600 mr-3 w-5"></i>
                            <div>
                                <p class="text-sm">Dilihat</p>
                                <p class="font-semibold">{{ $competition->views }} kali</p>
                            </div>
                        </div>
                    </div>

                    @if($competition->location && in_array($competition->type, ['offline', 'hybrid']))
                    <div class="flex items-center text-gray-600 mb-4">
                        <i class="fas fa-map-marker-alt text-red-600 mr-3 w-5"></i>
                        <div>
                            <p class="text-sm">Lokasi</p>
                            <p class="font-semibold">{{ $competition->location }}</p>
                        </div>
                    </div>
                    @endif

                    @if($competition->website)
                    <div class="flex items-center text-gray-600 mb-6">
                        <i class="fas fa-globe text-blue-600 mr-3 w-5"></i>
                        <div>
                            <p class="text-sm">Website</p>
                            <a href="{{ $competition->website }}" target="_blank" class="font-semibold text-blue-600 hover:underline">
                                {{ $competition->website }}
                            </a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Description -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-semibold mb-4">Deskripsi Lomba</h2>
                <div class="prose max-w-none">
                    {!! nl2br(e($competition->description)) !!}
                </div>
            </div>

            <!-- Requirements -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-semibold mb-4">Persyaratan</h2>
                <div class="prose max-w-none">
                    {!! nl2br(e($competition->requirements)) !!}
                </div>
            </div>

            <!-- Benefits -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold mb-4">Hadiah & Benefit</h2>
                <div class="prose max-w-none">
                    {!! nl2br(e($competition->benefits)) !!}
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Organizer Info -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold mb-4">Penyelenggara</h3>
                <div class="flex items-center space-x-3 mb-4">
                    <img src="{{ $competition->mitra->avatar ?: 'https://via.placeholder.com/50' }}" 
                         alt="{{ $competition->mitra->name }}" class="w-12 h-12 rounded-full">
                    <div>
                        <p class="font-semibold">{{ $competition->mitra->name }}</p>
                        <p class="text-sm text-gray-600">{{ $competition->mitra->organization }}</p>
                    </div>
                </div>
                @if($competition->mitra->phone)
                <div class="flex items-center text-sm text-gray-600 mb-2">
                    <i class="fas fa-phone mr-2 w-4"></i>
                    <span>{{ $competition->mitra->phone }}</span>
                </div>
                @endif
                <div class="flex items-center text-sm text-gray-600">
                    <i class="fas fa-envelope mr-2 w-4"></i>
                    <span>{{ $competition->mitra->email }}</span>
                </div>
            </div>

            <!-- Registration Panel -->
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-6">
                <div class="text-center mb-6">
                    <span class="text-3xl font-bold {{ $competition->fee > 0 ? 'text-red-600' : 'text-green-600' }}">
                        {{ $competition->fee > 0 ? 'Rp ' . number_format($competition->fee, 0, ',', '.') : 'GRATIS' }}
                    </span>
                </div>

                @php
                    $isRegistrationOpen = now()->between($competition->registration_start, $competition->registration_end);
                    $isFull = $competition->max_participants && $competition->current_participants >= $competition->max_participants;
                @endphp

                @if(!$isRegistrationOpen)
                    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
                        <p class="text-sm">Pendaftaran sudah ditutup</p>
                    </div>
                @elseif($isFull)
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <p class="text-sm">Kuota peserta sudah penuh</p>
                    </div>
                @elseif($isRegistered)
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                        <p class="text-sm">Anda sudah terdaftar di lomba ini</p>
                    </div>
                @elseif(auth()->check() && auth()->user()->role === 'user')
                    <!-- Registration Form -->
                    <form action="{{ route('registrations.store', $competition->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Tim (Opsional)</label>
                                <input type="text" name="team_name" 
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon *</label>
                                <input type="tel" name="phone" value="{{ auth()->user()->phone }}" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Email *</label>
                                <input type="email" name="email" value="{{ auth()->user()->email }}" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap *</label>
                                <textarea name="address" rows="3" required
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('address') }}</textarea>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Institusi/Sekolah *</label>
                                <input type="text" name="institution" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>

                            @if($competition->fee > 0)
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Bukti Pembayaran *</label>
                                <input type="file" name="proof_payment" accept="image/*" required
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <p class="text-xs text-gray-500 mt-1">Upload bukti transfer pembayaran</p>
                            </div>
                            @endif

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Informasi Tambahan</label>
                                <textarea name="additional_info" rows="3"
                                          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                                          placeholder="Pengalaman, portfolio, atau informasi lain yang relevan...">{{ old('additional_info') }}</textarea>
                            </div>

                            <button type="submit" 
                                    class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                                Daftar Sekarang
                            </button>
                        </div>
                    </form>
                @elseif(!auth()->check())
                    <div class="text-center">
                        <p class="text-gray-600 mb-4">Login untuk mendaftar lomba</p>
                        <a href="{{ route('login') }}" 
                           class="block w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition duration-300">
                            Login
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection