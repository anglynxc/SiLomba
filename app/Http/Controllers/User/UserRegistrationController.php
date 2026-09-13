<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserRegistrationController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $registrations = $user->registrations()
            ->with(['competition.category', 'competition.mitra'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        $approvedCount = $user->registrations()->where('status', 'approved')->count();
        $pendingCount = $user->registrations()->where('status', 'pending')->count();
        $rejectedCount = $user->registrations()->where('status', 'rejected')->count();
        
        return view('user.registrations.index', compact(
            'registrations',
            'approvedCount',
            'pendingCount',
            'rejectedCount'
        ));
    }
    
    public function show($id)
    {
        $user = Auth::user();
        
        $registration = Registration::where('user_id', $user->id)
            ->with([
                'competition.category', 
                'competition.mitra',
                'competition' => function($query) {
                    $query->withCount('registrations');
                }
            ])
            ->findOrFail($id);
        
        $competition = $registration->competition;
        
        $stats = $competition->getParticipantStats();
        $stats['is_full'] = $competition->max_participants && 
                           $stats['approved'] >= $competition->max_participants;
        
        $hasAvailableSlots = true;
        if ($competition->max_participants) {
            $hasAvailableSlots = $stats['approved'] < $competition->max_participants;
        }
        
        $registrationStatus = $this->getRegistrationStatus($competition);
        
        $relatedCompetitions = $this->getRelatedCompetitions($competition);
        
        return view('user.registrations.show', compact(
            'registration',
            'competition',
            'stats',
            'hasAvailableSlots',
            'registrationStatus',
            'relatedCompetitions'
        ));
    }
    
    private function getRegistrationStatus($competition)
    {
        $now = now();
        
        if ($competition->registration_start && $now->lessThan($competition->registration_start)) {
            return [
                'status' => 'upcoming',
                'message' => 'Pendaftaran akan dibuka',
                'color' => 'yellow'
            ];
        } elseif ($competition->registration_start && $now->greaterThan($competition->registration_end)) {
            return [
                'status' => 'closed',
                'message' => 'Pendaftaran ditutup',
                'color' => 'red'
            ];
        } else {
            return [
                'status' => 'open',
                'message' => 'Pendaftaran dibuka',
                'color' => 'green'
            ];
        }
    }
    
    private function getRelatedCompetitions($competition)
    {
        return \App\Models\Competition::where('category_id', $competition->category_id)
            ->where('id', '!=', $competition->id)
            ->where('status', 'approved')
            ->where('competition_start', '>', now())
            ->with('category', 'mitra')
            ->withCount('registrations')
            ->limit(3)
            ->get();
    }
}