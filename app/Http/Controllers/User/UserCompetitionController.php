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
        
        $competitions = Competition::where('status', 'approved')
            ->where('registration_end', '>=', $now)
            ->where('registration_start', '<=', $now)
            ->with(['category', 'mitra'])
            ->latest()
            ->paginate(12);
        
        $upcomingCompetitions = Competition::where('status', 'approved')
            ->where('registration_start', '>', $now)
            ->with('category')
            ->orderBy('registration_start', 'asc')
            ->limit(5)
            ->get();
        
        $popularCompetitions = Competition::where('status', 'approved')
            ->where('registration_end', '>=', $now)
            ->withCount('registrations')
            ->orderBy('views', 'desc')
            ->orderBy('registrations_count', 'desc')
            ->limit(5)
            ->get();
        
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
        
        $competition->increment('views');
        
        $userRegistration = null;
        $isRegistered = false;
        
        if (auth()->check()) {
            $userRegistration = Registration::where('user_id', auth()->id())
                ->where('competition_id', $id)
                ->first();
            $isRegistered = $userRegistration ? true : false;
        }
        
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
        
        $now = Carbon::now();
        $registrationStatus = $this->getRegistrationStatus($competition, $now);
        
        $canRegister = $this->canRegister($competition, $userRegistration, $now);
        $hasAvailableSlots = $this->hasAvailableSlots($competition, $approvedCount);
        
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
        if ($competition->registration_start && $now->lessThan($competition->registration_start)) {
            return [
                'status' => 'upcoming',
                'message' => 'Pendaftaran akan segera dibuka',
                'color' => 'blue'
            ];
        }
        
        if ($competition->registration_end && $now->greaterThan($competition->registration_end)) {
            return [
                'status' => 'closed',
                'message' => 'Pendaftaran telah ditutup',
                'color' => 'gray'
            ];
        }
        
        return [
            'status' => 'open',
            'message' => 'Pendaftaran sedang dibuka',
            'color' => 'green'
        ];
    }
    
    private function canRegister($competition, $userRegistration, $now)
    {
        if ($userRegistration) {
            return false;
        }
        
        if ($competition->status !== 'approved') {
            return false;
        }
        
        if ($competition->registration_end && $now->greaterThan($competition->registration_end)) {
            return false;
        }
        
        if ($competition->registration_start && $now->lessThan($competition->registration_start)) {
            return false;
        }
        
        return true;
    }
    
    private function hasAvailableSlots($competition, $approvedCount)
    {
        if (!$competition->max_participants) {
            return true;
        }
        
        return $approvedCount < $competition->max_participants;
    }
}