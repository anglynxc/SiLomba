@extends('layouts.user')
@section('title', 'Pendaftaran Saya')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900">Pendaftaran Saya</h1>
        <p class="text-gray-600 mt-1">Lihat dan kelola pendaftaran lomba Anda</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-2xl p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm">Total Pendaftaran</p>
                    <p class="text-2xl font-bold mt-1">{{ $registrations->total() ?? 0 }}</p>
                </div>
                <div class="bg-blue-400 bg-opacity-30 p-3 rounded-xl">
                    <i class="fas fa-clipboard-list text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-2xl p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm">Disetujui</p>
                    <p class="text-2xl font-bold mt-1">{{ $approvedCount ?? 0 }}</p>
                </div>
                <div class="bg-green-400 bg-opacity-30 p-3 rounded-xl">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 text-white rounded-2xl p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm">Menunggu</p>
                    <p class="text-2xl font-bold mt-1">{{ $pendingCount ?? 0 }}</p>
                </div>
                <div class="bg-yellow-400 bg-opacity-30 p-3 rounded-xl">
                    <i class="fas fa-clock text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-red-500 to-red-600 text-white rounded-2xl p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-sm">Ditolak</p>
                    <p class="text-2xl font-bold mt-1">{{ $rejectedCount ?? 0 }}</p>
                </div>
                <div class="bg-red-400 bg-opacity-30 p-3 rounded-xl">
                    <i class="fas fa-times-circle text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Registrations Table -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100">
            <div class="flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-list-alt mr-2 text-blue-600"></i>
                    Daftar Pendaftaran
                </h3>
            </div>
        </div>

        <div class="overflow-x-auto">
            @if($registrations && $registrations->count() > 0)
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Lomba
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Tanggal Daftar
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($registrations as $registration)
                        <tr class="hover:bg-gray-50 transition-colors duration-200">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-4">
                                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-trophy text-blue-600 text-lg"></i>
                                    </div>
                                    <div>
                                        <div class="font-semibold text-gray-900">{{ $registration->competition->title ?? 'Lomba tidak ditemukan' }}</div>
                                        <div class="text-sm text-gray-500">Kategori: {{ $registration->competition->category->name ?? 'Umum' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-600">
                                    {{ $registration->created_at->format('d M Y H:i') }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                    {{ $registration->status == 'approved' ? 'bg-green-100 text-green-800' : 
                                       ($registration->status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    <i class="fas fa-circle mr-1 text-xs"></i>
                                    {{ ucfirst($registration->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                   <a href="{{ route('public.competitions.show', $registration->competition->slug ?? '#') }}" 
   class="text-blue-600 hover:text-blue-800 transition-colors duration-200 group"
   title="Lihat Lomba">
    <i class="fas fa-eye group-hover:scale-110 transition-transform"></i>
</a>
                                    
                                    @if($registration->status == 'pending')
<form action="{{ route('registrations.destroy', $registration->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="text-red-600 hover:text-red-800 transition-colors duration-200 group"
                                                    onclick="return confirm('Yakin batalkan pendaftaran?')"
                                                    title="Batalkan">
                                                <i class="fas fa-times group-hover:scale-110 transition-transform"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                
                <!-- Pagination -->
                @if($registrations->hasPages())
                <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
                    {{ $registrations->links() }}
                </div>
                @endif
            @else
                <div class="px-6 py-12 text-center">
                    <div class="flex flex-col items-center justify-center text-gray-400">
                        <i class="fas fa-clipboard-list text-4xl mb-4"></i>
                        <p class="text-lg font-medium text-gray-500">Belum ada pendaftaran</p>
                        <p class="text-gray-400 mt-1">Mulai dengan mendaftar lomba pertama Anda</p>
                        <a href="{{ route('user.competitions.index') }}" 
                           class="mt-4 bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                            Cari Lomba
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection