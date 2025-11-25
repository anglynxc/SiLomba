<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class CompetitionController extends Controller
{
    public function index()
    {
        $competitions = Competition::where('mitra_id', auth()->id())
            ->with('category')
            ->latest()
            ->get();

        return view('mitra.competitions.index', compact('competitions'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('mitra.competitions.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string|min:100',
            'requirements' => 'required|string|min:50',
            'benefits' => 'required|string|min:50',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'registration_start' => 'required|date|after_or_equal:today',
            'registration_end' => 'required|date|after:registration_start',
            'competition_start' => 'nullable|date|after_or_equal:registration_start',
            'competition_end' => 'nullable|date|after:competition_start',
            'type' => 'required|in:online,offline,hybrid',
            'location' => 'required_if:type,offline,hybrid',
            'website' => 'nullable|url',
            'fee' => 'required|numeric|min:0',
            'max_participants' => 'nullable|integer|min:1',
          
        ]);

        // Generate unique slug
        $slug = $this->generateUniqueSlug($request->title);

        DB::beginTransaction();
        try {
            $posterUrl = null;
            if ($request->hasFile('poster')) {
                $posterUrl = $this->uploadToCloudinary($request->file('poster'), 'silomba/competitions');
            }

            Competition::create([
                'mitra_id' => auth()->id(),
                'category_id' => $request->category_id,
                'title' => $request->title,
                'slug' => $slug,
                'description' => $request->description,
                'requirements' => $request->requirements,
                'benefits' => $request->benefits,
                'poster' => $posterUrl,
                'registration_start' => $request->registration_start,
                'registration_end' => $request->registration_end,
                'competition_start' => $request->competition_start,
                'competition_end' => $request->competition_end,
                'type' => $request->type,
                'location' => $request->location,
                'website' => $request->website,
                'fee' => $request->fee,
                'max_participants' => $request->max_participants,
                'status' => 'pending',
                // 'payment_method' => $request->payment_method,
                // 'payment_account_name' => $request->payment_account_name,
                // 'payment_account_number' => $request->payment_account_number,
                // 'organizer_phone' => $request->organizer_phone,
                // 'payment_instructions' => $request->payment_instructions,
            ]);

            DB::commit();

            return redirect()->route('mitra.competitions.index')
                ->with('success', 'Lomba berhasil dibuat! Menunggu approval admin.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal membuat lomba: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $competition = Competition::where('mitra_id', auth()->id())->findOrFail($id);
        
        // Prevent editing if competition is active/completed
        if (in_array($competition->status, ['active', 'completed'])) {
            return back()->with('error', 'Tidak dapat mengedit lomba yang sedang aktif atau sudah selesai.');
        }

        $categories = Category::where('is_active', true)->get();
        
        return view('mitra.competitions.edit', compact('competition', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $competition = Competition::where('mitra_id', auth()->id())->findOrFail($id);

        // Prevent editing if competition is active/completed
        if (in_array($competition->status, ['active', 'completed'])) {
            return back()->with('error', 'Tidak dapat mengedit lomba yang sedang aktif atau sudah selesai.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string|min:100',
            'requirements' => 'required|string|min:50',
            'benefits' => 'required|string|min:50',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'registration_start' => 'required|date',
            'registration_end' => 'required|date|after:registration_start',
            'competition_start' => 'nullable|date|after_or_equal:registration_start',
            'competition_end' => 'nullable|date|after:competition_start',
            'type' => 'required|in:online,offline,hybrid',
            'location' => 'required_if:type,offline,hybrid',
            'website' => 'nullable|url',
            'fee' => 'required|numeric|min:0',
            'max_participants' => 'nullable|integer|min:1',
            'payment_method' => 'required|in:bank,dana,gopay,ovo',
            'payment_account_name' => 'required|string|max:255',
            'payment_account_number' => 'required|string|max:255',
            'organizer_phone' => 'required|string|max:20',
            'payment_instructions' => 'nullable|string',
        ]);

        DB::beginTransaction();
        try {
            // Handle poster upload
            if ($request->hasFile('poster')) {
                $posterUrl = $this->uploadToCloudinary($request->file('poster'), 'silomba/competitions');
                $competition->poster = $posterUrl;
            }

            // Generate new slug if title changed
            $slug = $competition->slug;
            if ($competition->title !== $request->title) {
                $slug = $this->generateUniqueSlug($request->title);
            }

            // Determine status after update
            $newStatus = $competition->status;
            if ($competition->status === 'approved') {
                $newStatus = 'pending';
            }

            $competition->update([
                'category_id' => $request->category_id,
                'title' => $request->title,
                'slug' => $slug,
                'description' => $request->description,
                'requirements' => $request->requirements,
                'benefits' => $request->benefits,
                'registration_start' => $request->registration_start,
                'registration_end' => $request->registration_end,
                'competition_start' => $request->competition_start,
                'competition_end' => $request->competition_end,
                'type' => $request->type,
                'location' => $request->location,
                'website' => $request->website,
                'fee' => $request->fee,
                'max_participants' => $request->max_participants,
                'status' => $newStatus,
                'payment_method' => $request->payment_method,
                'payment_account_name' => $request->payment_account_name,
                'payment_account_number' => $request->payment_account_number,
                'organizer_phone' => $request->organizer_phone,
                'payment_instructions' => $request->payment_instructions,
            ]);

            DB::commit();

            $message = $newStatus === 'pending' 
                ? 'Lomba berhasil diupdate! Menunggu approval admin kembali.' 
                : 'Lomba berhasil diupdate!';

            return redirect()->route('mitra.competitions.index')->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal mengupdate lomba: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $competition = Competition::where('mitra_id', auth()->id())->findOrFail($id);

        // Prevent deletion if there are registrations
        if ($competition->registrations()->exists()) {
            return back()->with('error', 'Tidak dapat menghapus lomba yang sudah memiliki pendaftaran.');
        }

        $competition->delete();

        return back()->with('success', 'Lomba berhasil dihapus!');
    }

    /**
     * Generate unique slug for competition
     */
    private function generateUniqueSlug($title)
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $count = 1;

        while (Competition::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        return $slug;
    }

    /**
     * Cloudinary Upload
     */
    private function uploadToCloudinary($file, $folder = 'silomba')
    {
        try {
            $cloudinary = new \Cloudinary\Cloudinary(env('CLOUDINARY_URL'));
            
            $uploadResult = $cloudinary->uploadApi()->upload(
                $file->getRealPath(),
                [
                    'folder' => $folder,
                    'public_id' => 'comp_' . time() . '_' . uniqid(),
                    'resource_type' => 'image'
                ]
            );
            
            return $uploadResult['secure_url'];
            
        } catch (\Exception $e) {
            // Langsung throw error biar user tahu upload gagal
            throw new \Exception('Gagal upload gambar ke Cloudinary: ' . $e->getMessage());
        }
    }
}