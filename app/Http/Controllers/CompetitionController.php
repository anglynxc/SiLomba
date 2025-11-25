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
        ->where('registration_end', '>=', now())
        ->with('category', 'mitra')
        ->withCount('registrations'); // TAMBAH INI

    // ... filter category dan search yang sudah ada

    // TAMBAH FILTER STATUS
    if ($request->has('status')) {
        if ($request->status == 'open') {
            $query->where('registration_start', '<=', now())
                  ->where('registration_end', '>=', now());
        } elseif ($request->status == 'upcoming') {
            $query->where('registration_start', '>', now());
        }
    }

    $competitions = $query->latest()->paginate(12);
    $categories = Category::all();

    return view('competitions.index', compact('competitions', 'categories'));
}

  public function show($slug)
{
    $competition = Competition::where('slug', $slug)
        ->where('status', 'approved')
        ->with('category', 'mitra', 'galleries')
        ->firstOrFail();

    $competition->incrementViews();

    $isRegistered = false;
    if (auth()->check()) {
        $isRegistered = auth()->user()->registrations()
            ->where('competition_id', $competition->id)
            ->exists();
    }

    return view('competitions.show', compact('competition', 'isRegistered'));
}

    public function byCategory($categorySlug)
    {
        $category = Category::where('slug', $categorySlug)->firstOrFail();
        
        $competitions = Competition::where('category_id', $category->id)
            ->where('status', 'approved')
            ->where('registration_end', '>=', now())
            ->with('category', 'mitra')
            ->latest()
            ->paginate(12);

        $categories = Category::all();

        return view('competitions.index', compact('competitions', 'categories', 'category'));
    }

    public function filter(Request $request)
    {
        $query = Competition::where('status', 'approved')
            ->where('registration_end', '>=', now())
            ->with('category', 'mitra');

        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $competitions = $query->latest()->paginate(12);

        return response()->json($competitions);
    }
}