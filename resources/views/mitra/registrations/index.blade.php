<!-- resources/views/mitra/registrations/index.blade.php -->
@extends('mitra.layouts.app')

@section('title', 'Kelola Pendaftaran')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Kelola Pendaftaran</h1>
    <div class="flex space-x-2">
        <select id="status-filter" onchange="filterByStatus()" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Semua Status</option>
            <option value="pending">Pending</option>
            <option value="approved">Approved</option>
            <option value="rejected">Rejected</option>
            <option value="waiting_payment">Waiting Payment</option>
        </select>
        
        <select id="competition-filter" onchange="filterByCompetition()" class="px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
            <option value="">Semua Lomba</option>
            @foreach(auth()->user()->competitions as $competition)
                <option value="{{ $competition->id }}">{{ $competition->title }}</option>
            @endforeach
        </select>
    </div>
</div>

@include('components.alert')

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peserta</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lomba</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tim/Institusi</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($registrations as $registration)
            <tr class="registration-row" 
                data-status="{{ $registration->status }}"
                data-competition="{{ $registration->competition_id }}">
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                        <!-- PERBAIKAN: gunakan avatar_url -->
                        <img class="h-10 w-10 rounded-full" 
                             src="{{ $registration->user->avatar_url ?? 'https://via.placeholder.com/40' }}" 
                             alt="{{ $registration->user->name }}"
                             onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($registration->user->name) }}&background=10b981&color=fff&size=100'">
                        <div class="ml-4">
                            <div class="text-sm font-medium text-gray-900">{{ $registration->user->name }}</div>
                            <!-- PERBAIKAN: gunakan email dan phone dari registration, bukan user -->
                            <div class="text-sm text-gray-500">{{ $registration->email ?? $registration->user->email }}</div>
                            <div class="text-sm text-gray-500">{{ $registration->phone ?? $registration->user->phone ?? '-' }}</div>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">{{ Str::limit($registration->competition->title, 30) }}</div>
                    <!-- PERBAIKAN: cek apakah category ada -->
                    <div class="text-sm text-gray-500">
                        {{ $registration->competition->category->name ?? 'Tanpa Kategori' }}
                    </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm text-gray-900">
                        @if($registration->team_name)
                            {{ $registration->team_name }}
                        @else
                            Individu
                        @endif
                    </div>
                    <div class="text-sm text-gray-500">{{ $registration->institution ?? '-' }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                    @php
                        $statusColors = [
                            'pending' => 'bg-yellow-100 text-yellow-800',
                            'approved' => 'bg-green-100 text-green-800',
                            'rejected' => 'bg-red-100 text-red-800',
                            'waiting_payment' => 'bg-blue-100 text-blue-800'
                        ];
                        $statusText = [
                            'pending' => 'Pending',
                            'approved' => 'Disetujui',
                            'rejected' => 'Ditolak',
                            'waiting_payment' => 'Menunggu Pembayaran'
                        ];
                    @endphp
                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $statusColors[$registration->status] ?? 'bg-gray-100 text-gray-800' }}">
                        {{ $statusText[$registration->status] ?? ucfirst($registration->status) }}
                    </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                    {{ $registration->created_at->format('d M Y') }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                    <a href="{{ route('mitra.registrations.show', $registration->id) }}" 
                       class="text-blue-600 hover:text-blue-900 mr-3">
                        <i class="fas fa-eye"></i> Detail
                    </a>
                    
                    @if($registration->status == 'pending' || $registration->status == 'waiting_payment')
                    <form action="{{ route('mitra.registrations.approve', $registration->id) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-green-600 hover:text-green-900 mr-3">
                            <i class="fas fa-check"></i> Approve
                        </button>
                    </form>
                    
                    <button onclick="showRejectModal({{ $registration->id }})" 
                            class="text-red-600 hover:text-red-900">
                        <i class="fas fa-times"></i> Tolak
                    </button>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@if($registrations->isEmpty())
<div class="text-center py-12 bg-white rounded-lg shadow mt-4">
    <i class="fas fa-clipboard-list text-gray-400 text-6xl mb-4"></i>
    <h3 class="text-xl font-semibold text-gray-600 mb-2">Belum ada pendaftaran</h3>
    <p class="text-gray-500">Peserta akan muncul di sini setelah mendaftar lomba Anda</p>
</div>
@endif

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Tolak Pendaftaran</h3>
            <form id="rejectForm" method="POST">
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

<script>
    function filterByStatus() {
        const status = document.getElementById('status-filter').value;
        const rows = document.querySelectorAll('.registration-row');
        
        rows.forEach(row => {
            if (!status || row.getAttribute('data-status') === status) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function filterByCompetition() {
        const competition = document.getElementById('competition-filter').value;
        const rows = document.querySelectorAll('.registration-row');
        
        rows.forEach(row => {
            if (!competition || row.getAttribute('data-competition') === competition) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    function showRejectModal(registrationId) {
        const form = document.getElementById('rejectForm');
        form.action = `/mitra/registrations/${registrationId}/reject`;
        document.getElementById('rejectModal').classList.remove('hidden');
    }

    function closeRejectModal() {
        document.getElementById('rejectModal').classList.add('hidden');
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('rejectModal');
        if (event.target === modal) {
            closeRejectModal();
        }
    }
</script>
@endsection