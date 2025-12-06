<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Competition;
use Illuminate\Http\Request;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;

class RegistrationController extends Controller
{
    public function create($competitionId)
    {
        $competition = Competition::approved()->findOrFail($competitionId);

        // Check if registration is still open
        if (now()->gt($competition->registration_end)) {
            return back()->with('error', 'Pendaftaran sudah ditutup!');
        }

        // Check if user already registered
        $existingRegistration = Registration::where('user_id', auth()->id())
            ->where('competition_id', $competitionId)
            ->first();

        if ($existingRegistration) {
            return back()->with('error', 'Anda sudah terdaftar di lomba ini!');
        }

        // Check if maximum participants reached
        if ($competition->max_participants && 
            $competition->current_participants >= $competition->max_participants) {
            return back()->with('error', 'Kuota peserta sudah penuh!');
        }

        return view('registrations.create', compact('competition'));
    }

public function store(Request $request, $competitionId)
{
    try {
        $competition = Competition::where('status', 'approved')
            ->findOrFail($competitionId);
            
        $user = auth()->user();
        
        // Cek apakah sudah mendaftar
        if ($user->registrations()
            ->where('competition_id', $competitionId)
            ->exists()) {
            return back()->with('error', 'Anda sudah terdaftar di lomba ini.');
        }
        
        // Cek apakah pendaftaran masih buka
        if (now()->gt($competition->registration_end)) {
            return back()->with('error', 'Pendaftaran sudah ditutup.');
        }
        
        // Validasi jika ada input dari form
        $request->validate([
            'team_name' => 'nullable|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email',
            'address' => 'nullable|string',
            'institution' => 'nullable|string|max:255',
            'additional_info' => 'nullable|string',
        ]);
        
        // Buat pendaftaran dengan SEMUA FIELD YANG DIBUTUHKAN
        Registration::create([
            'user_id' => $user->id,
            'competition_id' => $competitionId,
            'team_name' => $request->team_name ?? $user->name . ' Team',
            'phone' => $request->phone ?? $user->phone ?? '',
            'email' => $request->email ?? $user->email,
            'address' => $request->address ?? $user->address ?? '',
            'institution' => $request->institution ?? $user->organization ?? '',
            'additional_info' => $request->additional_info ?? '',
            'status' => 'pending',
            'proof_payment' => null,
            'rejection_reason' => null,
        ]);
        
        return back()->with('success', 'Pendaftaran berhasil! Tunggu konfirmasi dari penyelenggara.');
        
    } catch (\Exception $e) {
        return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
}
    public function destroy($id)
    {
        $registration = Registration::where('user_id', auth()->id())->findOrFail($id);
        
        // Decrement participants count
        $registration->competition->decrement('current_participants');
        
        $registration->delete();

        return back()->with('success', 'Pendaftaran berhasil dibatalkan!');
    }
    
}