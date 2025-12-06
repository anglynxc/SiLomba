<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug', 
        'icon',
        'description',
        'is_active'
    ];

    // ✅ TAMBAHKAN RELATIONSHIP INI
    public function competitions()
    {
        return $this->hasMany(Competition::class);
    }

    public function getCompetitionsCountAttribute()
    {
        return $this->competitions()->count();
    }

    public function getIconUrl()
    {
        if ($this->icon && filter_var($this->icon, FILTER_VALIDATE_URL)) {
            return $this->icon;
        }
        
        if ($this->icon && Storage::exists('public/categories/' . $this->icon)) {
            return asset('storage/categories/' . $this->icon);
        }
        
        return asset('images/default-category.png');
    }
}