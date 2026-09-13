<div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">🎯 Eksplor Lomba Sesuai Passionmu!</h2>
            <p class="text-gray-600 mt-1">Temukan lomba yang cocok dengan minat dan bakatmu</p>
        </div>
        <div class="mt-4 md:mt-0 flex items-center space-x-4">
          
            {{-- Tombol Lihat Semua --}}
            <a href="{{ route('user.competitions.index') }}" 
   class="text-green-800 hover:text-green-900 bg-green-500/20 hover:bg-green-500/30 text-sm font-medium flex items-center px-4 py-2 rounded-lg transition-all duration-300 border border-green-300/50 hover:border-green-400/70 shadow-sm hover:shadow-md">
    <i class="fas fa-list mr-2 text-green-700"></i> Lihat Semua Lomba
    <i class="fas fa-arrow-right ml-2 text-xs group-hover:translate-x-1 transition-transform duration-300"></i>
</a>
        </div>
    </div>

    <div class="mb-8">
    <div class="flex items-center justify-between mb-5">
        <div>
            <p class="text-gray-800 font-semibold text-lg mb-1">Filter berdasarkan kategori</p>
            <p class="text-gray-600 text-sm">Pilih kategori yang sesuai dengan minatmu</p>
        </div>
        <div class="text-xs text-gray-500 bg-green-50 px-3 py-1.5 rounded-full border border-green-200">
            <i class="fas fa-tags mr-1"></i> {{ $categories->count() }} kategori
        </div>
    </div>
    
    <div class="flex flex-wrap gap-2.5" id="categoryFilter">
       

        <!-- Kategori -->
  @php
    $allCount = $categories->sum('competitions_count') ?? 0;
    $isAllActive = empty(request('category'));
@endphp

<a href="?" 
   class="group px-4 py-2.5 rounded-lg transition-all duration-200 flex items-center
           {{ $isAllActive 
              ? 'bg-gradient-to-r from-green-100 to-green-50 border border-green-300 text-green-800 shadow-md' 
              : 'bg-white text-gray-700 border border-green-200 hover:bg-green-50 hover:border-green-700 hover:shadow-sm' }}">
    <i class="fas fa-th-list mr-2 text-sm text-green-700"></i>
    <span class="font-medium text-sm">Semua</span>
    @if($allCount > 0)
    <span class="ml-2 text-xs px-1.5 py-0.5 rounded-full 
        {{ $isAllActive 
           ? 'bg-green-200 text-green-800' 
           : 'bg-green-100 text-green-700' }}">
        {{ $allCount }}
    </span>
    @endif
</a>

<!-- Kategori lainnya -->
@foreach($categories as $category)
@php
    $categoryCount = $category->competitions_count ?? 0;
    $isActive = request('category') == $category->slug;
@endphp

<a href="?category={{ $category->slug }}" 
   class="group px-4 py-2.5 rounded-lg transition-all duration-200 flex items-center
           {{ $isActive 
              ? 'bg-gradient-to-r from-green-100 to-green-50 border border-green-300 text-green-800 shadow-md' 
              : 'bg-white text-gray-700 border border-green-200 hover:bg-green-50 hover:border-green-700 hover:shadow-sm' }}">
    @if($category->icon)
    <i class="{{ $category->icon }} mr-2 text-sm text-green-700"></i>
    @else
    <i class="fas fa-tag mr-2 text-sm text-green-700"></i>
    @endif
    <span class="font-medium text-sm">{{ $category->name }}</span>
    @if($categoryCount > 0)
    <span class="ml-2 text-xs px-1.5 py-0.5 rounded-full 
        {{ $isActive 
           ? 'bg-green-200 text-green-800' 
           : 'bg-green-100 text-green-700' }}">
        {{ $categoryCount }}
    </span>
    @endif
</a>
@endforeach
    </div>
    
    <!-- Clear filter -->
    @if(request('category') && request('category') != 'all')
    <div class="mt-4 pt-4 border-t border-green-100">
        <a href="?category=all" 
           class="inline-flex items-center text-sm text-00712D hover:text-green-800 font-medium">
            <i class="fas fa-times mr-2"></i> Hapus filter kategori
        </a>
    </div>
    @endif
</div>

