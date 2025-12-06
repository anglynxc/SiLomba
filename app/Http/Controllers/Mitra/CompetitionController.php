<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CompetitionController extends Controller
{
    public function index()
    {
        $competitions = Competition::where('mitra_id', auth()->id())
            ->with('category')
            ->latest()
            ->get();

        return view('mitra.competitions.index', compact('competitions'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('mitra.competitions.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string|min:100',
            'requirements' => 'required|string|min:50',
            'benefits' => 'required|string|min:50',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'registration_start' => 'required|date|after_or_equal:today',
            'registration_end' => 'required|date|after:registration_start',
            'competition_start' => 'nullable|date|after_or_equal:registration_start',
            'competition_end' => 'nullable|date|after:competition_start',
            'type' => 'required|in:online,offline,hybrid',
            'location' => 'required_if:type,offline,hybrid',
            'website' => 'nullable|url',
            'fee' => 'required|numeric|min:0',
            'max_participants' => 'nullable|integer|min:1',
        ]);

        // Generate unique slug
        $slug = $this->generateUniqueSlug($request->title);

        DB::beginTransaction();
        try {
            $posterUrl = null;
            
            if ($request->hasFile('poster')) {
                $file = $request->file('poster');
                
                // Validasi size lagi
                if ($file->getSize() > 2 * 1024 * 1024) { // 2MB
                    throw new \Exception('Ukuran file terlalu besar. Maksimal 2MB.');
                }
                
                // ===== OPTION 1: CLOUDINARY DENGAN FALLBACK =====
                $uploadMethod = $request->input('upload_method', 'cloudinary'); // Default Cloudinary
                
                if ($uploadMethod === 'cloudinary') {
                    try {
                        $posterUrl = $this->uploadToCloudinaryWithRetry($file, 'silomba/competitions');
                        Log::info('Cloudinary upload success', ['url' => $posterUrl]);
                        
                    } catch (\Exception $cloudinaryError) {
                        Log::warning('Cloudinary upload failed, falling back to local storage', [
                            'error' => $cloudinaryError->getMessage()
                        ]);
                        
                        // Fallback ke local storage
                        $posterUrl = $this->uploadToLocalStorage($file);
                    }
                } else {
                    // ===== OPTION 2: LANGSUNG LOCAL STORAGE =====
                    $posterUrl = $this->uploadToLocalStorage($file);
                }
            }

            Competition::create([
                'mitra_id' => auth()->id(),
                'category_id' => $request->category_id,
                'title' => $request->title,
                'slug' => $slug,
                'description' => $request->description,
                'requirements' => $request->requirements,
                'benefits' => $request->benefits,
                'poster' => $posterUrl,
                'registration_start' => $request->registration_start,
                'registration_end' => $request->registration_end,
                'competition_start' => $request->competition_start,
                'competition_end' => $request->competition_end,
                'type' => $request->type,
                'location' => $request->location,
                'website' => $request->website,
                'fee' => $request->fee,
                'max_participants' => $request->max_participants,
                'status' => 'pending',
            ]);

            DB::commit();

            return redirect()->route('mitra.competitions.index')
                ->with('success', 'Lomba berhasil dibuat! Menunggu approval admin.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Competition creation failed', [
                'error' => $e->getMessage(),
                'user_id' => auth()->id(),
                'file_size' => $request->hasFile('poster') ? $request->file('poster')->getSize() : 0
            ]);
            
            return back()
                ->withInput()
                ->with('error', 'Gagal membuat lomba: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $competition = Competition::where('mitra_id', auth()->id())->findOrFail($id);
        
        // Prevent editing if competition is active/completed
        if (in_array($competition->status, ['active', 'completed'])) {
            return back()->with('error', 'Tidak dapat mengedit lomba yang sedang aktif atau sudah selesai.');
        }

        $categories = Category::where('is_active', true)->get();
        
        return view('mitra.competitions.edit', compact('competition', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $competition = Competition::where('mitra_id', auth()->id())->findOrFail($id);

        // Prevent editing if competition is active/completed
        if (in_array($competition->status, ['active', 'completed'])) {
            return back()->with('error', 'Tidak dapat mengedit lomba yang sedang aktif atau sudah selesai.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string|min:100',
            'requirements' => 'required|string|min:50',
            'benefits' => 'required|string|min:50',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Kurangi jadi 2MB
            'registration_start' => 'required|date',
            'registration_end' => 'required|date|after:registration_start',
            'competition_start' => 'nullable|date|after_or_equal:registration_start',
            'competition_end' => 'nullable|date|after:competition_start',
            'type' => 'required|in:online,offline,hybrid',
            'location' => 'required_if:type,offline,hybrid',
            'website' => 'nullable|url',
            'fee' => 'required|numeric|min:0',
            'max_participants' => 'nullable|integer|min:1',
            'payment_method' => 'required|in:bank,dana,gopay,ovo',
            'payment_account_name' => 'required|string|max:255',
            'payment_account_number' => 'required|string|max:255',
            'organizer_phone' => 'required|string|max:20',
            'payment_instructions' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Handle poster upload
            if ($request->hasFile('poster')) {
                $file = $request->file('poster');
                
                if ($file->getSize() > 2 * 1024 * 1024) {
                    throw new \Exception('Ukuran file terlalu besar. Maksimal 2MB.');
                }
                
                // Hapus poster lama
                $this->deleteOldPoster($competition->poster);
                
                // Upload baru dengan fallback
                try {
                    $posterUrl = $this->uploadToCloudinaryWithRetry($file, 'silomba/competitions');
                } catch (\Exception $e) {
                    Log::warning('Cloudinary upload failed in update, using local storage', [
                        'error' => $e->getMessage()
                    ]);
                    $posterUrl = $this->uploadToLocalStorage($file);
                }
                
                $competition->poster = $posterUrl;
            }

            // Generate new slug if title changed
            $slug = $competition->slug;
            if ($competition->title !== $request->title) {
                $slug = $this->generateUniqueSlug($request->title);
            }

            // Determine status after update
            $newStatus = $competition->status;
            if ($competition->status === 'approved') {
                $newStatus = 'pending';
            }

            $competition->update([
                'category_id' => $request->category_id,
                'title' => $request->title,
                'slug' => $slug,
                'description' => $request->description,
                'requirements' => $request->requirements,
                'benefits' => $request->benefits,
                'registration_start' => $request->registration_start,
                'registration_end' => $request->registration_end,
                'competition_start' => $request->competition_start,
                'competition_end' => $request->competition_end,
                'type' => $request->type,
                'location' => $request->location,
                'website' => $request->website,
                'fee' => $request->fee,
                'max_participants' => $request->max_participants,
                'status' => $newStatus,
                'payment_method' => $request->payment_method,
                'payment_account_name' => $request->payment_account_name,
                'payment_account_number' => $request->payment_account_number,
                'organizer_phone' => $request->organizer_phone,
                'payment_instructions' => $request->payment_instructions,
            ]);

            DB::commit();

            $message = $newStatus === 'pending' 
                ? 'Lomba berhasil diupdate! Menunggu approval admin kembali.' 
                : 'Lomba berhasil diupdate!';

            return redirect()->route('mitra.competitions.index')->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengupdate lomba: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $competition = Competition::where('mitra_id', auth()->id())->findOrFail($id);

        // Prevent deletion if there are registrations
        if ($competition->registrations()->exists()) {
            return back()->with('error', 'Tidak dapat menghapus lomba yang sudah memiliki pendaftaran.');
        }

        // Hapus poster
        $this->deleteOldPoster($competition->poster);
        
        $competition->delete();

        return back()->with('success', 'Lomba berhasil dihapus!');
    }

    // ==================== HELPER METHODS ====================

    /**
     * Generate unique slug for competition
     */
    private function generateUniqueSlug($title)
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $count = 1;

        while (Competition::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        return $slug;
    }

    /**
     * OPTION 1: Cloudinary upload dengan retry mechanism
     */
    private function uploadToCloudinaryWithRetry($file, $folder = 'silomba', $maxRetries = 2)
    {
        $retryCount = 0;
        $lastError = null;
        
        while ($retryCount <= $maxRetries) {
            try {
                // Set timeout berdasarkan retry
                $timeout = 30 + ($retryCount * 10); // 30, 40, 50 detik
                set_time_limit($timeout + 10);
                
                // Compress image untuk retry selanjutnya
                $tempPath = $this->prepareImageForUpload($file, $retryCount);
                
                $cloudinary = new \Cloudinary\Cloudinary(env('CLOUDINARY_URL'));
                
                $uploadResult = $cloudinary->uploadApi()->upload(
                    $tempPath,
                    [
                        'folder' => $folder,
                        'public_id' => 'comp_' . time() . '_' . uniqid(),
                        'resource_type' => 'image',
                    ]
                );
                
                // Cleanup temp file
                if ($tempPath !== $file->getRealPath()) {
                    @unlink($tempPath);
                }
                
                return $uploadResult['secure_url'];
                
            } catch (\Exception $e) {
                $lastError = $e;
                $retryCount++;
                
                // Cleanup temp file
                if (isset($tempPath) && $tempPath !== $file->getRealPath() && file_exists($tempPath)) {
                    @unlink($tempPath);
                }
                
                Log::warning("Cloudinary upload retry {$retryCount} failed", [
                    'error' => $e->getMessage(),
                    'file_size' => $file->getSize()
                ]);
                
                if ($retryCount <= $maxRetries) {
                    // Tunggu sebentar sebelum retry
                    sleep(1);
                }
            }
        }
        
        // Jika semua retry gagal
        throw new \Exception('Cloudinary upload gagal setelah ' . $maxRetries . ' kali percobaan: ' . $lastError->getMessage());
    }

    /**
     * Prepare image untuk upload (compress jika perlu)
     */
    private function prepareImageForUpload($file, $retryCount = 0)
    {
        $originalPath = $file->getRealPath();
        $originalSize = $file->getSize();
        
        // Jika file kecil (< 1MB) atau retry pertama, pakai original
        if ($originalSize < 1024 * 1024 || $retryCount === 0) {
            return $originalPath;
        }
        
        // Untuk retry selanjutnya, compress lebih agresif
        $quality = 80 - ($retryCount * 20); // 80%, 60%, 40%
        if ($quality < 40) $quality = 40;
        
        try {
            $tempPath = sys_get_temp_dir() . '/compressed_' . uniqid() . '.' . $file->getClientOriginalExtension();
            
            $imageInfo = getimagesize($originalPath);
            $mime = $imageInfo['mime'];
            
            switch ($mime) {
                case 'image/jpeg':
                    $image = imagecreatefromjpeg($originalPath);
                    imagejpeg($image, $tempPath, $quality);
                    break;
                    
                case 'image/png':
                    $image = imagecreatefrompng($originalPath);
                    imagealphablending($image, false);
                    imagesavealpha($image, true);
                    // PNG quality 0-9 (0 = no compression, 9 = max)
                    $pngQuality = 9 - round($quality / 10);
                    imagepng($image, $tempPath, $pngQuality);
                    break;
                    
                default:
                    // Untuk format lain, copy saja
                    copy($originalPath, $tempPath);
                    break;
            }
            
            if (isset($image)) {
                imagedestroy($image);
            }
            
            $newSize = filesize($tempPath);
            Log::info('Image compressed', [
                'original_size' => round($originalSize / 1024, 2) . 'KB',
                'compressed_size' => round($newSize / 1024, 2) . 'KB',
                'quality' => $quality,
                'retry_count' => $retryCount
            ]);
            
            return $tempPath;
            
        } catch (\Exception $e) {
            Log::warning('Image compression failed, using original', ['error' => $e->getMessage()]);
            return $originalPath;
        }
    }

    /**
     * OPTION 2: Upload ke local storage
     */
    private function uploadToLocalStorage($file)
    {
        try {
            // Generate unique filename
            $filename = 'competition_' . time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            
            // Simpan ke storage
            $path = $file->storeAs('competitions', $filename, 'public');
            
            // Return full URL
            return asset('storage/' . $path);
            
        } catch (\Exception $e) {
            throw new \Exception('Gagal menyimpan gambar ke local storage: ' . $e->getMessage());
        }
    }

    /**
     * Hapus poster lama
     */
    private function deleteOldPoster($posterUrl)
    {
        if (!$posterUrl) return;
        
        try {
            // Jika Cloudinary URL
            if (str_contains($posterUrl, 'cloudinary.com')) {
                try {
                    $publicId = $this->extractPublicIdFromUrl($posterUrl);
                    if ($publicId) {
                        $cloudinary = new \Cloudinary\Cloudinary(env('CLOUDINARY_URL'));
                        $cloudinary->uploadApi()->destroy($publicId);
                    }
                } catch (\Exception $e) {
                    Log::warning('Failed to delete Cloudinary image: ' . $e->getMessage());
                }
            }
            // Jika local storage
            elseif (str_contains($posterUrl, '/storage/')) {
                $path = str_replace(asset('storage/'), '', $posterUrl);
                if (Storage::disk('public')->exists($path)) {
                    Storage::disk('public')->delete($path);
                }
            }
        } catch (\Exception $e) {
            Log::warning('Failed to delete old poster: ' . $e->getMessage());
        }
    }

    /**
     * Extract public_id dari Cloudinary URL
     */
    private function extractPublicIdFromUrl($url)
    {
        try {
            // Format: https://res.cloudinary.com/xxx/image/upload/v1234567/folder/filename.jpg
            $pattern = '/upload\/(?:v\d+\/)?(.+?)\.(?:jpg|jpeg|png|gif|webp)$/i';
            
            if (preg_match($pattern, $url, $matches)) {
                return $matches[1];
            }
            
            return null;
        } catch (\Exception $e) {
            return null;
        }
    }
}