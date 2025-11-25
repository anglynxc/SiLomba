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

        $request->validate([
            'team_name' => 'nullable|string|max:255',
            'phone' => 'required|string|max:15',
            'email' => 'required|email',
            'address' => 'required|string',
            'institution' => 'required|string|max:255',
            'proof_payment' => $competition->fee > 0 ? 'required|image|max:5120' : 'nullable',
            'additional_info' => 'nullable|string',
        ]);

      $proofPaymentUrl = null;
if ($request->hasFile('proof_payment')) {
    try {
        $uploadedFile = $request->file('proof_payment');
        
        // PAKAI MANUAL UPLOAD SEPERTI DI CATEGORYCONTROLLER
        $cloudinary = new \Cloudinary\Cloudinary(env('CLOUDINARY_URL'));
        $uploadResult = $cloudinary->uploadApi()->upload(
            $uploadedFile->getRealPath(),
            [
                'folder' => 'silomba/proof_payments',
                'public_id' => 'payment_' . time() . '_' . uniqid(),
            ]
        );
        
        $proofPaymentUrl = $uploadResult['secure_url'];
        
    } catch (\Exception $e) {
        // Fallback ke local storage
        $fileName = time() . '_' . $uploadedFile->getClientOriginalName();
        $uploadedFile->storeAs('proof_payments', $fileName, 'public');
        $proofPaymentUrl = 'storage/proof_payments/' . $fileName;
        
        \Log::error('Cloudinary upload failed: ' . $e->getMessage());
    }
}

        Registration::create([
            'user_id' => auth()->id(),
            'competition_id' => $competitionId,
            'team_name' => $request->team_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'address' => $request->address,
            'institution' => $request->institution,
            'proof_payment' => $proofPaymentUrl,
            'additional_info' => $request->additional_info,
            'status' => $competition->fee > 0 ? 'waiting_payment' : 'pending',
        ]);

        // Update current participants count
        $competition->increment('current_participants');

        return redirect()->route('user.dashboard')->with('success', 'Pendaftaran berhasil! Silakan tunggu konfirmasi dari penyelenggara.');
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