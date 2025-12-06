@extends('admin.layouts.app')

@section('title', 'Detail Lomba: ' . $competition->title)

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">{{ $competition->title }}</h1>
            <p class="text-gray-600">Dibuat oleh: {{ $competition->mitra->name ?? 'Unknown' }}</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('admin.competitions.index') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition duration-200">
                <i class="fas fa-arrow-left mr-2"></i>Kembali
            </a>
            
            @if($competition->status == 'pending')
            <form method="POST" action="{{ route('admin.competitions.approve', $competition->id) }}">
                @csrf
                <button type="submit" 
                        class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition duration-200"
                        onclick="return confirm('Setujui lomba ini?')">
                    <i class="fas fa-check mr-2"></i>Approve
                </button>
            </form>
            <button onclick="showRejectForm()" 
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition duration-200">
                <i class="fas fa-times mr-2"></i>Reject
            </button>
            @endif
        </div>
    </div>

    <!-- Main Info -->
    <div class="grid md:grid-cols-3 gap-6">
        <!-- Left Column -->
        <div class="md:col-span-2 space-y-4">
            <!-- Poster -->
            <div class="bg-white p-4 rounded-lg shadow">
                <div class="w-full h-64 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center">
                    @if($competition->poster)
                        <img src="{{ $competition->poster }}" 
                             alt="{{ $competition->title }}" 
                             class="w-full h-full object-cover"
                             onerror="this.onerror=null; this.src='https://via.placeholder.com/400x200?text=Poster+Tidak+Tersedia'">
                    @else
                        <div class="text-center">
                            <i class="fas fa-trophy text-4xl text-gray-400 mb-2"></i>
                            <p class="text-gray-500">Tidak ada poster</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Details -->
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-3 text-gray-800">Detail Lomba</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div class="space-y-2">
                        <div>
                            <span class="font-medium text-gray-700">Kategori:</span>
                            <span class="ml-2 text-gray-900">{{ $competition->category->name ?? 'Umum' }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Tipe:</span>
                            <span class="ml-2 text-gray-900 capitalize">{{ $competition->type }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Biaya Pendaftaran:</span>
                            <span class="ml-2 text-gray-900">Rp {{ number_format($competition->fee, 0, ',', '.') }}</span>
                        </div>
                    </div>
                    <div class="space-y-2">
                        <div>
                            <span class="font-medium text-gray-700">Maksimal Peserta:</span>
                            <span class="ml-2 text-gray-900">{{ $competition->max_participants ?: 'Tidak Terbatas' }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Pendaftaran:</span>
                            <span class="ml-2 text-gray-900">
                                {{ $competition->registration_start->format('d M Y') }} - 
                                {{ $competition->registration_end->format('d M Y') }}
                            </span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-700">Lomba:</span>
                            <span class="ml-2 text-gray-900">
                                @if($competition->competition_start)
                                    {{ $competition->competition_start->format('d M Y') }} - 
                                    {{ $competition->competition_end->format('d M Y') }}
                                @else
                                    Belum Ditentukan
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Description -->
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-3 text-gray-800">Deskripsi</h3>
              <div class="whitespace-pre-line break-words text-gray-700 bg-gray-50 p-4 rounded-lg max-h-96 overflow-y-auto">
    {{ $competition->description }}
</div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="space-y-4">
            <!-- Status Card -->
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-3 text-gray-800">Status</h3>
                <div class="space-y-3">
                    <div>
                        <span class="font-medium text-gray-700">Status Saat Ini:</span>
                        <span class="ml-2 inline-flex px-3 py-1 text-sm font-medium rounded-full 
                            @if($competition->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($competition->status == 'approved') bg-green-100 text-green-800
                            @elseif($competition->status == 'rejected') bg-red-100 text-red-800
                            @elseif($competition->status == 'active') bg-blue-100 text-blue-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            <i class="fas 
                                @if($competition->status == 'pending') fa-clock
                                @elseif($competition->status == 'approved') fa-check
                                @elseif($competition->status == 'rejected') fa-times
                                @elseif($competition->status == 'active') fa-play
                                @else fa-archive
                                @endif mr-1"></i>
                            {{ ucfirst($competition->status) }}
                        </span>
                    </div>
                    
                    @if($competition->approved_at)
                    <div>
                        <span class="font-medium text-gray-700">Disetujui:</span>
                        <span class="ml-2 text-gray-900">{{ $competition->approved_at->format('d M Y H:i') }}</span>
                    </div>
                    @endif
                    
                    @if($competition->rejected_at)
                    <div>
                        <span class="font-medium text-gray-700">Ditolak:</span>
                        <span class="ml-2 text-gray-900">{{ $competition->rejected_at->format('d M Y H:i') }}</span>
                    </div>
                    @if($competition->rejection_reason)
                    <div>
                        <span class="font-medium text-gray-700">Alasan Penolakan:</span>
                        <div class="mt-1 p-3 bg-red-50 border border-red-200 rounded text-sm text-red-800">
                            {{ $competition->rejection_reason }}
                        </div>
                    </div>
                    @endif
                    @endif
                </div>
            </div>

            <!-- Participants Card -->
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-3 text-gray-800">Peserta</h3>
                <div class="space-y-3">
                    <div>
                        <span class="font-medium text-gray-700">Total Pendaftar:</span>
                        <span class="ml-2 text-gray-900">{{ $participantStats['total'] ?? 0 }}</span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Disetujui:</span>
                        <span class="ml-2 text-green-600 font-medium">{{ $participantStats['approved'] ?? 0 }}</span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Pending:</span>
                        <span class="ml-2 text-yellow-600 font-medium">{{ $participantStats['pending'] ?? 0 }}</span>
                    </div>
                    <div>
                        <span class="font-medium text-gray-700">Ditolak:</span>
                        <span class="ml-2 text-red-600 font-medium">{{ $participantStats['rejected'] ?? 0 }}</span>
                    </div>
                    
                    @if(isset($participantStats['available_slots']) && $participantStats['available_slots'] !== null)
                    <div>
                        <span class="font-medium text-gray-700">Slot Tersedia:</span>
                        <span class="ml-2 text-gray-900">{{ $participantStats['available_slots'] }}</span>
                    </div>
                    @endif
                    
                    @if(isset($participantStats['is_full']) && $participantStats['is_full'])
                    <div class="p-3 bg-red-50 border border-red-200 rounded text-sm text-red-800 font-medium">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Lomba sudah penuh!
                    </div>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-3 text-gray-800">Aksi Cepat</h3>
                <div class="space-y-2">
                    @if($competition->status == 'approved' && $competition->registration_end >= now())
                    <form method="POST" action="{{ route('admin.competitions.update-status', $competition->id) }}">
                        @csrf
                        <input type="hidden" name="status" value="active">
                        <button type="submit" 
                                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg text-sm transition duration-200"
                                onclick="return confirm('Tandai lomba sebagai aktif?')">
                            <i class="fas fa-play mr-2"></i>Tandai sebagai Aktif
                        </button>
                    </form>
                    @endif

                    @if($competition->status == 'active' && $competition->competition_end <= now())
                    <form method="POST" action="{{ route('admin.competitions.update-status', $competition->id) }}">
                        @csrf
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" 
                                class="w-full bg-purple-600 hover:bg-purple-700 text-white py-2 rounded-lg text-sm transition duration-200"
                                onclick="return confirm('Tandai lomba sebagai selesai?')">
                            <i class="fas fa-flag-checkered mr-2"></i>Tandai sebagai Selesai
                        </button>
                    </form>
                    @endif

                    @if(($competition->status == 'pending' || $competition->status == 'rejected') && $competition->registrations_count == 0)
                    <form method="POST" action="{{ route('admin.competitions.destroy', $competition->id) }}">
                        @csrf 
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg text-sm transition duration-200"
                                onclick="return confirm('Hapus lomba ini?')">
                            <i class="fas fa-trash mr-2"></i>Hapus Lomba
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="rejectModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4">
    <div class="bg-white p-6 rounded-lg w-full max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-800">Tolak Lomba</h3>
            <button onclick="hideRejectForm()" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <form method="POST" action="{{ route('admin.competitions.reject', $competition->id) }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Alasan Penolakan (Opsional)</label>
                <textarea name="rejection_reason" 
                          placeholder="Berikan alasan mengapa lomba ini ditolak..."
                          class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                          rows="4"></textarea>
            </div>
            <div class="flex gap-2 justify-end">
                <button type="button" 
                        onclick="hideRejectForm()"
                        class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition duration-200">
                    Batal
                </button>
                <button type="submit" 
                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition duration-200">
                    Tolak Lomba
                </button>
            </div>
        </form>
    </div>
</div>

<script>
function showRejectForm() {
    document.getElementById('rejectModal').classList.remove('hidden');
}

function hideRejectForm() {
    document.getElementById('rejectModal').classList.add('hidden');
    document.querySelector('textarea[name="rejection_reason"]').value = '';
}

// Close modal when clicking outside
document.getElementById('rejectModal').addEventListener('click', function(e) {
    if (e.target.id === 'rejectModal') {
        hideRejectForm();
    }
});
</script>
@endsection