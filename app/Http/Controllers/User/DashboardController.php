<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Registration;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
 public function index()
{
    $user = auth()->user();
    
    // Data statistik real
    $stats = [
        'total_competitions' => Registration::where('user_id', $user->id)->count(),
        'completed_competitions' => Registration::where('user_id', $user->id)
            ->whereHas('competition', function($query) {
                $query->where('status', 'completed');
            })->count(),
        'ongoing_competitions' => Registration::where('user_id', $user->id)
            ->whereHas('competition', function($query) {
                $query->whereIn('status', ['active', 'approved']);
            })->count(),
        'pending_competitions' => Registration::where('user_id', $user->id)
            ->where('status', 'pending')->count(),
    ];

    // Rekomendasi lomba (lomba approved yang belum diikuti)
    $upcomingCompetitions = Competition::where('status', 'approved')
        ->whereDoesntHave('registrations', function($query) use ($user) {
            $query->where('user_id', $user->id);
        })
        ->with('category')
        ->orderBy('registration_start', 'desc')
        ->take(4)
        ->get();

    // Lomba yang sedang diikuti
    $myUpcomingCompetitions = Registration::where('user_id', $user->id)
        ->whereHas('competition')
        ->with(['competition' => function($query) {
            $query->with('category');
        }])
        ->latest()
        ->take(3)
        ->get();

    // PERBAIKAN: Sesuaikan dengan struktur folder
    return view('user.dashboard.index', compact(  // ← TAMBAHKAN .index
        'stats', 
        'upcomingCompetitions', 
        'myUpcomingCompetitions'
    ));
}

    public function competitions()
    {
        $user = auth()->user();
        $registrations = Registration::where('user_id', $user->id)
            ->with('competition.category')
            ->latest()
            ->paginate(10);

        return view('user.competitions.index', compact('registrations'));
    }
}