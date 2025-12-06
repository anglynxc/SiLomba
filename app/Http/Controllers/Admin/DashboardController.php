<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Competition;
use App\Models\Registration;
use App\Models\Category;
use App\Models\MitraRequest; 
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'totalUsers' => User::count(),
            'totalMitra' => User::where('role', 'mitra')->count(),
            'totalCompetitions' => Competition::count(),
            'totalRegistrations' => Registration::count(),
            'pendingMitraRequests' => MitraRequest::where('status', 'pending')->count(),
            'todayUsers' => User::whereDate('created_at', today())->count(), // User hari ini
        ];

        $competitionStatus = [
            'approved' => Competition::where('status', 'approved')->count(),
            'pending' => Competition::where('status', 'pending')->count(),
            'rejected' => Competition::where('status', 'rejected')->count(),
            'draft' => Competition::where('status', 'draft')->count(),
            'active' => Competition::where('status', 'active')->count(),
            'completed' => Competition::where('status', 'completed')->count(),
        ];

        $registrationStats = $this->getRegistrationStats();
        $userGrowth = $this->getUserGrowth(); // Ini akan return user baru per hari

        $recentCompetitions = Competition::with('mitra')
            ->latest()
            ->limit(5)
            ->get();

        $recentUsers = User::latest()
            ->limit(5)
            ->get();

        $recentMitraRequests = MitraRequest::with('user') 
            ->where('status', 'pending')
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'stats',
            'competitionStatus',
            'registrationStats',
            'userGrowth',
            'recentCompetitions',
            'recentUsers',
            'recentMitraRequests'
        ));
    }

    private function getRegistrationStats()
    {
        $labels = [];
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $labels[] = $date->format('M j');
            $data[] = Registration::whereDate('created_at', $date)->count();
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }

    private function getUserGrowth()
    {
        $labels = [];
        $data = [];

        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dailyUsers = User::whereDate('created_at', $date)->count();
            
            $labels[] = $date->format('M j');
            $data[] = $dailyUsers; // <- INI USER BARU PER HARI, BUKAN KUMULATIF
        }

        return [
            'labels' => $labels,
            'data' => $data
        ];
    }
}