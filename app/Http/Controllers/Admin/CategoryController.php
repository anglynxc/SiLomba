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
    public function index(Request $request)
    {
        $query = Category::withCount('competitions')->latest();
        
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        $categories = $query->paginate(10);
        
        $totalCompetitions = \App\Models\Competition::count();
        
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

    public function create()
    {
        return view('admin.categories.create');
    }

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

    public function show($id)
    {
        $category = Category::withCount('competitions')
            ->with(['competitions' => function($query) {
                $query->latest()->limit(5);
            }])
            ->findOrFail($id);
            
        return view('admin.categories.show', compact('category'));
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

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

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        
        if ($category->competitions()->count() > 0) {
            return back()->with('error', 
                'Tidak bisa menghapus kategori karena masih ada lomba yang menggunakan kategori ini. ' .
                'Pindahkan atau hapus lomba tersebut terlebih dahulu.'
            );
        }
        
        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus!');
    }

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

    public function toggleStatus($id)
    {
        $category = Category::findOrFail($id);
        $category->is_active = !$category->is_active;
        $category->save();

        $status = $category->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Kategori berhasil {$status}!");
    }
}