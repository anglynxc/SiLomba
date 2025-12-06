@extends('admin.layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola Kategori</h1>
            <p class="text-gray-600 mt-1">Kelola kategori lomba untuk organisasi yang lebih baik</p>
        </div>
        <a href="{{ route('admin.categories.create') }}" 
           class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-3 rounded-xl hover:from-blue-700 hover:to-purple-700 transition-all duration-300 shadow-lg hover:shadow-xl flex items-center group">
            <i class="fas fa-plus mr-2 group-hover:scale-110 transition-transform"></i>
            Tambah Kategori
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-2xl p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm">Total Kategori</p>
                    <p class="text-2xl font-bold mt-1">{{ $categories->total() }}</p>
                </div>
                <div class="bg-blue-400 bg-opacity-30 p-3 rounded-xl">
                    <i class="fas fa-tags text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-2xl p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm">Kategori Aktif</p>
                    <p class="text-2xl font-bold mt-1">{{ $categories->where('is_active', true)->count() }}</p>
                </div>
                <div class="bg-green-400 bg-opacity-30 p-3 rounded-xl">
                    <i class="fas fa-check-circle text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-2xl p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm">Total Lomba</p>
                    <p class="text-2xl font-bold mt-1">{{ $totalCompetitions }}</p>
                </div>
                <div class="bg-purple-400 bg-opacity-30 p-3 rounded-xl">
                    <i class="fas fa-trophy text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white rounded-2xl p-6 shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm">Kategori Populer</p>
                    <p class="text-2xl font-bold mt-1">{{ $mostPopularCategoryName ?? '-' }}</p>
                </div>
                <div class="bg-orange-400 bg-opacity-30 p-3 rounded-xl">
                    <i class="fas fa-fire text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <h3 class="text-lg font-semibold text-gray-900 flex items-center">
                    <i class="fas fa-list-alt mr-2 text-blue-600"></i>
                    Daftar Kategori
                </h3>
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <!-- PERBAIKAN FORM SEARCH -->
                        <form method="GET" action="{{ route('admin.categories.index') }}" class="flex items-center">
                            @if(request('search'))
                                <input type="hidden" name="page" value="1">
                            @endif
                            <input type="text" 
                                   name="search" 
                                   value="{{ request('search') }}"
                                   placeholder="Cari kategori..." 
                                   class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 w-64">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                            
                            @if(request('search'))
                                <a href="{{ route('admin.categories.index') }}" 
                                   class="ml-2 text-gray-500 hover:text-gray-700 p-2"
                                   title="Hapus pencarian">
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                            
                            <button type="submit" class="ml-2 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors hidden sm:block">
                                Cari
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Tampilkan info pencarian -->
            @if(request('search'))
                <div class="mt-2 text-sm text-gray-600">
                    Menampilkan hasil pencarian untuk: "<strong>{{ request('search') }}</strong>"
                    <a href="{{ route('admin.categories.index') }}" class="text-blue-600 hover:text-blue-800 ml-2">
                        <i class="fas fa-times mr-1"></i>Hapus filter
                    </a>
                </div>
            @endif
        </div>

        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <span>Kategori</span>
                                @if(request('search'))
                                    <span class="text-xs font-normal text-gray-500">
                                        ({{ $categories->total() }} hasil ditemukan)
                                    </span>
                                @endif
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Deskripsi
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            Jumlah Lomba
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
                    @forelse($categories as $category)
                    <tr class="hover:bg-gray-50 transition-colors duration-200">
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-4">
                                <div class="w-12 h-12 bg-gradient-to-br from-blue-100 to-purple-100 rounded-xl flex items-center justify-center shadow-sm">
                                    @if($category->icon)
                                        <img src="{{ $category->icon }}" alt="{{ $category->name }}" 
                                             class="w-8 h-8 object-cover rounded-lg">
                                    @else
                                        <i class="fas fa-tag text-blue-600 text-lg"></i>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-semibold text-gray-900">{{ $category->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $category->slug }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-600 max-w-xs">
                                {{ $category->description ? Str::limit($category->description, 80) : 'Tidak ada deskripsi' }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-2">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium 
                                    {{ $category->competitions_count > 0 ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    <i class="fas fa-trophy mr-1 text-xs"></i>
                                    {{ $category->competitions_count }} lomba
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                <i class="fas fa-circle mr-1 text-xs"></i>
                                {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center space-x-3">
                                <!-- Edit Button -->
                                <a href="{{ route('admin.categories.edit', $category->id) }}" 
                                   class="text-blue-600 hover:text-blue-800 transition-colors duration-200 group"
                                   title="Edit Kategori">
                                    <i class="fas fa-edit group-hover:scale-110 transition-transform"></i>
                                </a>
                                
                                <!-- PERBAIKAN: Tombol Lihat Detail -->
                                <a href="{{ route('admin.categories.show', $category->id) }}" 
                                   class="text-purple-600 hover:text-purple-800 transition-colors duration-200 group"
                                   title="Lihat Detail">
                                    <i class="fas fa-eye group-hover:scale-110 transition-transform"></i>
                                </a>
                                
                                <!-- Delete Button -->
                                @if($category->competitions_count == 0)
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="text-red-600 hover:text-red-800 transition-colors duration-200 group"
                                                onclick="return confirm('Yakin hapus kategori {{ $category->name }}?')"
                                                title="Hapus Kategori">
                                            <i class="fas fa-trash group-hover:scale-110 transition-transform"></i>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-gray-400 cursor-not-allowed group"
                                          title="Tidak bisa dihapus - {{ $category->competitions_count }} lomba menggunakan kategori ini">
                                        <i class="fas fa-trash"></i>
                                    </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center justify-center text-gray-400">
                                <i class="fas fa-tags text-4xl mb-4"></i>
                                @if(request('search'))
                                    <p class="text-lg font-medium text-gray-500">Tidak ditemukan kategori dengan kata kunci "{{ request('search') }}"</p>
                                    <a href="{{ route('admin.categories.index') }}" 
                                       class="mt-4 bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                        Tampilkan Semua Kategori
                                    </a>
                                @else
                                    <p class="text-lg font-medium text-gray-500">Belum ada kategori</p>
                                    <p class="text-gray-400 mt-1">Mulai dengan membuat kategori pertama Anda</p>
                                    <a href="{{ route('admin.categories.create') }}" 
                                       class="mt-4 bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                                        Buat Kategori Pertama
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($categories->hasPages())
        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
            {{ $categories->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</div>

<!-- Success/Error Messages -->
@if(session('success'))
<div id="success-message" class="fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg transform transition-transform duration-300 translate-x-0">
    <div class="flex items-center space-x-2">
        <i class="fas fa-check-circle"></i>
        <span>{{ session('success') }}</span>
    </div>
</div>
@endif

@if(session('error'))
<div id="error-message" class="fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg transform transition-transform duration-300 translate-x-0">
    <div class="flex items-center space-x-2">
        <i class="fas fa-exclamation-circle"></i>
        <span>{{ session('error') }}</span>
    </div>
</div>
@endif

<script>
// Auto-hide success/error messages
document.addEventListener('DOMContentLoaded', function() {
    const successMessage = document.getElementById('success-message');
    const errorMessage = document.getElementById('error-message');
    
    if (successMessage) {
        setTimeout(() => {
            successMessage.style.transform = 'translateX(100%)';
            setTimeout(() => successMessage.remove(), 300);
        }, 5000);
    }
    
    if (errorMessage) {
        setTimeout(() => {
            errorMessage.style.transform = 'translateX(100%)';
            setTimeout(() => errorMessage.remove(), 300);
        }, 5000);
    }
    
    // Auto-submit form search saat mengetik (opsional)
    const searchInput = document.querySelector('input[name="search"]');
    const searchForm = document.querySelector('form[action*="categories"]');
    
    if (searchInput && searchForm) {
        let timeout;
        searchInput.addEventListener('keyup', function(e) {
            clearTimeout(timeout);
            
            // Jika tekan Enter, submit langsung
            if (e.key === 'Enter') {
                searchForm.submit();
                return;
            }
            
            // Auto submit setelah 800ms tidak mengetik
            timeout = setTimeout(() => {
                if (this.value.length >= 3 || this.value.length === 0) {
                    searchForm.submit();
                }
            }, 800);
        });
    }
    
    // Focus ke input search jika ada parameter search
    @if(request('search'))
        if (searchInput) {
            searchInput.focus();
            searchInput.select();
        }
    @endif
});
</script>

<style>
/* Custom scrollbar for table */
.overflow-x-auto::-webkit-scrollbar {
    height: 6px;
}

.overflow-x-auto::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 3px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 3px;
}

.overflow-x-auto::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

/* Highlight search results */
@if(request('search'))
    table tr td:first-child div:last-child div:first-child {
        background-color: #fef3c7;
        padding: 2px 4px;
        border-radius: 4px;
    }
@endif
</style>
@endsection