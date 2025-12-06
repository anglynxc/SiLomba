<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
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
            
        // Hitung statistik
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
}