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
        
        // Load counts for stats
        $user->loadCount([
            'registrations',
            'registrations as approved_registrations_count' => function($query) {
                $query->where('status', 'approved');
            },
            'registrations as pending_registrations_count' => function($query) {
                $query->where('status', 'pending');
            }
        ]);

        // All registrations for the view
        $registrations = $user->registrations()->with('competition.category')->get();

        // Available competitions (approved and active) - untuk ditampilkan di dashboard
        $availableCompetitions = Competition::where('status', 'approved')
            ->where('registration_end', '>=', now())
            ->with('category', 'mitra')
            ->withCount('registrations')
            ->latest()
            ->limit(6)
            ->get();

        return view('user.dashboard.index', compact(
            'registrations',
            'availableCompetitions'
        ));
    }

    // METHOD BARU: Untuk melihat semua lomba yang available
    public function competitions(Request $request)
    {
        $query = Competition::where('status', 'approved')
            ->where('registration_end', '>=', now())
            ->with('category', 'mitra');

        // Filter by category
        if ($request->has('category') && $request->category != 'all') {
            $query->where('category_id', $request->category);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        $competitions = $query->latest()->paginate(12);
        $categories = \App\Models\Category::all();

        return view('user.competitions.index', compact('competitions', 'categories'));
    }
}