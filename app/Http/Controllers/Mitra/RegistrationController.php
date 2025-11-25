<?php
// app/Http/Controllers/Mitra/RegistrationController.php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function index($competitionId = null)
    {
        $query = Registration::whereHas('competition', function($query) {
            $query->where('mitra_id', auth()->id());
        })->with('user', 'competition');

        if ($competitionId) {
            $query->where('competition_id', $competitionId);
        }

        $registrations = $query->latest()->get();

        return view('mitra.registrations.index', compact('registrations'));
    }

    public function show($id)
    {
        $registration = Registration::whereHas('competition', function($query) {
            $query->where('mitra_id', auth()->id());
        })->with('user', 'competition')->findOrFail($id);

        return view('mitra.registrations.show', compact('registration'));
    }

    public function approve($id)
    {
        $registration = Registration::whereHas('competition', function($query) {
            $query->where('mitra_id', auth()->id());
        })->findOrFail($id);

        $registration->update(['status' => 'approved']);

        return back()->with('success', 'Pendaftaran disetujui!');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string',
        ]);

        $registration = Registration::whereHas('competition', function($query) {
            $query->where('mitra_id', auth()->id());
        })->findOrFail($id);

        $registration->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
        ]);

        return back()->with('success', 'Pendaftaran ditolak!');
    }
}