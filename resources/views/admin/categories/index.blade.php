@extends('admin.layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold">Kelola Kategori</h1>
        <a href="{{ route('admin.categories.create') }}" 
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            <i class="fas fa-plus mr-2"></i>Tambah Kategori
        </a>
    </div>

    <!-- Categories Table -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b">
            <h3 class="text-lg font-semibold">Daftar Kategori</h3>
        </div>
        <div class="p-6">
            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-3">Icon</th>
                        <th class="text-left py-3">Nama</th>
                        <th class="text-left py-3">Deskripsi</th>
                        <th class="text-left py-3">Status</th>
                        <th class="text-left py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr class="border-b">
                        <td class="py-3">
                            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                                @if($category->icon)
                                    <img src="{{ $category->icon }}" alt="{{ $category->name }}" 
                                         class="w-8 h-8 object-cover rounded">
                                @else
                                    <i class="fas fa-tag text-gray-400"></i>
                                @endif
                            </div>
                        </td>
                        <td class="py-3 font-medium">{{ $category->name }}</td>
                        <td class="py-3 text-sm text-gray-600">
                            {{ Str::limit($category->description, 50) ?: '-' }}
                        </td>
                        <td class="py-3">
                            <span class="px-2 py-1 text-xs rounded 
                                {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $category->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="py-3">
                            <div class="flex space-x-2">
                                <a href="{{ route('admin.categories.edit', $category->id) }}" 
                                   class="text-blue-600 hover:text-blue-800">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800"
                                            onclick="return confirm('Hapus kategori ini?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    
                    @if($categories->isEmpty())
                    <tr>
                        <td colspan="5" class="text-center py-4 text-gray-500">
                            <i class="fas fa-tags text-2xl mb-2"></i>
                            <p>Belum ada kategori</p>
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection