<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\MitraRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{
    /**
     * Menampilkan semua user (halaman Kelola User)
     */
    public function index(Request $request)
    {
        $query = User::withCount(['competitions', 'registrations']);
        
        // Filter berdasarkan role
        if ($request->has('role') && $request->role != 'all') {
            $query->where('role', $request->role);
        }
        
        // Filter berdasarkan search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        $users = $query->latest()->paginate(15);
        
        return view('admin.users.index', compact('users'));
    }

    /**
     * Menampilkan halaman khusus untuk review mitra requests
     */
    public function pendingMitraRequests(Request $request)
    {
        // Query khusus untuk mitra requests pending
        $query = User::whereHas('mitraRequest', function($query) {
            $query->where('status', 'pending');
        })->with('mitraRequest');
        
        // Filter search (jika ada)
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('mitraRequest', function($q2) use ($search) {
                      $q2->where('organization_name', 'like', "%{$search}%");
                  });
            });
        }
        
        $users = $query->latest()->paginate(10);
        $pendingCount = MitraRequest::where('status', 'pending')->count();
        
        return view('admin.mitra-requests.index', compact('users', 'pendingCount'));
    }

    /**
     * Approve mitra request (dari halaman review mitra)
     */
    public function approveMitraRequest($id)
    {
        $user = User::findOrFail($id);
        
        // Update user role
        $user->update([
            'role' => 'mitra',
            'organization' => $user->mitraRequest->organization_name ?? 'Organization'
        ]);

        // Update mitra request status
        if ($user->mitraRequest) {
            $user->mitraRequest->update([
                'status' => 'approved',
                'processed_by' => auth()->id(),
                'processed_at' => now()
            ]);
        }

        return redirect()->route('admin.mitra-requests.pending')
            ->with('success', 'User ' . $user->name . ' berhasil diupgrade menjadi mitra!');
    }

    /**
     * Reject mitra request (dari halaman review mitra)
     */
    public function rejectMitraRequest($id)
    {
        $user = User::findOrFail($id);
        
        // Update mitra request status
        if ($user->mitraRequest) {
            $user->mitraRequest->update([
                'status' => 'rejected',
                'processed_by' => auth()->id(),
                'processed_at' => now()
            ]);
        }

        return redirect()->route('admin.mitra-requests.pending')
            ->with('success', 'Permintaan mitra dari ' . $user->name . ' telah ditolak!');
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:admin,mitra,user',
            'phone' => 'required|string|max:15',
            'organization' => 'required_if:role,mitra',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
            'organization' => $request->organization,
            'is_verified' => true,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil dibuat!');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $user = User::findOrFail($id);
        $currentUser = auth()->user();

        // CEK: Admin gabisa edit admin lain
        if ($user->role === 'admin' && $user->id !== $currentUser->id) {
            return back()->with('error', 'Anda tidak dapat mengedit admin lain!');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'role' => 'required|in:admin,mitra,user',
            'phone' => 'required|string|max:15',
            'organization' => 'required_if:role,mitra|nullable|string|max:255',
            'is_verified' => 'boolean',
        ]);

        // CEK: Gabisa ubah role admin lain jadi non-admin
        if ($user->role === 'admin' && $request->role !== 'admin' && $user->id !== $currentUser->id) {
            return back()->with('error', 'Anda tidak dapat mengubah role admin lain!');
        }

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'phone' => $request->phone,
            'is_verified' => $request->is_verified ?? false,
        ];

        if ($request->role === 'mitra') {
            $updateData['organization'] = $request->organization;
        } else {
            $updateData['organization'] = null;
        }

        $user->update($updateData);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diupdate!');
    }

    /**
     * Upgrade user biasa menjadi mitra (dari halaman Kelola User - users.index)
     */
    public function upgradeToMitra($id)
    {
        $user = User::findOrFail($id);
        
        // Update user role
        $user->update([
            'role' => 'mitra',
            'organization' => $user->name . ' Organization'
        ]);

        return back()->with('success', 'User ' . $user->name . ' berhasil diupgrade menjadi mitra!');
    }

    /**
     * Downgrade mitra menjadi user biasa (dari halaman Kelola User - users.index)
     */
    public function downgradeToUser($id)
    {
        $user = User::findOrFail($id);
        
        // Update user role
        $user->update([
            'role' => 'user',
            'organization' => null
        ]);

        return back()->with('success', 'Mitra ' . $user->name . ' berhasil didowngrade menjadi user biasa!');
    }

    public function makeAdmin($id): RedirectResponse
    {
        $user = User::findOrFail($id);
        
        // CEK: Gabisa jadikan admin jika sudah admin
        if ($user->role === 'admin') {
            return back()->with('error', 'User sudah menjadi admin!');
        }

        $user->update([
            'role' => 'admin',
            'is_verified' => true
        ]);

        return back()->with('success', 'User ' . $user->name . ' berhasil dijadikan Admin!');
    }

    public function removeAdmin($id): RedirectResponse
    {
        $user = User::findOrFail($id);
        $currentUser = auth()->user();
        
        // CEK: Gabisa remove admin diri sendiri
        if ($user->id === $currentUser->id) {
            return back()->with('error', 'Tidak bisa menghapus role admin sendiri!');
        }

        // CEK: Pastikan yang di-remove memang admin
        if ($user->role !== 'admin') {
            return back()->with('error', 'User ini bukan admin!');
        }
        
        $user->update([
            'role' => 'user',
            'organization' => null
        ]);

        return back()->with('success', 'Admin ' . $user->name . ' berhasil diturunkan menjadi User!');
    }

    public function destroy($id): RedirectResponse
    {
        $userToDelete = User::findOrFail($id);
        $currentUser = auth()->user();

        // 1. CEK: Gabisa hapus diri sendiri
        if ($userToDelete->id === $currentUser->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri!');
        }

        // 2. CEK: Admin gabisa hapus admin lain
        if ($userToDelete->role === 'admin') {
            return back()->with('error', 'Anda tidak dapat menghapus admin!');
        }

        // 3. CEK: Jika mitra punya lomba
        if ($userToDelete->role === 'mitra' && $userToDelete->competitions()->exists()) {
            return back()->with('error', 'Tidak dapat menghapus mitra yang memiliki lomba!');
        }

        // 4. CEK: Jika user punya riwayat pendaftaran
        if ($userToDelete->registrations()->exists()) {
            return back()->with('error', 'Tidak dapat menghapus user yang memiliki riwayat pendaftaran!');
        }

        $userToDelete->delete();

        return back()->with('success', 'User ' . $userToDelete->name . ' berhasil dihapus!');
    }
}