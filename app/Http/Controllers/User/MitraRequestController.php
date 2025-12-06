<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\MitraRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class MitraRequestController extends Controller
{
    public function create()
    {
        $user = Auth::user();
        
        // CEK: Sudah jadi mitra?
        if ($user->role === 'mitra') {
            return redirect()->route('user.dashboard')
                ->with('error', 'Anda sudah menjadi mitra.');
        }
        
        // Cek apakah sudah ada permintaan pending
        $existingRequest = MitraRequest::where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();
            
        if ($existingRequest) {
            return redirect()->route('user.mitra-request.show')
                ->with('info', 'Anda sudah mengajukan permintaan menjadi mitra. Silakan tunggu persetujuan admin.');
        }
        
        return view('user.mitra-request.create');
    }
    
    public function store(Request $request)
    {
        // LOG untuk debug
        Log::info('=== MITRA REQUEST STORE START ===');
        Log::info('Request Data:', $request->all());
        Log::info('User ID:', [auth()->id()]);
        
        $user = Auth::user();
        
        // Cek role
        if ($user->role === 'mitra') {
            return redirect()->route('user.dashboard')
                ->with('error', 'Anda sudah menjadi mitra.');
        }
        
        // Cek apakah sudah ada permintaan pending
        $existingRequest = MitraRequest::where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();
            
        if ($existingRequest) {
            return redirect()->route('user.mitra-request.show')
                ->with('info', 'Anda sudah memiliki permintaan yang sedang diproses.');
        }
        
        // VALIDASI YANG SEDERHANA DULU
        $request->validate([
            'organization_name' => 'required|string|max:255',
            'reason' => 'required|string|min:10',
        ]);
        
        try {
            // SIMPAN DATA SEDERHANA DULU
            $mitraRequest = MitraRequest::create([
                'user_id' => $user->id,
                'organization_name' => $request->organization_name,
                'reason' => $request->reason,
                'status' => 'pending',
                'organization_description' => $request->organization_description ?? null,
            ]);
            
            Log::info('Mitra Request Created Successfully:', [$mitraRequest->id]);
            
            // Redirect ke halaman status dengan success message
            return redirect()->route('user.mitra-request.show')
                ->with('success', 'Permintaan menjadi mitra berhasil diajukan! Menunggu persetujuan admin.');
                
        } catch (\Exception $e) {
            Log::error('Error creating mitra request: ' . $e->getMessage());
            Log::error('Error trace: ' . $e->getTraceAsString());
            
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
    
    public function show()
    {
        $user = Auth::user();
        
        // Ambil request terbaru
        $mitraRequest = MitraRequest::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->first();
            
        return view('user.mitra-request.show', compact('mitraRequest'));
    }
}