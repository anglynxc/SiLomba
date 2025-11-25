<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary; 

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        return view('user.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($user->id),
            ],
            'phone' => 'required|string|max:15',
            'current_password' => 'nullable|required_with:new_password',
            'new_password' => 'nullable|min:8|confirmed',
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ];

        // Update password if provided
        if ($request->new_password) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai']);
            }
            $updateData['password'] = Hash::make($request->new_password);
        }

        $user->update($updateData);

        return redirect()->route('user.profile.edit')->with('success', 'Profile berhasil diupdate!');
    }
    public function destroyAccount(Request $request)
{
    $request->validate([
        'password' => 'required|current_password',
    ]);

    $user = auth()->user();

    // Logout user terlebih dahulu
    auth()->logout();

    // Hapus user
    $user->delete();

    // Invalidate session dan regenerate token
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/')->with('success', 'Akun Anda berhasil dihapus. Selamat tinggal!');
}
 public function uploadAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        try {
            $cloudinary = new \Cloudinary\Cloudinary(env('CLOUDINARY_URL'));
            
            $uploadResult = $cloudinary->uploadApi()->upload(
                $request->file('avatar')->getRealPath(),
                [
                    'folder' => 'silomba/avatars',
                    'public_id' => 'avatar_' . auth()->id() . '_' . time(),
                    'resource_type' => 'image'
                ]
            );

            auth()->user()->update([
                'avatar' => $uploadResult['secure_url']
            ]);

            return back()->with('success', 'Foto profil berhasil diupload!');
            
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal upload foto profil: ' . $e->getMessage());
        }
    }

    public function removeAvatar()
    {
        try {
            auth()->user()->update(['avatar' => null]);
            return back()->with('success', 'Foto profil berhasil dihapus!');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus foto profil: ' . $e->getMessage());
        }
    }
}