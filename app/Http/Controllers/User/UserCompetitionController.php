<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Registration;
use Illuminate\Http\Request;
use Carbon\Carbon;

class UserCompetitionController extends Controller
{
    public function index()
    {
        $now = Carbon::now();
        
        // Get competitions dengan status approved dan masih buka pendaftaran
        $competitions = Competition::where('status', 'approved')
            ->where('registration_end', '>=', $now)
            ->where('registration_start', '<=', $now)
            ->with(['category', 'mitra'])
            ->latest()
            ->paginate(12);
        
        // Juga tampilkan competitions yang upcoming
        $upcomingCompetitions = Competition::where('status', 'approved')
            ->where('registration_start', '>', $now)
            ->with('category')
            ->orderBy('registration_start', 'asc')
            ->limit(5)
            ->get();
        
        // Get popular competitions (berdasarkan views/registrations)
        $popularCompetitions = Competition::where('status', 'approved')
            ->where('registration_end', '>=', $now)
            ->withCount('registrations')
            ->orderBy('views', 'desc')
            ->orderBy('registrations_count', 'desc')
            ->limit(5)
            ->get();
        
        // Get user's registered competitions
        $userRegistrations = [];
        if (auth()->check()) {
            $userRegistrations = Registration::where('user_id', auth()->id())
                ->with('competition')
                ->get()
                ->pluck('competition_id')
                ->toArray();
        }
        
        return view('user.competitions.index', compact(
            'competitions',
            'upcomingCompetitions',
            'popularCompetitions',
            'userRegistrations'
        ));
    }

    public function show($id)
    {
        $competition = Competition::where('status', 'approved')
            ->with(['category', 'mitra', 'registrations' => function($query) {
                $query->where('status', 'approved');
            }])
            ->findOrFail($id);
        
        // Hitung views (opsional)
        $competition->increment('views');
        
        // Cek apakah user sudah mendaftar
        $userRegistration = null;
        $isRegistered = false;
        
        if (auth()->check()) {
            $userRegistration = Registration::where('user_id', auth()->id())
                ->where('competition_id', $id)
                ->first();
            $isRegistered = $userRegistration ? true : false;
        }
        
        // Hitung stats peserta
        $approvedCount = $competition->registrations->where('status', 'approved')->count();
        $pendingCount = $competition->registrations->where('status', 'pending')->count();
        $rejectedCount = $competition->registrations->where('status', 'rejected')->count();
        
        $stats = [
            'total_registrations' => $competition->registrations->count(),
            'approved' => $approvedCount,
            'pending' => $pendingCount,
            'rejected' => $rejectedCount,
            'is_full' => $competition->max_participants && $approvedCount >= $competition->max_participants,
            'available_slots' => $competition->max_participants ? 
                                max(0, $competition->max_participants - $approvedCount) : 
                                null,
            'registration_percentage' => $competition->max_participants ? 
                                       min(100, ($approvedCount / $competition->max_participants) * 100) : 
                                       0,
        ];
        
        // Tentukan status pendaftaran
        $now = Carbon::now();
        $registrationStatus = $this->getRegistrationStatus($competition, $now);
        
        // Cek apakah masih bisa daftar
        $canRegister = $this->canRegister($competition, $userRegistration, $now);
        $hasAvailableSlots = $this->hasAvailableSlots($competition, $approvedCount);
        
        // Related competitions
        $relatedCompetitions = Competition::where('status', 'approved')
            ->where('category_id', $competition->category_id)
            ->where('id', '!=', $competition->id)
            ->where('registration_end', '>=', $now)
            ->inRandomOrder()
            ->limit(3)
            ->get();
        
        return view('user.competitions.show', compact(
            'competition', 
            'userRegistration', 
            'isRegistered',
            'stats', 
            'registrationStatus',
            'canRegister',
            'hasAvailableSlots',
            'relatedCompetitions'
        ));
    }
    
    private function getRegistrationStatus($competition, $now)
    {
        // Jika belum mulai pendaftaran
        if ($competition->registration_start && $now->lessThan($competition->registration_start)) {
            return [
                'status' => 'upcoming',
                'message' => 'Pendaftaran akan segera dibuka',
                'color' => 'blue'
            ];
        }
        
        // Jika sudah melewati deadline pendaftaran
        if ($competition->registration_end && $now->greaterThan($competition->registration_end)) {
            return [
                'status' => 'closed',
                'message' => 'Pendaftaran telah ditutup',
                'color' => 'gray'
            ];
        }
        
        // Jika sedang dalam masa pendaftaran
        return [
            'status' => 'open',
            'message' => 'Pendaftaran sedang dibuka',
            'color' => 'green'
        ];
    }
    
    private function canRegister($competition, $userRegistration, $now)
    {
        // Jika sudah ada registration
        if ($userRegistration) {
            return false;
        }
        
        // Jika status bukan approved
        if ($competition->status !== 'approved') {
            return false;
        }
        
        // Jika melewati deadline pendaftaran
        if ($competition->registration_end && $now->greaterThan($competition->registration_end)) {
            return false;
        }
        
        // Jika belum mulai pendaftaran
        if ($competition->registration_start && $now->lessThan($competition->registration_start)) {
            return false;
        }
        
        return true;
    }
    
    private function hasAvailableSlots($competition, $approvedCount)
    {
        // Jika tidak ada batasan peserta
        if (!$competition->max_participants) {
            return true;
        }
        
        // Jika masih ada slot tersedia
        return $approvedCount < $competition->max_participants;
    }
}