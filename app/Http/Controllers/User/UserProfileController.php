<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class UserProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user()->loadCount('registrations');
        return view('user.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:500',
            'current_password' => 'nullable|current_password',
            'new_password' => 'nullable|min:8|confirmed',
        ];
        
        if ($user->role === 'mitra') {
            $rules['organization'] = 'nullable|string|max:255';
        }
        
        $validated = $request->validate($rules);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'bio' => $validated['bio'] ?? null,
        ];
        
        if ($user->role === 'mitra' && isset($validated['organization'])) {
            $updateData['organization'] = $validated['organization'];
        }

        $user->update($updateData);

        if (!empty($validated['new_password'])) {
            $user->update([
                'password' => bcrypt($validated['new_password']),
            ]);
        }

        return redirect()->route('user.profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function uploadAvatar(Request $request)
    {
        \Log::info('=== AVATAR UPLOAD START ===');
        
        try {
            // Validasi
            $validator = Validator::make($request->all(), [
                'avatar' => [
                    'required',
                    'image',
                    'mimes:jpeg,png,jpg,gif',
                    'max:2048',
                ],
            ], [
                'avatar.required' => 'Pilih file foto terlebih dahulu',
                'avatar.image' => 'File harus berupa gambar',
                'avatar.mimes' => 'Format file harus JPG, PNG, atau GIF',
                'avatar.max' => 'Ukuran file maksimal 2MB',
            ]);

            if ($validator->fails()) {
                \Log::error('Validation failed:', $validator->errors()->toArray());
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }

            $user = Auth::user();
            $file = $request->file('avatar');
            
            \Log::info('Upload details:', [
                'user_id' => $user->id,
                'file_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'file_type' => $file->getMimeType()
            ]);

            // ===== GUNAKAN CURL LANGSUNG KE CLOUDINARY API =====
            
            $cloudinaryUrl = $this->uploadToCloudinary($file, $user->id);
            
            if (!$cloudinaryUrl) {
                throw new \Exception('Failed to upload to Cloudinary');
            }

            // Hapus avatar lama jika ada
            $this->deleteOldAvatar($user);

            // Simpan URL ke database
            $user->avatar = $cloudinaryUrl;
            $user->save();

            \Log::info('Avatar updated:', ['url' => $cloudinaryUrl]);

            return response()->json([
                'success' => true,
                'avatar_url' => $cloudinaryUrl,
                'message' => 'Foto profil berhasil diupload!'
            ]);

        } catch (\Exception $e) {
            \Log::error('Upload avatar error:', [
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupload foto: ' . $e->getMessage()
            ], 500);
        }
    }

 /**
 * Upload file ke Cloudinary menggunakan CURL
 */
private function uploadToCloudinary($file, $userId)
{
    $cloudName = env('CLOUDINARY_CLOUD_NAME');
    $apiKey = env('CLOUDINARY_API_KEY');
    $apiSecret = env('CLOUDINARY_API_SECRET');
    
    \Log::info('Cloudinary credentials:', [
        'cloud_name' => $cloudName,
        'api_key' => $apiKey,
        'has_secret' => !empty($apiSecret)
    ]);
    
    if (!$cloudName || !$apiKey || !$apiSecret) {
        throw new \Exception('Cloudinary credentials not configured');
    }
    
    $publicId = 'user_' . $userId . '_' . time();
    $timestamp = time();
    
    // STRING TO SIGN HARUS URUT ALFABET
    $params = [
        'folder' => 'silomba/avatars',
        'public_id' => $publicId,
        'timestamp' => $timestamp,
    ];
    
    // Urutkan parameter berdasarkan key
    ksort($params);
    
    // Buat string untuk signature
    $signatureString = '';
    foreach ($params as $key => $value) {
        $signatureString .= $key . '=' . $value . '&';
    }
    $signatureString = rtrim($signatureString, '&');
    $signatureString .= $apiSecret;
    
    \Log::info('String to sign:', ['string' => $signatureString]);
    
    // Generate signature
    $signature = sha1($signatureString);
    
    \Log::info('Generated signature:', [
        'signature' => $signature,
        'string' => $signatureString
    ]);
    
    $url = "https://api.cloudinary.com/v1_1/{$cloudName}/image/upload";
    
    $postData = [
        'file' => new \CURLFile($file->getRealPath(), $file->getMimeType(), $file->getClientOriginalName()),
        'api_key' => $apiKey,
        'timestamp' => $timestamp,
        'signature' => $signature,
        'folder' => 'silomba/avatars',
        'public_id' => $publicId,
    ];
    
    // Jika mau tambahkan transformation, harus di signature juga
    // Tapi lebih baik pakai eager transformation di URL
    // Atau upload dulu, baru transform
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $postData);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $error = curl_error($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    \Log::info('Cloudinary response:', [
        'http_code' => $httpCode,
        'error' => $error,
        'response' => $response
    ]);
    
    if ($error) {
        throw new \Exception('CURL Error: ' . $error);
    }
    
    $data = json_decode($response, true);
    
    if ($httpCode !== 200) {
        \Log::error('Cloudinary API error:', $data);
        throw new \Exception('Cloudinary API error: ' . ($data['error']['message'] ?? 'HTTP ' . $httpCode));
    }
    
    if (!isset($data['secure_url'])) {
        \Log::error('Cloudinary API missing secure_url:', $data);
        throw new \Exception('Cloudinary API error: No secure_url in response');
    }
    
    // Tambahkan transformation ke URL
    $secureUrl = $data['secure_url'];
    $transformedUrl = $this->addTransformationToUrl($secureUrl);
    
    return $transformedUrl;
}

/**
 * Tambahkan transformation ke URL Cloudinary
 */
private function addTransformationToUrl($url)
{
    // Cek apakah sudah ada transformation
    if (str_contains($url, '/c_fill,g_face')) {
        return $url;
    }
    
    // Tambahkan transformation
    if (str_contains($url, '/upload/')) {
        $parts = explode('/upload/', $url);
        if (count($parts) === 2) {
            $transformation = 'w_400,h_400,c_fill,g_face,q_auto,f_auto/';
            return $parts[0] . '/upload/' . $transformation . $parts[1];
        }
    }
    
    return $url;
}

    /**
     * Hapus avatar lama dari Cloudinary
     */
    private function deleteOldAvatar($user)
    {
        if (!$user->avatar) return;
        
        try {
            // Cek apakah avatar lama dari Cloudinary
            if (str_contains($user->avatar, 'res.cloudinary.com')) {
                $publicId = $this->extractPublicId($user->avatar);
                if ($publicId) {
                    $this->deleteFromCloudinary($publicId);
                }
            }
        } catch (\Exception $e) {
            \Log::warning('Failed to delete old avatar: ' . $e->getMessage());
        }
    }

    /**
     * Extract public_id dari URL Cloudinary
     */
    private function extractPublicId($url)
    {
        $pattern = '/upload\/(?:v\d+\/)?(.+?)\.(?:jpg|jpeg|png|gif|webp)$/i';
        
        if (preg_match($pattern, $url, $matches)) {
            return $matches[1];
        }
        
        return null;
    }

    /**
     * Hapus gambar dari Cloudinary
     */
    private function deleteFromCloudinary($publicId)
    {
        $cloudName = env('CLOUDINARY_CLOUD_NAME');
        $apiKey = env('CLOUDINARY_API_KEY');
        $apiSecret = env('CLOUDINARY_API_SECRET');
        $timestamp = time();
        
        $signature = sha1("public_id={$publicId}&timestamp={$timestamp}{$apiSecret}");
        
        $url = "https://api.cloudinary.com/v1_1/{$cloudName}/image/destroy";
        
        $postData = [
            'public_id' => $publicId,
            'api_key' => $apiKey,
            'timestamp' => $timestamp,
            'signature' => $signature
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $response = curl_exec($ch);
        curl_close($ch);
        
        \Log::info('Cloudinary delete response:', json_decode($response, true));
        
        return true;
    }

    public function removeAvatar()
    {
        $user = Auth::user();
        
        try {
            // Hapus dari Cloudinary jika ada
            $this->deleteOldAvatar($user);
            
            // Hapus dari database
            $user->avatar = null;
            $user->save();

            return response()->json([
                'success' => true,
                'avatar_url' => $user->avatar_url,
                'message' => 'Foto profil berhasil dihapus.'
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Remove avatar error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus foto: ' . $e->getMessage()
            ], 500);
        }
    }

    public function destroyAccount(Request $request)
    {
        $request->validate([
            'password' => 'required|current_password',
        ]);

        $user = Auth::user();
        
        try {
            // Hapus avatar dari Cloudinary jika ada
            $this->deleteOldAvatar($user);
        } catch (\Exception $e) {
            \Log::warning('Failed to delete avatar during account deletion: ' . $e->getMessage());
        }
        
        // Logout user
        Auth::logout();
        
        // Delete user
        $user->delete();
        
        // Invalidate session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Akun berhasil dihapus.');
    }
}