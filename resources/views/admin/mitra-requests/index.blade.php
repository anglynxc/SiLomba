@extends('admin.layouts.app')

@section('title', 'Review Permintaan Mitra')
@section('subtitle', 'Tinjau dan approve/reject permintaan menjadi mitra')

@section('content')
<div class="space-y-6">
    <!-- Stats Card -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-gray-800">Permintaan Mitra Pending</h3>
                <p class="text-gray-600 mt-1">Total ada <span class="font-bold text-orange-600">{{ $pendingCount }}</span> permintaan yang menunggu review</p>
            </div>
            <div class="px-4 py-2 bg-orange-100 text-orange-800 rounded-full font-semibold">
                <i class="fas fa-clock mr-2"></i>
                Menunggu Review
            </div>
        </div>
    </div>

    <!-- Search Form -->
    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.mitra-requests.pending') }}" method="GET" class="flex gap-4">
            <div class="flex-1">
                <div class="relative">
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}"
                           placeholder="Cari nama user, email, atau nama organisasi..."
                           class="w-full px-4 py-2 pl-10 border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
            </div>
            <button type="submit" 
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-200">
                <i class="fas fa-filter mr-2"></i>Filter
            </button>
            @if(request('search'))
            <a href="{{ route('admin.mitra-requests.pending') }}" 
               class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 transition duration-200">
                <i class="fas fa-times mr-2"></i>Reset
            </a>
            @endif
        </form>
    </div>

    <!-- Table -->
    @if($users->count() > 0)
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b">
            <h3 class="text-lg font-semibold">Daftar Permintaan</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Organisasi</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Alasan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Request</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($users as $user)
                    @php
                        $mitraRequest = $user->mitraRequest;
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <div class="flex-shrink-0 h-10 w-10">
                                    <img class="h-10 w-10 rounded-full object-cover" 
                                         src="{{ $user->avatar_url }}" 
                                         alt="{{ $user->name }}"
                                         onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=6b7280&color=fff&size=100'">
                                </div>
                                <div class="ml-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $user->email }}</div>
                                    <div class="text-xs text-gray-400">
                                        Bergabung: {{ $user->created_at->format('d M Y') }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900">{{ $mitraRequest->organization_name ?? '-' }}</div>
                            <div class="text-sm text-gray-500">{{ $mitraRequest->organization_type ?? '-' }}</div>
                            @if($mitraRequest->phone)
                            <div class="text-sm text-gray-500">
                                <i class="fas fa-phone mr-1"></i>{{ $mitraRequest->phone }}
                            </div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-700 max-w-xs">{{ $mitraRequest->reason ?? '-' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $mitraRequest->created_at->format('d M Y') }}
                            <div class="text-xs text-gray-400">
                                {{ $mitraRequest->created_at->diffForHumans() }}
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex space-x-2">
                                <!-- Approve Button -->
                                <form action="{{ route('admin.mitra-requests.approve', $user->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="inline-flex items-center px-3 py-1.5 bg-green-100 text-green-800 rounded-md hover:bg-green-200 transition duration-200"
                                            onclick="return confirm('Approve {{ $user->name }} sebagai mitra?')">
                                        <i class="fas fa-check mr-1"></i> Approve
                                    </button>
                                </form>
                                
                                <!-- Reject Button -->
                                <form action="{{ route('admin.mitra-requests.reject', $user->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="inline-flex items-center px-3 py-1.5 bg-red-100 text-red-800 rounded-md hover:bg-red-200 transition duration-200"
                                            onclick="return confirm('Tolak permintaan mitra dari {{ $user->name }}?')">
                                        <i class="fas fa-times mr-1"></i> Reject
                                    </button>
                                </form>
                                
                                <!-- View User Detail -->
                                <a href="{{ route('admin.users.edit', $user->id) }}" 
                                   class="inline-flex items-center px-3 py-1.5 bg-blue-100 text-blue-800 rounded-md hover:bg-blue-200 transition duration-200">
                                    <i class="fas fa-eye mr-1"></i> Detail
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($users->hasPages())
        <div class="px-6 py-4 border-t">
            {{ $users->withQueryString()->links() }}
        </div>
        @endif
    </div>
    @else
    <!-- Empty State -->
    <div class="bg-white rounded-lg shadow p-12 text-center">
        <div class="mx-auto w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mb-6">
            <i class="fas fa-check text-green-600 text-3xl"></i>
        </div>
        <h3 class="text-xl font-semibold text-gray-800 mb-2">Tidak ada permintaan pending</h3>
        <p class="text-gray-600 mb-6">Semua permintaan mitra telah diproses. Good job!</p>
        <div class="flex justify-center space-x-4">
            <a href="{{ route('admin.dashboard') }}" 
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-200">
                <i class="fas fa-arrow-left mr-2"></i> Kembali ke Dashboard
            </a>
            <a href="{{ route('admin.users.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 transition duration-200">
                <i class="fas fa-users mr-2"></i> Kelola Semua User
            </a>
        </div>
    </div>
    @endif
</div>
@endsection