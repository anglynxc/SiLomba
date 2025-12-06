<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Category;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CompetitionController extends Controller
{
    public function index(Request $request)
    {
        $query = Competition::with(['mitra', 'category']);
        
        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        
        // Filter by category
        if ($request->has('category') && $request->category !== 'all') {
            $query->where('category_id', $request->category);
        }
        
        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('mitra', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%")
                        ->orWhere('organization', 'like', "%{$search}%");
                  });
            });
        }
        
        $competitions = $query->latest()->paginate(20);
        
        // Statistics
        $stats = [
            'total' => Competition::count(),
            'pending' => Competition::where('status', 'pending')->count(),
            'approved' => Competition::where('status', 'approved')->count(),
            'rejected' => Competition::where('status', 'rejected')->count(),
            'active' => Competition::where('status', 'active')->count(),
            'completed' => Competition::where('status', 'completed')->count(),
        ];
        
        $categories = Category::all();
        
        return view('admin.competitions.index', compact('competitions', 'stats', 'categories'));
    }
    
    public function show($id)
    {
        $competition = Competition::with(['mitra', 'category', 'registrations.user'])
            ->findOrFail($id);
            
        $participantStats = $competition->getParticipantStats();
        
        return view('admin.competitions.show', compact('competition', 'participantStats'));
    }
    
    public function approve($id)
    {
        $competition = Competition::findOrFail($id);
        
        if ($competition->status !== 'pending') {
            return back()->with('error', 'Lomba tidak dalam status pending.');
        }
        
        DB::beginTransaction();
        try {
            $competition->update([
                'status' => 'approved',
                'approved_at' => now(),
                'approved_by' => auth()->id(),
                'rejected_at' => null,
                'rejected_by' => null,
                'rejection_reason' => null,
            ]);
            
            DB::commit();
            
            return back()->with('success', 'Lomba berhasil disetujui.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menyetujui lomba: ' . $e->getMessage());
        }
    }
    
    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'nullable|string|max:1000',
        ]);
        
        $competition = Competition::findOrFail($id);
        
        if ($competition->status !== 'pending') {
            return back()->with('error', 'Lomba tidak dalam status pending.');
        }
        
        DB::beginTransaction();
        try {
            $competition->update([
                'status' => 'rejected',
                'rejected_at' => now(),
                'rejected_by' => auth()->id(),
                'rejection_reason' => $request->rejection_reason,
                'approved_at' => null,
                'approved_by' => null,
            ]);
            
            DB::commit();
            
            return back()->with('success', 'Lomba berhasil ditolak.');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menolak lomba: ' . $e->getMessage());
        }
    }
    
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,completed',
        ]);
        
        $competition = Competition::findOrFail($id);
        
        if ($request->status === 'active' && $competition->status !== 'approved') {
            return back()->with('error', 'Hanya lomba yang sudah approved bisa diaktifkan.');
        }
        
        if ($request->status === 'completed' && $competition->status !== 'active') {
            return back()->with('error', 'Hanya lomba yang aktif bisa diselesaikan.');
        }
        
        $competition->update(['status' => $request->status]);
        
        return back()->with('success', 'Status lomba berhasil diubah.');
    }
    
    public function destroy($id)
    {
        $competition = Competition::findOrFail($id);
        
        // Cek apakah ada pendaftaran
        if ($competition->registrations()->exists()) {
            return back()->with('error', 'Tidak dapat menghapus lomba yang sudah memiliki pendaftaran.');
        }
        
        DB::beginTransaction();
        try {
            // Hapus galleries jika ada
            if ($competition->galleries()->exists()) {
                $competition->galleries()->delete();
            }
            
            $competition->delete();
            
            DB::commit();
            
            return redirect()->route('admin.competitions.index')
                ->with('success', 'Lomba berhasil dihapus.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus lomba: ' . $e->getMessage());
        }
    }
    
    public function participantManagement($id)
    {
        $competition = Competition::findOrFail($id);
        
        $registrations = Registration::where('competition_id', $id)
            ->with('user')
            ->latest()
            ->paginate(20);
            
        return view('admin.competitions.participants', compact('competition', 'registrations'));
    }
    
    public function updateParticipantStatus(Request $request, $competitionId, $registrationId)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);
        
        $registration = Registration::where('competition_id', $competitionId)
            ->where('id', $registrationId)
            ->firstOrFail();
            
        $registration->update(['status' => $request->status]);
        
        return back()->with('success', 'Status peserta berhasil diubah.');
    }
}