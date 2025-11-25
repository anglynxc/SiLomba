@extends('admin.layouts.admin')

@section('title', 'Manage Competitions')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Manajemen Lomba</h1>
            <p class="text-gray-600">Kelola semua lomba yang terdaftar di sistem</p>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
        <div class="bg-white p-4 rounded-lg shadow border">
            <div class="text-2xl font-bold text-gray-800">{{ $stats['total'] ?? 0 }}</div>
            <div class="text-gray-600 text-sm">Total</div>
        </div>
        <div class="bg-yellow-50 p-4 rounded-lg shadow border border-yellow-200">
            <div class="text-2xl font-bold text-yellow-800">{{ $stats['pending'] ?? 0 }}</div>
            <div class="text-yellow-600 text-sm">Pending</div>
        </div>
        <div class="bg-green-50 p-4 rounded-lg shadow border border-green-200">
            <div class="text-2xl font-bold text-green-800">{{ $stats['approved'] ?? 0 }}</div>
            <div class="text-green-600 text-sm">Approved</div>
        </div>
        <div class="bg-red-50 p-4 rounded-lg shadow border border-red-200">
            <div class="text-2xl font-bold text-red-800">{{ $stats['rejected'] ?? 0 }}</div>
            <div class="text-red-600 text-sm">Rejected</div>
        </div>
        <div class="bg-blue-50 p-4 rounded-lg shadow border border-blue-200">
            <div class="text-2xl font-bold text-blue-800">{{ $stats['active'] ?? 0 }}</div>
            <div class="text-blue-600 text-sm">Active</div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-lg shadow border">
        <form method="GET" class="flex flex-col md:flex-row gap-4 items-end">
            <div class="flex-1 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                    <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" onchange="this.form.submit()">
                        <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>Semua Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Pencarian</label>
                    <input type="text" name="search" placeholder="Cari judul lomba, deskripsi, atau penyelenggara..." 
                           value="{{ request('search') }}" 
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                    <select name="category" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500" onchange="this.form.submit()">
                        <option value="all" {{ request('category') == 'all' ? 'selected' : '' }}>Semua Kategori</option>
                        @foreach($categories ?? [] as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            
            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition duration-200">
                    <i class="fas fa-search mr-2"></i>Filter
                </button>
                <a href="{{ route('admin.competitions.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition duration-200">
                    <i class="fas fa-refresh mr-2"></i>Reset
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden border">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lomba</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Penyelenggara</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peserta</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($competitions as $competition)
                    <tr class="hover:bg-gray-50 transition duration-150">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                @if($competition->poster)
                                <img src="{{ $competition->poster }}" 
                                     alt="{{ $competition->title }}" class="w-12 h-12 rounded-lg object-cover">
                                @else
                                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-trophy text-white text-sm"></i>
                                </div>
                                @endif
                                <div>
                                    <div class="font-medium text-gray-900">{{ Str::limit($competition->title, 35) }}</div>
                                    <div class="text-sm text-gray-500">
                                        {{ $competition->category->name ?? 'Umum' }}
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $competition->mitra->organization ?? 'Unknown' }}</div>
                            <div class="text-xs text-gray-500">{{ $competition->mitra->name ?? 'Unknown' }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800 border border-yellow-200',
                                    'approved' => 'bg-green-100 text-green-800 border border-green-200', 
                                    'rejected' => 'bg-red-100 text-red-800 border border-red-200',
                                    'active' => 'bg-blue-100 text-blue-800 border border-blue-200',
                                    'completed' => 'bg-gray-100 text-gray-800 border border-gray-200',
                                    'draft' => 'bg-gray-100 text-gray-800 border border-gray-200'
                                ];
                                $statusIcons = [
                                    'pending' => 'fa-clock',
                                    'approved' => 'fa-check',
                                    'rejected' => 'fa-times',
                                    'active' => 'fa-play',
                                    'completed' => 'fa-flag-checkered',
                                    'draft' => 'fa-edit'
                                ];
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$competition->status] ?? 'bg-gray-100 text-gray-800' }}">
                                <i class="fas {{ $statusIcons[$competition->status] ?? 'fa-question' }} mr-1"></i>
                                {{ ucfirst($competition->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <div class="flex items-center">
                                <i class="fas fa-users mr-2 text-gray-400"></i>
                                {{ $competition->current_participants ?? 0 }}
                                @if($competition->max_participants)
                                <span class="text-gray-500 mx-1">/</span>
                                {{ $competition->max_participants }}
                                @endif
                            </div>
                            @if($competition->max_participants && $competition->current_participants >= $competition->max_participants)
                            <span class="text-xs text-red-600 font-medium">Penuh</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <div>{{ $competition->registration_start->format('d M Y') }}</div>
                            <div class="text-xs">s/d {{ $competition->registration_end->format('d M Y') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('admin.competitions.show', $competition->id) }}" 
                                   class="text-blue-600 hover:text-blue-800 transition duration-200"
                                   title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>

                                @if($competition->status === 'pending')
                                <form action="{{ route('admin.competitions.approve', $competition->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" 
                                            class="text-green-600 hover:text-green-800 transition duration-200"
                                            onclick="return confirm('Setujui lomba ini?')"
                                            title="Setujui">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                @endif

                                @if($competition->status === 'pending')
                                <button type="button" 
                                        onclick="openRejectModal({{ $competition->id }})"
                                        class="text-red-600 hover:text-red-800 transition duration-200"
                                        title="Tolak">
                                    <i class="fas fa-times"></i>
                                </button>
                                @endif

                                @if($competition->registrations_count == 0)
                                <form action="{{ route('admin.competitions.destroy', $competition->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" 
                                            class="text-red-600 hover:text-red-800 transition duration-200"
                                            onclick="return confirm('Hapus lomba ini?')"
                                            title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center">
                            <i class="fas fa-trophy text-4xl text-gray-400 mb-4"></i>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada lomba ditemukan</h3>
                            <p class="text-gray-500">Coba ubah filter pencarian Anda</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($competitions->hasPages())
    <div class="bg-white px-6 py-4 border-t border-gray-200 rounded-lg shadow">
        {{ $competitions->links() }}
    </div>
    @endif
</div>

<div id="rejectModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Tolak Lomba</h3>
            <form id="rejectForm" method="POST">
                @csrf
                <textarea name="rejection_reason" 
                          rows="4" 
                          class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                          placeholder="Alasan penolakan (opsional)..."></textarea>
                <div class="flex justify-end space-x-3 mt-4">
                    <button type="button" 
                            onclick="closeRejectModal()"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition duration-200">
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
</div>

<script>
function openRejectModal(competitionId) {
    const form = document.getElementById('rejectForm');
    form.action = `/admin/competitions/${competitionId}/reject`;
    document.getElementById('rejectModal').classList.remove('hidden');
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
    document.getElementById('rejectForm').reset();
}

document.getElementById('rejectModal').addEventListener('click', function(e) {
    if (e.target.id === 'rejectModal') {
        closeRejectModal();
    }
});
</script>
@endsection