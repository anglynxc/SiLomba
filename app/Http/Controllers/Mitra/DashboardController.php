<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Registration;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $stats = [
            'totalCompetitions' => Competition::where('mitra_id', $user->id)->count(),
            'activeCompetitions' => Competition::where('mitra_id', $user->id)->where('status', 'approved')->count(),
            'totalRegistrations' => Registration::whereHas('competition', function($query) use ($user) {
                $query->where('mitra_id', $user->id);
            })->count(),
            'pendingRegistrations' => Registration::whereHas('competition', function($query) use ($user) {
                $query->where('mitra_id', $user->id);
            })->where('status', 'pending')->count(),
        ];

        $recentCompetitions = Competition::where('mitra_id', $user->id)
            ->with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('mitra.dashboard.index', compact('stats', 'recentCompetitions'));
    }

    public function destroyAccount(Request $request)
    {
        $request->validate([
            'password' => 'required|current_password',
        ]);

        $user = auth()->user();

        // PERBAIKAN: Gunakan status yang benar
        $activeCompetitions = $user->competitions()->where('status', 'approved')->count();
        
        if ($activeCompetitions > 0) {
            return back()->withErrors([
                'password' => 'Tidak dapat menghapus akun karena masih memiliki lomba aktif.'
            ]);
        }

        // Logout user terlebih dahulu
        auth()->logout();

        // Hapus user
        $user->delete();

        // Invalidate session dan regenerate token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Akun mitra berhasil dihapus. Selamat tinggal!');
    }
}