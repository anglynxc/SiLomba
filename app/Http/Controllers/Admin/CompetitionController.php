<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use Illuminate\Http\Request;

class CompetitionController extends Controller
{
    public function index(Request $request)
    {
        $query = Competition::with('category', 'mitra');

        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->has('category') && $request->category != 'all') {
            $query->where('category_id', $request->category);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%')
                  ->orWhereHas('mitra', function($q) use ($search) {
                      $q->where('name', 'like', '%' . $search . '%')
                        ->orWhere('organization', 'like', '%' . $search . '%');
                  });
            });
        }

        $competitions = $query->latest()->paginate(15);
        
        // PERBAIKAN: Gunakan where() instead of scope yang tidak ada
        $stats = [
            'total' => Competition::count(),
            'pending' => Competition::where('status', 'pending')->count(),
            'approved' => Competition::where('status', 'approved')->count(),
            'rejected' => Competition::where('status', 'rejected')->count(),
            'active' => Competition::where('status', 'active')->count(),
        ];

        return view('admin.competitions.index', compact('competitions', 'stats'));
    }

  public function show($id)
    {
        $competition = Competition::with([
            'category', 
            'mitra', 
            'registrations.user',
            'galleries'
        ])->findOrFail($id);

        // BUAT STATISTIK MANUAL - ganti getParticipantStats()
        $totalRegistrations = $competition->registrations()->count();
        $approvedRegistrations = $competition->registrations()->where('status', 'approved')->count();
        $pendingRegistrations = $competition->registrations()->where('status', 'pending')->count();
        $rejectedRegistrations = $competition->registrations()->where('status', 'rejected')->count();
        
        $availableSlots = $competition->max_participants ? $competition->max_participants - $approvedRegistrations : null;
        $isFull = $competition->max_participants ? $approvedRegistrations >= $competition->max_participants : false;

        $participantStats = [
            'total' => $totalRegistrations,
            'approved' => $approvedRegistrations,
            'pending' => $pendingRegistrations,
            'rejected' => $rejectedRegistrations,
            'available_slots' => $availableSlots,
            'is_full' => $isFull
        ];

        return view('admin.competitions.show', compact('competition', 'participantStats'));
    }

    public function approve($id)
    {
        $competition = Competition::findOrFail($id);

        // VALIDASI MANUAL - ganti method approve()
        if ($competition->status !== 'pending') {
            return back()->with('error', 'Hanya lomba dengan status pending yang bisa di-approve!');
        }

        if ($competition->registration_end < now()) {
            return back()->with('error', 'Tidak bisa approve lomba yang masa registrasinya sudah berakhir!');
        }

        // UPDATE MANUAL
        $competition->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => auth()->id(),
            'rejected_at' => null,
            'rejected_by' => null,
            'rejection_reason' => null
        ]);

        return back()->with('success', 'Lomba berhasil disetujui!');
    }

    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'nullable|string|max:500'
        ]);

        $competition = Competition::findOrFail($id);

        // VALIDASI MANUAL - ganti method reject()
        if ($competition->status !== 'pending') {
            return back()->with('error', 'Hanya lomba dengan status pending yang bisa di-reject!');
        }

        // UPDATE MANUAL
        $competition->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'rejected_by' => auth()->id(),
            'rejection_reason' => $request->rejection_reason,
            'approved_at' => null,
            'approved_by' => null
        ]);

        return back()->with('success', 'Lomba berhasil ditolak!');
    }

    public function destroy($id)
    {
        $competition = Competition::findOrFail($id);

        // VALIDASI MANUAL - ganti can_be_deleted_by_admin
        if ($competition->registrations()->count() > 0) {
            return back()->with('error', 'Tidak bisa menghapus lomba yang sudah memiliki peserta!');
        }

        $competition->delete();

        return back()->with('success', 'Lomba berhasil dihapus!');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,completed'
        ]);

        $competition = Competition::findOrFail($id);
        $success = false;

        // LOGIC MANUAL - ganti markAsActive() dan markAsCompleted()
        if ($request->status === 'active' && $competition->status === 'approved' && $competition->competition_start <= now()) {
            $competition->update(['status' => 'active']);
            $success = true;
        } elseif ($request->status === 'completed' && $competition->status === 'active' && $competition->competition_end <= now()) {
            $competition->update(['status' => 'completed']);
            $success = true;
        }

        if ($success) {
            return back()->with('success', 'Status lomba berhasil diupdate!');
        }

        return back()->with('error', 'Tidak bisa mengupdate status lomba. Pastikan kondisi sudah memenuhi.');
    }

}