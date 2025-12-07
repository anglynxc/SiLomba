<div class="bg-white rounded-2xl shadow-lg p-6 mb-8">
    
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">🎯 Eksplor Lomba Sesuai Passionmu!</h2>
            <p class="text-gray-600 mt-1">Temukan lomba yang cocok dengan minat dan bakatmu</p>
        </div>
        <div class="mt-4 md:mt-0 flex items-center space-x-4">
            {{-- Filter Lanjutan Dropdown --}}
            <div class="relative group">
                <a href="{{ route('public.competitions.index') }}" 
                   class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center bg-blue-50 hover:bg-blue-100 px-4 py-2 rounded-lg transition duration-200">
                    <i class="fas fa-filter mr-2"></i> Filter Lanjutan
                </a>
                <div class="absolute hidden group-hover:block bg-white shadow-xl rounded-lg p-4 mt-2 min-w-[200px] z-10 right-0 border border-gray-100">
                    <div class="text-sm font-medium text-gray-800 mb-2">Filter Cepat:</div>
                    <div class="space-y-2">
                        <a href="{{ route('public.competitions.index') }}?fee=0" class="block text-sm text-gray-600 hover:text-blue-600">
                            <i class="fas fa-gift mr-2 text-green-500"></i> Lomba Gratis
                        </a>
                        <a href="{{ route('public.competitions.index') }}?type=online" class="block text-sm text-gray-600 hover:text-blue-600">
                            <i class="fas fa-globe mr-2 text-blue-500"></i> Lomba Online
                        </a>
                        <a href="{{ route('public.competitions.index') }}?sort=deadline" class="block text-sm text-gray-600 hover:text-blue-600">
                            <i class="fas fa-clock mr-2 text-red-500"></i> Deadline Dekat
                        </a>
                    </div>
                </div>
            </div>
            {{-- Tombol Lihat Semua --}}
            <a href="{{ route('user.competitions.index') }}" 
               class="text-white bg-blue-600 hover:bg-blue-700 text-sm font-medium flex items-center px-4 py-2 rounded-lg transition duration-200">
                <i class="fas fa-list mr-2"></i> Lihat Semua Lomba
            </a>
        </div>
    </div>

    <div class="mb-8">
        <p class="text-gray-700 font-medium mb-4">Filter berdasarkan kategori:</p>
        <div class="flex flex-wrap gap-2" id="categoryFilter">
            <a href="?category=all" 
               class="px-4 py-3 rounded-xl border-2 transition-all duration-200 flex items-center category-filter-btn
                       {{ request('category') == 'all' || !request('category') ? 'bg-blue-600 text-white border-blue-600 shadow-md' : 'bg-gray-50 text-gray-800 border-gray-300 hover:bg-gray-100 hover:border-gray-400' }}"
               data-category="all">
                <i class="fas fa-th-large mr-2"></i> Semua
            </a>
            @foreach($categories as $category)
            <a href="?category={{ $category->slug }}" 
               class="px-4 py-3 rounded-xl border-2 transition-all duration-200 flex items-center category-filter-btn
                       {{ request('category') == $category->slug ? 'bg-blue-600 text-white border-blue-600 shadow-md' : 'bg-gray-50 text-gray-800 border-gray-300 hover:bg-gray-100 hover:border-gray-400' }}"
               data-category="{{ $category->slug }}">
                @if($category->icon)
                <i class="{{ $category->icon }} mr-2"></i>
                @else
                <i class="fas fa-tag mr-2"></i>
                @endif
                {{ $category->name }}
            </a>
            @endforeach
        </div>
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
                    class="block w-full bg-blue-700 hover:bg-blue-800 text-white text-center py-3 rounded-xl font-medium mb-3 transition duration-200 text-sm">
                    More Detail <i class="fas fa-chevron-right ml-2 text-xs"></i>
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