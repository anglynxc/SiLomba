@extends('layouts.app')

@section('title', 'siLomba - Platform Lomba Terpercaya')

@section('content')
<section class="bg-blue-600 text-white">
    <div class="max-w-7xl mx-auto px-4 py-20">
        <div class="text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">
                Temukan & Ikuti
                <span class="block text-yellow-300">Lomba Seru</span>
            </h1>
            <p class="text-xl mb-8 max-w-2xl mx-auto">
                Platform terpercaya untuk menemukan berbagai lomba menarik dari programming, design, bisnis, dan banyak lagi.
            </p>
            <a href="{{ route('competitions.index') }}" 
               class="bg-yellow-400 text-blue-900 px-8 py-3 rounded-lg font-semibold text-lg hover:bg-yellow-300 transition duration-300">
                Jelajahi Lomba <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Lomba Terpopuler</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($featuredCompetitions as $competition)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition duration-300">
                <img src="{{ $competition->poster ?: 'https://via.placeholder.com/400x200' }}" 
                     alt="{{ $competition->title }}" class="w-full h-48 object-cover">
                <div class="p-6">
                    <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 text-sm rounded-full mb-2">
                        {{ $competition->category->name }}
                    </span>
                    <h3 class="text-xl font-semibold mb-2">{{ $competition->title }}</h3>
                    <p class="text-gray-600 mb-4 line-clamp-2">{{ Str::limit($competition->description, 100) }}</p>
                    <div class="flex justify-between items-center text-sm text-gray-500 mb-4">
                        <span><i class="fas fa-calendar mr-1"></i> {{ $competition->registration_end->format('d M Y') }}</span>
                        <span><i class="fas fa-users mr-1"></i> {{ $competition->current_participants }} peserta</span>
                    </div>
                    <a href="{{ route('competitions.show', $competition->slug) }}" 
                       class="block w-full bg-blue-600 text-white text-center py-2 rounded-lg hover:bg-blue-700 transition duration-300">
                        Lihat Detail
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-12">Kategori Lomba</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($categories as $category)
            <div class="bg-white rounded-lg shadow-md p-6 text-center hover:shadow-lg transition duration-300">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-code text-blue-600 text-2xl"></i>
                </div>
                <h3 class="font-semibold text-lg mb-2">{{ $category->name }}</h3>
                <p class="text-gray-600 text-sm">{{ $category->description ? Str::limit($category->description, 60) : 'Various competitions' }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="py-16 bg-blue-700 text-white">
    <div class="max-w-4xl mx-auto text-center px-4">
        <h2 class="text-3xl font-bold mb-4">Siap Mengikuti Lomba?</h2>
        <p class="text-xl mb-8">Bergabunglah dengan ribuan peserta lainnya dan raih kesempatan menang!</p>
        <div class="space-x-4">
            <a href="{{ route('competitions.index') }}" 
               class="bg-white text-blue-700 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition duration-300">
                Cari Lomba
            </a>
            @guest
            <a href="{{ route('register') }}" 
               class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-700 transition duration-300">
                Daftar Sekarang
            </a>
            @endguest
        </div>
    </div>
</section>
@endsection