{{-- Competition Cards Grid (5 Kolom - REPLIKA VISUAL) --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6" id="competitionsGrid">
        @forelse($allCompetitions as $competition)
        
        @php
            // Asumsi $competition memiliki properti seperti:
            // ->level (e.g., SMP/Sederajat), ->fee (0 atau > 0), ->type (online/offline), 
            // ->registration_end (tanggal), ->mitra->logo_url (untuk penyelenggara)
            
            // Contoh status/badge (seperti H-5)
            $diffDays = \Carbon\Carbon::parse($competition->registration_end)->diffInDays(now());
            $badgeText = $diffDays < 10 ? "H-{$diffDays}" : ($diffDays < 30 ? "HOT" : null);
            $feeStatus = $competition->fee > 0 ? 'Rp ' . number_format($competition->fee, 0, ',', '.') : 'Gratis';
            
            // Logic Icon/Logo Penyelenggara (Pastikan Anda punya data ini)
            $mitraLogo = $competition->mitra->logo_url ?? '/images/default_logo.png';
            $mitraName = $competition->mitra->name ?? 'Penyelenggara';

            // Cek apakah lomba sudah disukai (jika Anda memiliki model 'Like')
            // $isLiked = auth()->check() ? \App\Models\Like::where('user_id', auth()->id())->where('competition_id', $competition->id)->exists() : false;
            $isLiked = false; // Gunakan false jika logic like belum diimplementasi
        @endphp

        <div class="bg-white rounded-xl overflow-hidden shadow-lg border border-gray-200 transition-all duration-300 transform hover:-translate-y-1 group relative">
            
            <a href="{{ route('user.competitions.show', $competition->id) }}" class="block">
                <div class="relative">
                    <div class="w-full h-64 overflow-hidden">
                        @if($competition->poster)
                        <img src="{{ $competition->image_url }}" 
                             alt="{{ $competition->title }}"
                             class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]">
                        @else
                        <div class="w-full h-full bg-gradient-to-br from-blue-100 to-purple-100 flex items-center justify-center">
                            <i class="fas fa-trophy text-4xl text-gray-400"></i>
                        </div>
                        @endif
                    </div>
                    

                </div>
            </a>

            <div class="p-3">
                
                <div class="flex items-center space-x-3 text-sm text-gray-500 mb-3">
                    <div class="flex items-center">
                        <i class="far fa-eye mr-1"></i>
                        <span>{{ $competition->views ?? 0 }}x dilihat</span>
                    </div>
                </div>

              <a href="{{ route('user.competitions.show', $competition->id) }}" 
                class="block w-full bg-gradient-to-r from-green-500/20 to-emerald-500/20 hover:from-green-500/30 hover:to-emerald-500/30 text-green-800 hover:text-green-900 text-center py-3 rounded-xl font-medium mb-3 transition-all duration-300 border border-green-300/50 hover:border-green-400/70 text-sm">
                More Detail <i class="fas fa-chevron-right ml-2 text-xs group-hover:translate-x-1 transition-transform duration-300"></i>
                </a>
                
                <h3 class="font-bold text-gray-800 line-clamp-2 mb-2 min-h-[40px]">
                    {{ $competition->title }}
                </h3>
                
                <div class="space-y-2 text-sm">
<div class="flex items-center text-gray-700">
    <span class="w-6"><i class="fas fa-map-marker-alt text-red-500"></i></span> 
    <span class="text-xs">
        @if($competition->location)
            {{ $competition->location }}
        @else
            {{ $competition->type == 'online' ? 'Online' : 'Offline' }}
        @endif
    </span>
</div>
                    <div class="flex items-center text-gray-700">
                        <span class="w-6"><i class="fas fa-coins text-yellow-500"></i></span>
                        <span class="text-xs font-semibold {{ $competition->fee > 0 ? 'text-red-600' : 'text-green-600' }}">{{ $feeStatus }}</span>
                    </div>
                    <div class="flex items-center text-gray-700">
                        <span class="w-6"><i class="fas fa-globe-americas text-blue-500"></i></span>
                        <span class="text-xs">{{ $competition->type == 'online' ? 'Online' : 'Offline' }}</span>
                    </div>
                    <div class="flex items-center text-gray-700">
                        <span class="w-6"><i class="fas fa-calendar-alt text-red-500"></i></span>
                        <span class="text-xs">{{ \Carbon\Carbon::parse($competition->registration_end)->format('d M Y') }}</span>
                    </div>
                </div>
                
<div class="border-t border-gray-100 mt-4 pt-3 flex items-center">
    <div class="w-8 h-8 rounded-full overflow-hidden bg-gray-100 flex items-center justify-center mr-2 flex-shrink-0">
        @if($competition->mitra && $competition->mitra->avatar_url)
            <img src="{{ $competition->mitra->avatar_url }}" 
                 alt="{{ $competition->mitra->name }}" 
                 class="w-full h-full object-cover"
                 onerror="this.src='{{ asset('images/default-avatar.png') }}'">
        @elseif($competition->mitra)
            {{-- Default avatar dengan inisial --}}
            <div class="w-full h-full flex items-center justify-center text-white text-xs font-bold"
                 style="background-color: #{{ $competition->mitra->generateAvatarColor() ?? '4ECDC4' }}">
                {{ $competition->mitra->getInitials() ?? 'M' }}
            </div>
        @else
            {{-- Jika mitra tidak ada --}}
            <div class="w-full h-full bg-gradient-to-r from-blue-500 to-purple-500 flex items-center justify-center text-white text-xs font-bold">
                A
            </div>
        @endif
    </div>
    <div class="text-xs text-gray-600 flex-1 min-w-0">
        <div class="truncate">Diselenggarakan oleh</div>
        <div class="font-medium text-gray-800 truncate">
            {{ $competition->mitra->name ?? 'Admin' }}
        </div>
    </div>
</div>
                
            </div>
            
        </div>
        @empty
        <div class="col-span-full text-center py-16" id="emptyState">
            {{-- Bagian empty state tetap sama --}}
            <div class="mb-4">
                <i class="fas fa-search text-6xl text-gray-300"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 mb-3">Tidak Ada Lomba Ditemukan</h3>
            <p class="text-gray-600 mb-6 max-w-md mx-auto">Coba gunakan filter kategori yang berbeda atau cari dengan kata kunci lain.</p>
            <a href="{{ route('public.competitions.index') }}" 
               class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition duration-200">
                Jelajahi Semua Lomba
            </a>
        </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($allCompetitions->hasPages())
    <div class="mt-8 pt-6 border-t border-gray-200">
        {{ $allCompetitions->links() }}
    </div>
    @endif
</div>

    {{-- Pagination --}}
    @if($allCompetitions->hasPages())
    <div class="mt-8 pt-6 border-t border-gray-200">
        {{ $allCompetitions->links() }}
    </div>
    @endif
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- Logika Filter Kategori (Styling/Animasi) ---
    const categoryBtns = document.querySelectorAll('.category-filter-btn');
    categoryBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            // Logika untuk mengubah tampilan tombol aktif (optional karena sudah dihandle Blade dengan request('category'))
            // Tapi ini bisa dipakai jika Anda ingin animasi/ajax filtering
        });
    });
    
    // --- Logika Bookmark Button (Ikon Hati) ---
    const bookmarkButtons = document.querySelectorAll('.bookmark-btn');
    bookmarkButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault(); // Mencegah link card di-klik
            e.stopPropagation(); // Mencegah trigger event dari elemen parent
            
            const icon = this.querySelector('i');
            const competitionId = this.getAttribute('data-competition-id');
            
            if (icon.classList.contains('far')) { // Belum disukai
                icon.classList.remove('far');
                icon.classList.add('fas');
                this.classList.remove('text-gray-400');
                this.classList.add('text-red-500', 'scale-110');
                
                showNotification('Lomba ditambahkan ke bookmark', 'success');
                // Lakukan AJAX call untuk menyimpan bookmark
                // console.log('Bookmarked competition:', competitionId);
                
            } else { // Sudah disukai
                icon.classList.remove('fas');
                icon.classList.add('far');
                this.classList.remove('text-red-500', 'scale-110');
                this.classList.add('text-gray-400');
                
                showNotification('Lomba dihapus dari bookmark', 'info');
                // Lakukan AJAX call untuk menghapus bookmark
            }
        });
    });
    
    // --- Helper function for notifications ---
    function showNotification(message, type = 'info') {
        const colors = {
            success: 'bg-green-100 border-green-300 text-green-800',
            info: 'bg-blue-100 border-blue-300 text-blue-800',
            // ... (color lainnya)
        };
        
        const notification = document.createElement('div');
        notification.className = `fixed top-4 right-4 ${colors[type]} border px-4 py-2 rounded-lg shadow-lg z-50 transition-all duration-300 transform translate-x-full`;
        notification.innerHTML = `
            <div class="flex items-center">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'} mr-2"></i>
                <span>${message}</span>
            </div>
        `;
        
        document.body.appendChild(notification);
        
        // Animate in
        setTimeout(() => {
            notification.classList.remove('translate-x-full');
            notification.style.transform = 'translateX(0)';
        }, 10);
        
        // Remove after 3 seconds
        setTimeout(() => {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                notification.remove();
            }, 300);
        }, 3000);
    }
});
</script>
@endpush