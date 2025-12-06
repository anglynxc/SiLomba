@extends('layouts.user')

@section('title', 'Dashboard User - siLomba')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
    <p class="text-gray-600 mt-2">Selamat datang, {{ auth()->user()->name }}!</p>
</div>
{{-- Stats Cards --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow p-6 border border-gray-200">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-blue-100 text-blue-600">
                <i class="fas fa-trophy text-xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-2xl font-bold text-gray-800">{{ $stats['total_competitions'] }}</h3>
                <p class="text-gray-600 text-sm">Total Lomba Diikuti</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow p-6 border border-gray-200">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-green-100 text-green-600">
                <i class="fas fa-check-circle text-xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-2xl font-bold text-gray-800">{{ $stats['completed_competitions'] }}</h3>
                <p class="text-gray-600 text-sm">Lomba Selesai</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow p-6 border border-gray-200">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-yellow-100 text-yellow-600">
                <i class="fas fa-spinner text-xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-2xl font-bold text-gray-800">{{ $stats['ongoing_competitions'] }}</h3>
                <p class="text-gray-600 text-sm">Lomba Berlangsung</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow p-6 border border-gray-200">
        <div class="flex items-center">
            <div class="p-3 rounded-lg bg-purple-100 text-purple-600">
                <i class="fas fa-clock text-xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-2xl font-bold text-gray-800">{{ $stats['pending_competitions'] }}</h3>
                <p class="text-gray-600 text-sm">Menunggu Konfirmasi</p>
            </div>
        </div>
    </div>
</div>

{{-- Rekomendasi Lomba --}}
@if($upcomingCompetitions->count() > 0)
<div class="bg-white rounded-xl shadow p-6 border border-gray-200 mb-8">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800">Rekomendasi Lomba untuk Anda</h2>
        <a href="{{ route('user.competitions.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
            Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach($upcomingCompetitions as $competition)
        <div class="border border-gray-200 rounded-lg overflow-hidden hover:shadow-md transition duration-200">
            @if($competition->featured_image)
            <img src="{{ $competition->featured_image_url }}" 
                 alt="{{ $competition->title }}"
                 class="w-full h-40 object-cover">
            @else
            <div class="w-full h-40 bg-gradient-to-r from-blue-100 to-purple-100 flex items-center justify-center">
                <i class="fas fa-trophy text-3xl text-gray-400"></i>
            </div>
            @endif
            
            <div class="p-4">
                <span class="inline-block px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 mb-2">
                    {{ $competition->category->name ?? 'Umum' }}
                </span>
                <h3 class="font-bold text-gray-800 mb-2 line-clamp-2">{{ $competition->title }}</h3>
                <div class="flex items-center text-sm text-gray-600 mb-3">
                    <i class="far fa-calendar-alt mr-2"></i>
                    <span>{{ $competition->competition_start->format('d M Y') }}</span>
                </div>
                <a href="{{ route('user.competitions.show', $competition->id) }}" 
                   class="block w-full text-center bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700 transition duration-200 text-sm">
                    Lihat Detail
                </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- Lomba yang Diikuti --}}
@if($myUpcomingCompetitions->count() > 0)
<div class="bg-white rounded-xl shadow p-6 border border-gray-200">
    <h2 class="text-xl font-bold text-gray-800 mb-6">Lomba yang Sedang Anda Ikuti</h2>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lomba</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Mulai</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($myUpcomingCompetitions as $registration)
                <tr>
                    <td class="px-4 py-4">
                        <div class="font-medium text-gray-900">{{ $registration->competition->title }}</div>
                    </td>
                    <td class="px-4 py-4">
                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                            {{ $registration->competition->category->name ?? 'Umum' }}
                        </span>
                    </td>
                    <td class="px-4 py-4 text-sm text-gray-600">
                        {{ $registration->competition->competition_start->format('d M Y') }}
                    </td>
                    <td class="px-4 py-4">
                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'approved' => 'bg-green-100 text-green-800',
                                'rejected' => 'bg-red-100 text-red-800',
                            ];
                        @endphp
                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $statusColors[$registration->status] ?? 'bg-gray-100 text-gray-800' }}">
                            {{ ucfirst($registration->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-4">
                        <a href="{{ route('user.competitions.show', $registration->competition->id) }}" 
                           class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            Detail
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif
@endsection