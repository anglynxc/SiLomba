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

        // FILTER: Kategori
        if ($request->has('category') && $request->category != 'all') {
            $query->where('category_id', $request->category);
        }

        // FILTER: Status Pendaftaran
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

        // FILTER: Tipe Lomba
        if ($request->has('type') && $request->type != 'all') {
            $query->where('type', $request->type);
        }

        // FILTER: Biaya
        if ($request->has('fee')) {
            if ($request->fee == 'free') {
                $query->where('fee', 0);
            } elseif ($request->fee == 'paid') {
                $query->where('fee', '>', 0);
            }
        }

        // SEARCH: Judul, deskripsi, atau kategori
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

        // ORDER: Default terbaru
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

        return view('competitions.index', compact('competitions', 'categories'));
    }

    public function show($slug)
    {
        $competition = Competition::where('slug', $slug)
            ->where('status', 'approved')
            ->with('category', 'mitra', 'galleries')
            ->withCount('registrations')
            ->firstOrFail();

        // Increment views
        $competition->incrementViews();

        // Cek apakah user sudah terdaftar
        $isRegistered = false;
        $userRegistration = null;
        if (auth()->check()) {
            $userRegistration = auth()->user()->registrations()
                ->where('competition_id', $competition->id)
                ->first();
            $isRegistered = !is_null($userRegistration);
        }

        // Hitung countdown info
        $now = now();
        $countdownInfo = null;
        
        if ($now < $competition->competition_start) {
            // Kompetisi akan datang
            $daysUntil = $competition->competition_start->diffInDays($now);
            $countdownInfo = [
                'type' => 'upcoming',
                'message' => "Kompetisi dimulai dalam {$daysUntil} hari",
                'days' => $daysUntil
            ];
        } elseif ($now >= $competition->competition_start && $now <= $competition->competition_end) {
            // Kompetisi sedang berlangsung
            $daysLeft = $competition->competition_end->diffInDays($now);
            $countdownInfo = [
                'type' => 'ongoing',
                'message' => "Kompetisi berakhir dalam {$daysLeft} hari",
                'days' => $daysLeft
            ];
        } else {
            // Kompetisi sudah selesai
            $countdownInfo = [
                'type' => 'ended',
                'message' => "Kompetisi telah selesai",
                'days' => 0
            ];
        }

        // Cek status pendaftaran
        $registrationStatus = null;
        if ($now < $competition->registration_start) {
            $registrationStatus = [
                'status' => 'upcoming',
                'message' => 'Pendaftaran akan dibuka',
                'color' => 'yellow'
            ];
        } elseif ($now >= $competition->registration_start && $now <= $competition->registration_end) {
            $registrationStatus = [
                'status' => 'open',
                'message' => 'Pendaftaran dibuka',
                'color' => 'green'
            ];
        } else {
            $registrationStatus = [
                'status' => 'closed',
                'message' => 'Pendaftaran ditutup',
                'color' => 'red'
            ];
        }

        // Statistik peserta
        $stats = $competition->getParticipantStats();
        
        // Cek apakah masih ada slot tersedia
        $hasAvailableSlots = true;
        if ($competition->max_participants) {
            $hasAvailableSlots = $stats['approved'] < $competition->max_participants;
        }

        // Related competitions (same category)
        $relatedCompetitions = Competition::where('category_id', $competition->category_id)
            ->where('id', '!=', $competition->id)
            ->where('status', 'approved')
            ->where('competition_start', '>', now())
            ->with('category', 'mitra')
            ->withCount('registrations')
            ->limit(3)
            ->get();

        return view('competitions.show', compact(
            'competition',
            'isRegistered',
            'userRegistration',
            'countdownInfo',
            'registrationStatus',
            'stats',
            'hasAvailableSlots',
            'relatedCompetitions'
        ));
    }

    public function byCategory($categorySlug)
    {
        $category = Category::where('slug', $categorySlug)->firstOrFail();
        
        $competitions = Competition::where('category_id', $category->id)
            ->where('status', 'approved')
            ->with('category', 'mitra')
            ->withCount('registrations')
            ->latest()
            ->paginate(12);

        $categories = Category::where('is_active', true)->get();

        return view('competitions.index', compact('competitions', 'categories', 'category'));
    }
}