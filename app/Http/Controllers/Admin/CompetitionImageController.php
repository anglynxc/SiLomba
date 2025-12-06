<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Cloudinary\Cloudinary;

class CompetitionImageController extends Controller
{
    /**
     * Upload vertical poster untuk kompetisi
     * Ukuran: 600x800px (3:4 ratio)
     */
    public function uploadVerticalPoster(Request $request, Competition $competition)
    {
        $validator = Validator::make($request->all(), [
            'vertical_poster' => 'required|image|mimes:jpeg,png,jpg|max:5120', // 5MB
        ], [
            'vertical_poster.required' => 'Pilih file poster terlebih dahulu',
            'vertical_poster.image' => 'File harus berupa gambar',
            'vertical_poster.mimes' => 'Format file harus JPG atau PNG',
            'vertical_poster.max' => 'Ukuran file maksimal 5MB',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        try {
            $cloudinaryUrl = env('CLOUDINARY_URL');
            if (!$cloudinaryUrl) {
                throw new \Exception('Cloudinary not configured');
            }

            $cloudinary = new Cloudinary($cloudinaryUrl);
            $file = $request->file('vertical_poster');

            // Upload ke Cloudinary dengan transformation untuk vertical poster
            $uploadResult = $cloudinary->uploadApi()->upload(
                $file->getRealPath(),
                [
                    'folder' => 'silomba/competitions/vertical-posters',
                    'public_id' => 'comp_' . $competition->id . '_vertical_' . time(),
                    'transformation' => [
                        'width' => 600,
                        'height' => 800,
                        'crop' => 'fill',
                        'quality' => 'auto',
                        'fetch_format' => 'auto'
                    ]
                ]
            );

            // Hapus vertical poster lama jika ada
            $this->deleteOldVerticalPoster($competition);

            // Simpan URL ke database
            $competition->vertical_poster = $uploadResult['secure_url'];
            $competition->save();

            return response()->json([
                'success' => true,
                'vertical_poster_url' => $competition->vertical_poster_url,
                'message' => 'Poster vertikal berhasil diupload!'
            ]);

        } catch (\Exception $e) {
            \Log::error('Vertical poster upload error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal upload poster: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Upload multiple images untuk homepage slider
     * PERBAIKAN: ganti 'home_slider_images' menjadi 'slider_images'
     */
    public function uploadSliderImages(Request $request, Competition $competition)
    {
        $validator = Validator::make($request->all(), [
            'slider_images' => 'required|array|min:1|max:5',
            'slider_images.*' => 'image|mimes:jpeg,png,jpg|max:5120', // 5MB per image
        ], [
            'slider_images.required' => 'Pilih minimal 1 gambar',
            'slider_images.min' => 'Pilih minimal 1 gambar',
            'slider_images.max' => 'Maksimal 5 gambar',
            'slider_images.*.image' => 'File harus berupa gambar',
            'slider_images.*.mimes' => 'Format file harus JPG atau PNG',
            'slider_images.*.max' => 'Ukuran file maksimal 5MB',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        try {
            $cloudinaryUrl = env('CLOUDINARY_URL');
            if (!$cloudinaryUrl) {
                throw new \Exception('Cloudinary not configured');
            }

            $cloudinary = new Cloudinary($cloudinaryUrl);
            $uploadedUrls = [];

            foreach ($request->file('slider_images') as $image) {
                $uploadResult = $cloudinary->uploadApi()->upload(
                    $image->getRealPath(),
                    [
                        'folder' => 'silomba/competitions/sliders',
                        'public_id' => 'comp_' . $competition->id . '_slider_' . time() . '_' . uniqid(),
                        'transformation' => [
                            'width' => 400,
                            'height' => 225,
                            'crop' => 'fill',
                            'quality' => 'auto',
                            'fetch_format' => 'auto'
                        ]
                    ]
                );

                $uploadedUrls[] = $uploadResult['secure_url'];
            }

            // PERBAIKAN: ganti 'home_slider_images' menjadi 'slider_images'
            $currentSlider = $competition->slider_images ?? [];
            $competition->slider_images = array_merge($currentSlider, $uploadedUrls);
            $competition->save();

            return response()->json([
                'success' => true,
                'slider_images' => $competition->slider_images_urls,
                'message' => 'Gambar slider berhasil diupload!'
            ]);

        } catch (\Exception $e) {
            \Log::error('Slider images upload error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal upload gambar slider: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Hapus vertical poster lama
     */
    private function deleteOldVerticalPoster(Competition $competition)
    {
        if (!$competition->vertical_poster) return;
        
        try {
            // Hanya hapus jika dari Cloudinary
            if (str_contains($competition->vertical_poster, 'res.cloudinary.com')) {
                $cloudinaryUrl = env('CLOUDINARY_URL');
                if ($cloudinaryUrl) {
                    $cloudinary = new Cloudinary($cloudinaryUrl);
                    
                    // Extract public_id dari URL
                    $publicId = $this->extractPublicId($competition->vertical_poster);
                    if ($publicId) {
                        $cloudinary->uploadApi()->destroy($publicId);
                    }
                }
            }
        } catch (\Exception $e) {
            \Log::warning('Failed to delete old vertical poster: ' . $e->getMessage());
        }
    }

    /**
     * Hapus gambar dari slider
     * PERBAIKAN: ganti removeFromHomeSlider menjadi removeFromSlider
     */
    public function removeSliderImage(Request $request, Competition $competition)
    {
        $request->validate([
            'index' => 'required|integer|min:0'
        ]);

        try {
            // PERBAIKAN: ganti removeFromHomeSlider menjadi removeFromSlider
            $removed = $competition->removeFromSlider($request->index);
            
            if ($removed) {
                return response()->json([
                    'success' => true,
                    'message' => 'Gambar berhasil dihapus dari slider'
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Gambar tidak ditemukan'
                ], 404);
            }

        } catch (\Exception $e) {
            \Log::error('Remove slider image error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus gambar: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Extract public_id dari Cloudinary URL
     */
    private function extractPublicId($url)
    {
        $pattern = '/upload\/(?:v\d+\/)?(.+?)\.(?:jpg|jpeg|png|gif|webp)$/i';
        
        if (preg_match($pattern, $url, $matches)) {
            return $matches[1];
        }
        
        return null;
    }
}