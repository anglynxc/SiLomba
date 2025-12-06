<!-- Vertical Poster & Slider Images Section -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Poster Vertikal & Slider Images</h3>
    
    <!-- Vertical Poster -->
    <div class="mb-6">
        <h4 class="font-medium text-gray-700 mb-2">Poster Vertikal (600x800px)</h4>
        
        <!-- Current Vertical Poster -->
        @if($competition->hasVerticalPoster())
        <div class="mb-4">
            <p class="text-sm text-gray-600 mb-1">Poster saat ini:</p>
            <img src="{{ $competition->vertical_poster_url }}" 
                 alt="Vertical Poster"
                 class="w-48 h-64 object-cover rounded-lg border shadow">
        </div>
        @endif
        
        <!-- Upload Form -->
        <form id="upload-vertical-poster-form" class="space-y-3">
            @csrf
            <div class="flex items-center space-x-3">
                <input type="file" 
                       name="vertical_poster" 
                       id="vertical_poster" 
                       accept=".jpg,.jpeg,.png"
                       class="hidden">
                
                <button type="button" 
                        onclick="document.getElementById('vertical_poster').click()"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium">
                    <i class="fas fa-upload mr-2"></i>Pilih Poster
                </button>
                
                <span id="vertical-poster-name" class="text-sm text-gray-600">
                    Belum ada file dipilih
                </span>
            </div>
            
            <p class="text-xs text-gray-500">
                Ukuran rekomendasi: 600x800px, format JPG/PNG, maksimal 5MB
            </p>
            
            <button type="button" 
                    id="upload-vertical-poster-btn"
                    class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium">
                <i class="fas fa-save mr-2"></i>Upload Poster Vertikal
            </button>
        </form>
    </div>
    
    <!-- Slider Images -->
    <div>
        <h4 class="font-medium text-gray-700 mb-2">Slider Images (400x225px)</h4>
        
        <!-- Current Slider Images -->
        @if($competition->hasSliderImages())
        <div class="mb-4">
            <p class="text-sm text-gray-600 mb-2">
                Gambar slider saat ini ({{ count($competition->slider_images_urls) }}):
            </p>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                @foreach($competition->slider_images_urls as $index => $image)
                <div class="relative group">
                    <img src="{{ $image }}" 
                         alt="Slider image {{ $index + 1 }}"
                         class="w-full h-32 object-cover rounded-lg shadow">
                    <button type="button"
                            onclick="removeSliderImage({{ $index }})"
                            class="absolute top-1 right-1 bg-red-600 text-white w-6 h-6 rounded-full text-xs opacity-0 group-hover:opacity-100 transition">
                        <i class="fas fa-times"></i>
                    </button>
                    <div class="absolute bottom-1 left-1 bg-black/50 text-white text-xs px-2 py-1 rounded">
                        {{ $index + 1 }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif
        
        <!-- Upload Form -->
        <form id="upload-slider-images-form" class="space-y-3">
            @csrf
            <div class="flex items-center space-x-3">
                <input type="file" 
                       name="slider_images[]" 
                       id="slider_images" 
                       accept=".jpg,.jpeg,.png"
                       multiple
                       class="hidden">
                
                <button type="button" 
                        onclick="document.getElementById('slider_images').click()"
                        class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium">
                    <i class="fas fa-images mr-2"></i>Pilih Gambar
                </button>
                
                <span id="slider-images-count" class="text-sm text-gray-600">
                    Belum ada file dipilih
                </span>
            </div>
            
            <p class="text-xs text-gray-500">
                Maksimal 5 gambar, ukuran 400x225px, format JPG/PNG, maksimal 5MB per file
            </p>
            
            <button type="button" 
                    id="upload-slider-images-btn"
                    class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-sm font-medium">
                <i class="fas fa-save mr-2"></i>Upload ke Slider
            </button>
        </form>
    </div>
</div>

<script>
// Vertical poster upload
document.getElementById('upload-vertical-poster-btn').addEventListener('click', function() {
    const fileInput = document.getElementById('vertical_poster');
    const formData = new FormData();
    
    if (!fileInput.files[0]) {
        alert('Pilih file poster terlebih dahulu');
        return;
    }
    
    formData.append('vertical_poster', fileInput.files[0]);
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
    
    // Show loading
    const btn = this;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Uploading...';
    btn.disabled = true;
    
    fetch('{{ route("admin.competitions.upload-vertical-poster", $competition) }}', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            throw new Error(data.message);
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
});

// Slider images upload
document.getElementById('upload-slider-images-btn').addEventListener('click', function() {
    const fileInput = document.getElementById('slider_images');
    const formData = new FormData();
    
    if (!fileInput.files.length) {
        alert('Pilih minimal 1 gambar');
        return;
    }
    
    // Append all files
    for (let i = 0; i < fileInput.files.length; i++) {
        formData.append('slider_images[]', fileInput.files[i]);
    }
    
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
    
    // Show loading
    const btn = this;
    const originalText = btn.innerHTML;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Uploading...';
    btn.disabled = true;
    
    fetch('{{ route("admin.competitions.upload-slider-images", $competition) }}', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            throw new Error(data.message);
        }
    })
    .catch(error => {
        alert('Error: ' + error.message);
        btn.innerHTML = originalText;
        btn.disabled = false;
    });
});

// Remove slider image
function removeSliderImage(index) {
    if (!confirm('Hapus gambar ini dari slider?')) return;
    
    fetch('{{ route("admin.competitions.remove-slider-image", $competition) }}', {
        method: 'DELETE',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ index: index })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => alert('Error: ' + error.message));
}

// File input change handlers
document.getElementById('vertical_poster').addEventListener('change', function(e) {
    const fileName = e.target.files[0] ? e.target.files[0].name : 'Belum ada file dipilih';
    document.getElementById('vertical-poster-name').textContent = fileName;
});

document.getElementById('slider_images').addEventListener('change', function(e) {
    const count = e.target.files.length;
    const text = count > 0 ? `${count} file dipilih` : 'Belum ada file dipilih';
    document.getElementById('slider-images-count').textContent = text;
});
</script>