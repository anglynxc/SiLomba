<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use CloudinaryLabs\CloudinaryLaravel\Facades\Cloudinary;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    /**
     * Menampilkan daftar kategori dengan fitur pencarian
     */
    public function index(Request $request)
    {
        // Query dasar dengan count kompetisi
        $query = Category::withCount('competitions')->latest();
        
        // Fitur pencarian
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        // Pagination
        $categories = $query->paginate(10);
        
        // Total kompetisi
        $totalCompetitions = \App\Models\Competition::count();
        
        // Kategori paling populer (dengan lomba terbanyak)
        $mostPopularCategory = Category::withCount('competitions')
            ->having('competitions_count', '>', 0)
            ->orderBy('competitions_count', 'desc')
            ->first();
        
        $mostPopularCategoryName = $mostPopularCategory ? $mostPopularCategory->name : '-';

        return view('admin.categories.index', compact(
            'categories', 
            'totalCompetitions', 
            'mostPopularCategoryName'
        ));
    }

    /**
     * Menampilkan form untuk membuat kategori baru
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * Menyimpan kategori baru ke database
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
            'icon' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
        ]);

        $iconUrl = null;
        if ($request->hasFile('icon')) {
            try {
                $uploadedFile = $request->file('icon');
                
                // Upload ke Cloudinary
                $cloudinary = new \Cloudinary\Cloudinary(env('CLOUDINARY_URL'));
                $uploadResult = $cloudinary->uploadApi()->upload(
                    $uploadedFile->getRealPath(),
                    [
                        'folder' => 'silomba/categories',
                        'public_id' => 'category_' . time() . '_' . uniqid(),
                    ]
                );
                
                $iconUrl = $uploadResult['secure_url'];
                
            } catch (\Exception $e) {
                // Fallback ke local storage jika Cloudinary error
                $iconPath = $request->file('icon')->store('categories', 'public');
                $iconUrl = Storage::url($iconPath);
            }
        }

        Category::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'icon' => $iconUrl,
            'is_active' => $request->is_active ?? true,
        ]);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil dibuat!');
    }

    /**
     * Menampilkan detail kategori
     */
    public function show($id)
    {
        $category = Category::withCount('competitions')
            ->with(['competitions' => function($query) {
                $query->latest()->limit(5);
            }])
            ->findOrFail($id);
            
        return view('admin.categories.show', compact('category'));
    }

    /**
     * Menampilkan form untuk mengedit kategori
     */
    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Mengupdate kategori di database
     */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $id,
            'description' => 'nullable|string',
            'icon' => 'nullable|image|max:2048',
            'is_active' => 'boolean',
        ]);

        $updateData = [
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'is_active' => $request->is_active ?? true,
        ];

        if ($request->hasFile('icon')) {
            try {
                // Upload ke Cloudinary
                $uploadedFile = $request->file('icon');
                $cloudinary = new \Cloudinary\Cloudinary(env('CLOUDINARY_URL'));
                $uploadResult = $cloudinary->uploadApi()->upload(
                    $uploadedFile->getRealPath(),
                    [
                        'folder' => 'silomba/categories',
                        'public_id' => 'category_' . time() . '_' . uniqid(),
                    ]
                );
                
                $updateData['icon'] = $uploadResult['secure_url'];
                
            } catch (\Exception $e) {
                // Fallback ke local storage
                if ($category->icon && str_contains($category->icon, 'storage/')) {
                    $oldIconPath = str_replace('/storage/', '', $category->icon);
                    Storage::disk('public')->delete($oldIconPath);
                }
                
                $iconPath = $request->file('icon')->store('categories', 'public');
                $updateData['icon'] = Storage::url($iconPath);
            }
        }

        $category->update($updateData);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori berhasil diupdate!');
    }

    /**
     * Menghapus kategori dari database
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        
        // Cek apakah kategori masih digunakan oleh lomba
        if ($category->competitions()->count() > 0) {
            return back()->with('error', 
                'Tidak bisa menghapus kategori karena masih ada lomba yang menggunakan kategori ini. ' .
                'Pindahkan atau hapus lomba tersebut terlebih dahulu.'
            );
        }
        
        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus!');
    }

    /**
     * API untuk mendapatkan data kategori (opsional untuk autocomplete)
     */
    public function apiCategories(Request $request)
    {
        $query = Category::query();
        
        if ($request->has('search')) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('slug', 'like', "%{$request->search}%");
        }
        
        $categories = $query->where('is_active', true)
            ->limit(10)
            ->get(['id', 'name', 'slug', 'icon']);
            
        return response()->json($categories);
    }

    /**
     * Mengubah status aktif/nonaktif kategori
     */
    public function toggleStatus($id)
    {
        $category = Category::findOrFail($id);
        $category->is_active = !$category->is_active;
        $category->save();

        $status = $category->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Kategori berhasil {$status}!");
    }
}