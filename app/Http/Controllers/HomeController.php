<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
                $featuredCompetitions = Competition::where('status', 'approved')
            ->where('registration_end', '>=', now())
            ->with('category', 'mitra')
            ->orderBy('views', 'desc')
            ->take(6)
            ->get();

        $categories = Category::all();

        return view('home', compact('featuredCompetitions', 'categories'));
    }
}