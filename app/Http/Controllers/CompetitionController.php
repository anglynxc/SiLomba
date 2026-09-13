<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\Category;
use Illuminate\Http\Request;

class CompetitionController extends Controller
{
    public function index(Request $request)
    {
        $query = Competition::where('status', 'approved')
            ->with('category', 'mitra')
            ->withCount('registrations');

        // Filter berdasarkan kategori
        if ($request->has('category') && $request->category != 'all') {
            $query->where('category_id', $request->category);
        }

        // Filter berdasarkan status pendaftaran
        if ($request->has('status')) {
            if ($request->status == 'open') {
                $query->where('registration_start', '<=', now())
                      ->where('registration_end', '>=', now());
            } elseif ($request->status == 'upcoming') {
                $query->where('registration_start', '>', now());
            } elseif ($request->status == 'closed') {
                $query->where('registration_end', '<', now());
            }
        }

        // Filter berdasarkan tipe (online/offline)
        if ($request->has('type') && $request->type != 'all') {
            $query->where('type', $request->type);
        }

        // Filter berdasarkan biaya
        if ($request->has('fee')) { 
            if ($request->fee == 'free' || $request->fee == '0') {
                $query->where('fee', 0);
            } elseif ($request->fee == 'paid') {
                $query->where('fee', '>', 0);
            }
        }

        // Filter pencarian
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhereHas('category', function($q) use ($search) {
                      $q->where('name', 'like', '%' . $search . '%');
                  });
            });
        }

        // Sorting
        $order = $request->get('order', 'newest');
        switch ($order) {
            case 'oldest':
                $query->orderBy('created_at', 'asc');
                break;
            case 'cheapest':
                $query->orderBy('fee', 'asc');
                break;
            case 'expensive':
                $query->orderBy('fee', 'desc');
                break;
            case 'deadline':
                $query->orderBy('registration_end', 'asc');
                break;
            case 'popular':
                $query->orderBy('views', 'desc');
                break;
            default:
                $query->latest();
        }

        $competitions = $query->paginate(12);
        $categories = Category::where('is_active', true)->get();

        // Daftar kompetisi untuk sidebar
        $upcomingCompetitions = Competition::where('registration_start', '>', now())
            ->where('status', 'approved')
            ->with('category', 'mitra')
            ->withCount('registrations')
            ->orderBy('registration_start', 'asc')
            ->limit(5)
            ->get();

        $popularCompetitions = Competition::orderBy('views', 'desc')
            ->where('status', 'approved')
            ->with('category', 'mitra')
            ->withCount('registrations')
            ->limit(5)
            ->get();

        // User registrations
        $userRegistrations = [];
        if (auth()->check()) {
            $userRegistrations = auth()->user()
                ->registrations()
                ->pluck('competition_id')
                ->toArray();
        }

        return view('competitions.index', compact(
            'competitions',
            'categories',
            'userRegistrations',
            'upcomingCompetitions',
            'popularCompetitions'
        ));
    }
}
