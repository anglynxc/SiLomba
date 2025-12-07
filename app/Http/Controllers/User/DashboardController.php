<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Registration;
use App\Models\Category;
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
            ->with(['category', 'mitra']) // Tambahkan mitra
            ->orderBy('registration_start', 'desc')
            ->take(4)
            ->get();

        // Lomba yang sedang diikuti
        $myUpcomingCompetitions = Registration::where('user_id', $user->id)
            ->whereHas('competition')
            ->with(['competition' => function($query) {
                $query->with(['category', 'mitra']);
            }])
            ->latest()
            ->take(5)
            ->get();

        // SEMUA LOMBA UNTUK DASHBOARD
        $categorySlug = request('category');
        
        $allCompetitions = Competition::where('status', 'approved')
            ->when($categorySlug && $categorySlug !== 'all', function($query) use ($categorySlug) {
                return $query->whereHas('category', function($q) use ($categorySlug) {
                    $q->where('slug', $categorySlug);
                });
            })
            ->with(['category', 'mitra' => function($query) {
                // HAPUS 'username' dari select
                $query->select('id', 'name', 'avatar'); // Cuma 3 kolom ini
            }])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // Kategori untuk filter
        $categories = Category::where('is_active', true)->get();

        return view('user.dashboard.index', compact(
            'stats', 
            'upcomingCompetitions', 
            'myUpcomingCompetitions',
            'allCompetitions',
            'categories'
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