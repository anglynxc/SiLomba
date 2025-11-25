<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\MitraRequest;
use Illuminate\Http\Request;

class MitraRequestController extends Controller
{
    public function create()
    {
        // Cek apakah sudah ada request pending
        if (auth()->user()->hasPendingMitraRequest()) {
            return redirect()->route('user.dashboard')
                ->with('error', 'Anda sudah memiliki pengajuan mitra yang sedang diproses.');
        }

        // Cek apakah sudah approved
        if (auth()->user()->hasApprovedMitraRequest()) {
            return redirect()->route('user.dashboard')
                ->with('error', 'Anda sudah menjadi mitra.');
        }

        return view('user.mitra-request.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'organization_name' => 'required|string|max:255',
            'organization_description' => 'required|string|max:1000',
            'phone' => 'required|string|max:20',
            'reason' => 'required|string|max:1000'
        ]);

        // Cek apakah sudah ada request
        if (auth()->user()->hasPendingMitraRequest()) {
            return back()->with('error', 'Anda sudah memiliki pengajuan mitra yang sedang diproses.');
        }

        // Buat mitra request
        MitraRequest::create([
            'user_id' => auth()->id(),
            'organization_name' => $request->organization_name,
            'organization_description' => $request->organization_description,
            'phone' => $request->phone,
            'reason' => $request->reason,
            'status' => 'pending'
        ]);

        return redirect()->route('user.dashboard')
            ->with('success', 'Pengajuan mitra berhasil dikirim! Menunggu persetujuan admin.');
    }

    public function show()
    {
        $mitraRequest = auth()->user()->mitraRequest;

        if (!$mitraRequest) {
            return redirect()->route('user.mitra-request.create');
        }

        return view('user.mitra-request.show', compact('mitraRequest'));
    }
}