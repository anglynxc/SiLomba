@extends('mitra.layouts.app')

@section('title', 'Daftar Lomba Saya')

@section('content')
<div class="max-w-7xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Daftar Lomba Saya</h1>
        <a href="{{ route('mitra.competitions.create') }}" 
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Buat Lomba Baru
        </a>
    </div>

    <!-- HANYA SATU ALERT SECTION -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-hidden">
        @if($competitions->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Lomba
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Kategori
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Pendaftar
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($competitions as $competition)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="flex-shrink-0 h-10 w-10">
                                            <!-- GUNAKAN getImageUrl() -->
                                            <img class="h-10 w-10 rounded-lg object-cover" 
                                                 src="{{ $competition->getImageUrl() }}" 
                                                 alt="{{ $competition->title }}"
                                                 onerror="this.src='{{ asset('images/default-competition.jpg') }}'">
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                {{ $competition->title }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ $competition->type }} • 
                                                {{ $competition->fee == 0 ? 'Gratis' : 'Rp ' . number_format($competition->fee, 0, ',', '.') }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                        {{ $competition->category->name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusColors = [
                                            'draft' => 'bg-gray-100 text-gray-800',
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            'approved' => 'bg-green-100 text-green-800',
                                            'rejected' => 'bg-red-100 text-red-800',
                                            'active' => 'bg-blue-100 text-blue-800',
                                            'completed' => 'bg-purple-100 text-purple-800'
                                        ];
                                        
                                        // TAMPILKAN STATUS PENDAFTARAN JIKA SUDAH APPROVED
                                        if($competition->status === 'approved') {
                                            $registrationStatus = $competition->registration_status;
                                            if($registrationStatus === 'open') {
                                                $displayStatus = 'Pendaftaran Dibuka';
                                                $statusColor = 'bg-green-100 text-green-800';
                                            } elseif($registrationStatus === 'closed') {
                                                $displayStatus = 'Pendaftaran Ditutup'; 
                                                $statusColor = 'bg-red-100 text-red-800';
                                            } else {
                                                $displayStatus = 'Belum Dibuka';
                                                $statusColor = 'bg-gray-100 text-gray-800';
                                            }
                                        } else {
                                            // TAMPILKAN STATUS NORMAL UNTUK STATUS LAIN
                                            $displayStatus = ucfirst($competition->status);
                                            $statusColor = $statusColors[$competition->status] ?? 'bg-gray-100 text-gray-800';
                                        }
                                    @endphp
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusColor }}">
                                        {{ $displayStatus }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $competition->participants_count }} / 
                                    {{ $competition->max_participants ?? '∞' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex space-x-2">
                                        <!-- EDIT BUTTON -->
                                        <a href="{{ route('mitra.competitions.edit', $competition->id) }}" 
                                           class="inline-flex items-center px-3 py-1.5 bg-blue-50 border border-blue-200 text-blue-700 rounded-md text-xs font-medium hover:bg-blue-100 hover:border-blue-300 transition duration-150 ease-in-out">
                                            <i class="fas fa-edit mr-1"></i>
                                            Edit
                                        </a>
                                      
                                        
                                        @if($competition->canBeDeleted())
                                            <!-- DELETE BUTTON -->
                                            <form action="{{ route('mitra.competitions.destroy', $competition->id) }}" 
                                                  method="POST" 
                                                  onsubmit="return confirm('Yakin ingin menghapus lomba ini?')"
                                                  class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="inline-flex items-center px-3 py-1.5 bg-red-50 border border-red-200 text-red-700 rounded-md text-xs font-medium hover:bg-red-100 hover:border-red-300 transition duration-150 ease-in-out">
                                                    <i class="fas fa-trash mr-1"></i>
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($competitions->hasPages())
            <div class="px-6 py-4 border-t border-gray-200">
                {{ $competitions->links() }}
            </div>
            @endif
        @else
            <div class="text-center py-12">
                <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada lomba</h3>
                <p class="text-gray-500 mb-4">Mulai buat lomba pertama Anda</p>
                <a href="{{ route('mitra.competitions.create') }}" 
                   class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Buat Lomba Pertama
                </a>
            </div>
        @endif
    </div>
</div>
@endsection