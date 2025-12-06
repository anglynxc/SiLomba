<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Competition;
use App\Models\User;
use App\Models\Registration;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Featured Competitions for Homepage Slider
        $featuredCompetitions = Competition::with(['category', 'mitra'])
            ->where('status', 'approved')
            ->where('featured_in_homepage', true)
            ->where(function($query) {
                // Pastikan ada gambar untuk ditampilkan
                $query->whereNotNull('vertical_poster')
                      ->orWhereNotNull('slider_images')
                      ->orWhereNotNull('poster');
            })
            ->where('competition_start', '>', now()) // Hanya lomba yang akan datang
            ->orderBy('slider_order', 'asc')
            ->orderBy('views', 'desc')
            ->limit(10)
            ->get();
        
        // Siapkan data untuk slider
        $sliderData = [];
        foreach ($featuredCompetitions as $competition) {
            // Ambil semua gambar yang tersedia untuk slider
            $images = $this->getCompetitionSliderImages($competition);
            
            foreach ($images as $imageUrl) {
                $sliderData[] = [
                    'image_url' => $imageUrl,
                    'competition_id' => $competition->id,
                    'competition_title' => $competition->title,
                    'competition_url' => route('public.competitions.show', $competition->slug ?? $competition->id),
                    'category_name' => $competition->category->name ?? 'Umum',
                    'is_free' => $competition->fee == 0,
                    'formatted_fee' => $competition->formatted_fee,
                    'location' => $competition->location,
                    'registration_status' => $competition->registration_status,
                ];
            }
            
            // Batasi maksimal 3 gambar per kompetisi untuk slider
            if (count($sliderData) >= 15) {
                break;
            }
        }
        
        // Jika tidak ada data slider, buat default
        if (empty($sliderData)) {
            $sliderData = $this->getDefaultSliderImages();
        }

        // 2. Popular Categories
        $popularCategories = Category::withCount(['competitions' => function($query) {
                $query->where('status', 'approved');
            }])
            ->where('is_active', true)
            ->having('competitions_count', '>', 0)
            ->orderBy('competitions_count', 'desc')
            ->limit(8)
            ->get();

        // Fallback jika tidak ada kategori dengan lomba
        if ($popularCategories->isEmpty()) {
            $popularCategories = Category::where('is_active', true)
                ->inRandomOrder()
                ->limit(8)
                ->get();
        }

        // 3. Popular Competitions
        $popularCompetitions = Competition::with(['category', 'mitra'])
            ->withCount('registrations')
            ->where('status', 'approved')
            ->where('registration_end', '>=', now()) // Hanya yang masih buka pendaftaran
            ->orderBy('views', 'desc')
            ->orderBy('registrations_count', 'desc')
            ->limit(6)
            ->get();

        // Fallback jika data sedikit
        if ($popularCompetitions->count() < 3) {
            $popularCompetitions = Competition::with(['category', 'mitra'])
                ->withCount('registrations')
                ->where('status', 'approved')
                ->inRandomOrder()
                ->limit(6)
                ->get();
        }

        // 4. Statistics
        $totalCompetitions = Competition::where('status', 'approved')->count();
        $totalParticipants = Registration::where('status', 'approved')->count();
        $totalCategories = Category::where('is_active', true)->count();
        $totalMitra = User::where('role', 'mitra')->count();

        return view('home', compact(
            'sliderData',
            'featuredCompetitions',
            'popularCategories',
            'popularCompetitions',
            'totalCompetitions',
            'totalParticipants',
            'totalCategories',
            'totalMitra'
        ));
    }
    
    /**
     * Get all available images from a competition for slider
     */
    private function getCompetitionSliderImages($competition)
    {
        $images = [];
        
        // Prioritas 1: Slider images (bisa banyak)
        if ($competition->hasSliderImages()) {
            $images = $competition->slider_images_urls;
        }
        // Prioritas 2: Vertical poster
        elseif ($competition->hasVerticalPoster()) {
            $images = [$competition->vertical_poster_url];
        }
        // Prioritas 3: Regular poster
        elseif ($competition->poster) {
            $images = [$competition->image_url];
        }
        
        return $images;
    }
    
    /**
     * Get default slider images if no competitions available
     */
    private function getDefaultSliderImages()
    {
        return [
            [
                'image_url' => asset('images/slider/default1.jpg'),
                'competition_title' => 'Lomba Programming Nasional 2024',
                'competition_url' => route('public.competitions.index'),
                'category_name' => 'Programming',
                'is_free' => false,
                'formatted_fee' => 'Rp 100.000',
                'location' => 'Online',
                'registration_status' => 'open',
            ],
            [
                'image_url' => asset('images/slider/default2.jpg'),
                'competition_title' => 'Kompetisi Desain UI/UX',
                'competition_url' => route('public.competitions.index'),
                'category_name' => 'Desain',
                'is_free' => true,
                'formatted_fee' => 'Gratis',
                'location' => 'Jakarta',
                'registration_status' => 'open',
            ],
            [
                'image_url' => asset('images/slider/default3.jpg'),
                'competition_title' => 'Business Plan Competition',
                'competition_url' => route('public.competitions.index'),
                'category_name' => 'Business',
                'is_free' => false,
                'formatted_fee' => 'Rp 50.000',
                'location' => 'Hybrid',
                'registration_status' => 'upcoming',
            ],
        ];
    }
}