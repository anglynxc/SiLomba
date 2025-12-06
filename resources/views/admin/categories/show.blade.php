@extends('admin.layouts.app')

@section('title', 'Detail Kategori - ' . $category->name)

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.categories.index') }}" 
                   class="text-blue-600 hover:text-blue-800">
                    <i class="fas fa-arrow-left"></i>
                </a>
                <h1 class="text-2xl font-bold text-gray-900">Detail Kategori</h1>
            </div>
            <p class="text-gray-600 mt-1">Informasi lengkap tentang kategori {{ $category->name }}</p>
        </div>
        
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.categories.edit', $category->id) }}" 
               class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors flex items-center">
                <i class="fas fa-edit mr-2"></i>
                Edit
            </a>
            <a href="{{ route('admin.categories.index') }}" 
               class="border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 transition-colors">
                Kembali
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left Column - Category Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Category Card -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <div class="flex items-center space-x-4 mb-6">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-100 to-purple-100 rounded-xl flex items-center justify-center shadow-sm">
                        @if($category->icon)
                            <img src="{{ $category->icon }}" alt="{{ $category->name }}" 
                                 class="w-12 h-12 object-cover rounded-lg">
                        @else
                            <i class="fas fa-tag text-blue-600 text-2xl"></i>
                        @endif
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">{{ $category->name }}</h2>
                        <p class="text-gray-500">{{ $category->slug }}</p>
                    </div>
                </div>

                <div class="space-y-4">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Deskripsi</h3>
                        <p class="text-gray-700 bg-gray-50 p-4 rounded-lg">
                            {{ $category->description ?: 'Tidak ada deskripsi' }}
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Status</h3>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                <i class="fas fa-circle mr-1 text-xs"></i>
                                {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>

                        <div>
                            <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Total Lomba</h3>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                <i class="fas fa-trophy mr-1 text-xs"></i>
                                {{ $category->competitions_count }} lomba
                            </span>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Tanggal Dibuat</h3>
                        <p class="text-gray-700">{{ $category->created_at->format('d F Y, H:i') }}</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-semibold text-gray-500 uppercase mb-2">Terakhir Diupdate</h3>
                        <p class="text-gray-700">{{ $category->updated_at->format('d F Y, H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Recent Competitions -->
            @if($category->competitions_count > 0)
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-trophy mr-2 text-orange-600"></i>
                    Lomba dalam Kategori Ini
                </h3>
                
                <div class="space-y-3">
                    @foreach($category->competitions as $competition)
                    <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-medium text-gray-900">{{ $competition->title }}</h4>
                                <p class="text-sm text-gray-500 mt-1">{{ Str::limit($competition->description, 100) }}</p>
                                <div class="flex items-center space-x-2 mt-2">
                                    <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium
                                        {{ $competition->status === 'approved' ? 'bg-green-100 text-green-800' : 
                                           ($competition->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 
                                           'bg-red-100 text-red-800') }}">
                                        {{ ucfirst($competition->status ?? 'draft') }}
                                    </span>
                                    <span class="text-xs text-gray-500">
                                        {{ $competition->created_at->format('d M Y') }}
                                    </span>
                                </div>
                            </div>
                            <a href="{{ route('admin.competitions.show', $competition->id) }}" 
                               class="text-blue-600 hover:text-blue-800 text-sm">
                                Lihat
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <!-- Right Column - Stats -->
        <div class="space-y-6">
            <!-- Quick Stats -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Statistik</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Total Lomba</span>
                        <span class="font-semibold">{{ $category->competitions_count }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Lomba Aktif</span>
                        <span class="font-semibold text-green-600">
                            {{-- PERBAIKAN DISINI: Ganti 'is_active' dengan kolom yang benar --}}
                            @php
                                // Cek kolom yang ada di model Competition
                                $activeCompetitions = $category->competitions()
                                    ->where(function($query) {
                                        // Coba beberapa kemungkinan kolom status
                                        if (Schema::hasColumn('competitions', 'status')) {
                                            $query->where('status', 'active')
                                                  ->orWhere('status', 'approved')
                                                  ->orWhere('status', 'published');
                                        } elseif (Schema::hasColumn('competitions', 'is_active')) {
                                            $query->where('is_active', true);
                                        } else {
                                            // Jika tidak ada kolom status, tampilkan semua
                                            $query->where('id', '>', 0);
                                        }
                                    })
                                    ->count();
                            @endphp
                            {{ $activeCompetitions }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Status Kategori</span>
                        <span class="font-semibold {{ $category->is_active ? 'text-green-600' : 'text-red-600' }}">
                            {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Aksi Cepat</h3>
                <div class="space-y-3">
                    <a href="{{ route('admin.categories.edit', $category->id) }}" 
                       class="flex items-center justify-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                        <i class="fas fa-edit mr-2"></i>
                        Edit Kategori
                    </a>
                    
                    @if($category->competitions_count == 0)
                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" 
                          onsubmit="return confirm('Yakin hapus kategori {{ $category->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full flex items-center justify-center bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition-colors">
                            <i class="fas fa-trash mr-2"></i>
                            Hapus Kategori
                        </button>
                    </form>
                    @else
                    <button class="w-full flex items-center justify-center bg-gray-200 text-gray-600 px-4 py-2 rounded-lg cursor-not-allowed"
                            disabled
                            title="Tidak dapat dihapus karena memiliki {{ $category->competitions_count }} lomba">
                        <i class="fas fa-trash mr-2"></i>
                        Hapus Kategori
                    </button>
                    @endif
                    
                    <a href="{{ route('admin.categories.index') }}" 
                       class="flex items-center justify-center border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fas fa-list mr-2"></i>
                        Lihat Semua Kategori
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Tambahkan script untuk menampilkan modal atau fitur tambahan jika diperlukan
document.addEventListener('DOMContentLoaded', function() {
    // Tambahkan event listeners di sini jika diperlukan
});
</script>
@endpush