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
    public function index()
    {
        $categories = Category::latest()->get();
        return view('admin.categories.index', compact('categories'));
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
            // MANUAL CLOUDINARY UPLOAD (Fix untuk Laravel 12)
            $uploadedFile = $request->file('icon');
            
            // Upload manual ke Cloudinary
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
            // Fallback ke local storage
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

    return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dibuat!');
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
            // Manual Cloudinary Upload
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

    return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diupdate!');
}
    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return back()->with('success', 'Kategori berhasil dihapus!');
    }
}