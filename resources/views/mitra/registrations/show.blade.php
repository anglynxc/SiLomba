<!-- resources/views/mitra/registrations/show.blade.php -->
@extends('mitra.layouts.app')

@section('title', 'Detail Pendaftaran - ' . $registration->user->name)

@section('content')
<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold">Detail Pendaftaran</h1>
            <p class="text-gray-600">Lomba: {{ $registration->competition->title }}</p>
        </div>
        <a href="{{ route('mitra.registrations.index') }}" 
           class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>

    @include('components.alert')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Participant Information -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold mb-4">Informasi Peserta</h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex items-center space-x-4">
                        <img src="{{ $registration->user->avatar ?: 'https://via.placeholder.com/60' }}" 
                             alt="{{ $registration->user->name }}" class="w-16 h-16 rounded-full">
                        <div>
                            <h3 class="font-semibold text-lg">{{ $registration->user->name }}</h3>
                            <p class="text-gray-600">{{ $registration->user->email }}</p>
                            <p class="text-gray-600">{{ $registration->user->phone }}</p>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status Pendaftaran</label>
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'approved' => 'bg-green-100 text-green-800',
                                    'rejected' => 'bg-red-100 text-red-800',
                                    'waiting_payment' => 'bg-blue-100 text-blue-800'
                                ];
                            @endphp
                            <span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full {{ $statusColors[$registration->status] }}">
                                @if($registration->status == 'waiting_payment')
                                    Menunggu Pembayaran
                                @else
                                    {{ ucfirst($registration->status) }}
                                @endif
                            </span>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Mendaftar</label>
                            <p class="text-gray-900">{{ $registration->created_at->format('d F Y H:i') }}</p>
                        </div>
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Tim</label>
                        <p class="text-gray-900">{{ $registration->team_name ?: 'Individu' }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Institusi</label>
                        <p class="text-gray-900">{{ $registration->institution }}</p>
                    </div>
                    
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                        <p class="text-gray-900">{{ $registration->address }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <p class="text-gray-900">{{ $registration->email }}</p>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Telepon</label>
                        <p class="text-gray-900">{{ $registration->phone }}</p>
                    </div>
                </div>
            </div>

            <!-- Additional Information -->
            @if($registration->additional_info)
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold mb-4">Informasi Tambahan</h2>
                <div class="prose max-w-none">
                    {!! nl2br(e($registration->additional_info)) !!}
                </div>
            </div>
            @endif

            <!-- Rejection Reason -->
            @if($registration->status == 'rejected' && $registration->rejection_reason)
            <div class="bg-red-50 border border-red-200 rounded-lg p-6">
                <h2 class="text-xl font-semibold mb-4 text-red-800">Alasan Penolakan</h2>
                <p class="text-red-700">{{ $registration->rejection_reason }}</p>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Competition Info -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4">Informasi Lomba</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Judul Lomba</p>
                        <p class="font-semibold">{{ $registration->competition->title }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Kategori</p>
                        <p class="font-semibold">{{ $registration->competition->category->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Jenis</p>
                        <p class="font-semibold">{{ ucfirst($registration->competition->type) }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Biaya</p>
                        <p class="font-semibold {{ $registration->competition->fee > 0 ? 'text-red-600' : 'text-green-600' }}">
                            {{ $registration->competition->fee > 0 ? 'Rp ' . number_format($registration->competition->fee, 0, ',', '.') : 'Gratis' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Proof of Payment -->
            @if($registration->proof_payment)
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4">Bukti Pembayaran</h3>
                <div class="text-center">
                    <img src="{{ $registration->proof_payment }}" 
                         alt="Bukti Pembayaran" 
                         class="w-full h-48 object-cover rounded-lg mb-3 cursor-pointer"
                         onclick="openImageModal('{{ $registration->proof_payment }}')">
                    <p class="text-sm text-gray-600">Klik gambar untuk memperbesar</p>
                </div>
            </div>
            @endif

            <!-- Actions -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-semibold mb-4">Actions</h3>
                
                @if($registration->status == 'pending' || $registration->status == 'waiting_payment')
                <div class="space-y-3">
                    <form action="{{ route('mitra.registrations.approve', $registration->id) }}" method="POST">
                        @csrf
                        <button type="submit" 
                                class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700 transition duration-300">
                            <i class="fas fa-check mr-2"></i>Approve Pendaftaran
                        </button>
                    </form>
                    
                    <button onclick="showRejectModal()" 
                            class="w-full bg-red-600 text-white py-2 rounded hover:bg-red-700 transition duration-300">
                        <i class="fas fa-times mr-2"></i>Tolak Pendaftaran
                    </button>
                </div>
                @elseif($registration->status == 'approved')
                <div class="bg-green-50 border border-green-200 rounded-lg p-4 text-center">
                    <i class="fas fa-check-circle text-green-600 text-2xl mb-2"></i>
                    <p class="text-green-700 font-semibold">Pendaftaran Disetujui</p>
                </div>
                @elseif($registration->status == 'rejected')
                <div class="bg-red-50 border border-red-200 rounded-lg p-4 text-center">
                    <i class="fas fa-times-circle text-red-600 text-2xl mb-2"></i>
                    <p class="text-red-700 font-semibold">Pendaftaran Ditolak</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Tolak Pendaftaran</h3>
            <form action="{{ route('mitra.registrations.reject', $registration->id) }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan</label>
                    <textarea name="rejection_reason" rows="4" 
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                              placeholder="Berikan alasan penolakan pendaftaran..."
                              required></textarea>
                </div>
                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeRejectModal()" 
                            class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                        Tolak Pendaftaran
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Image Modal -->
<div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 w-full max-w-2xl">
        <div class="bg-white rounded-lg p-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Bukti Pembayaran</h3>
                <button onclick="closeImageModal()" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>
            <img id="modalImage" src="" alt="Bukti Pembayaran" class="w-full h-auto rounded">
        </div>
    </div>
</div>

<script>
    function showRejectModal() {
        document.getElementById('rejectModal').classList.remove('hidden');
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
    }

    function openImageModal(imageSrc) {
        document.getElementById('modalImage').src = imageSrc;
        document.getElementById('imageModal').classList.remove('hidden');
    }

    function closeImageModal() {
        document.getElementById('imageModal').classList.add('hidden');
    }

    // Close modals when clicking outside
    window.onclick = function(event) {
        const rejectModal = document.getElementById('rejectModal');
        const imageModal = document.getElementById('imageModal');
        
        if (event.target === rejectModal) {
            closeRejectModal();
        }
        if (event.target === imageModal) {
            closeImageModal();
        }
    }
</script>
@endsection