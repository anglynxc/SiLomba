<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email', 
        'password',
        'role',
        'avatar',
        'phone',
        'bio',
        'organization',
        'is_verified'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_verified' => 'boolean',
        ];
    }

    public function competitions()
    {
        return $this->hasMany(Competition::class, 'mitra_id');
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function mitraRequest()
    {
        return $this->hasOne(MitraRequest::class);
    }

    public function scopeMitra($query)
    {
        return $query->where('role', 'mitra');
    }

    public function scopeAdmin($query)
    {
        return $query->where('role', 'admin');
    }

    public function scopeUser($query)
    {
        return $query->where('role', 'user');
    }

    public function hasPendingMitraRequest()
    {
        return $this->mitraRequest()->where('status', 'pending')->exists();
    }

    public function hasApprovedMitraRequest()
    {
        return $this->mitraRequest()->where('status', 'approved')->exists();
    }

    public function getAvatarUrl()
    {
        if ($this->avatar) {
            return asset('storage/avatars/' . $this->avatar);
        }
        
        $name = $this->name;
        $initial = strtoupper(substr($name, 0, 1));
        $bgColor = $this->generateAvatarColor();
        
        return "https://ui-avatars.com/api/?name={$initial}&background={$bgColor}&color=fff&size=128";
    }

    public function generateAvatarColor()
    {
        $colors = [
            'FF6B6B', '4ECDC4', '45B7D1', '96CEB4', 'FFEAA7',
            'DDA0DD', '98D8C8', 'F7DC6F', 'BB8FCE', '85C1E9'
        ];
        
        $hash = crc32($this->email);
        return $colors[$hash % count($colors)];
    }
}