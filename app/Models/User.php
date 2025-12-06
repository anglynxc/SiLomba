<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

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
        'is_verified',
        'is_active',
        'is_banned',
        'last_login_at',
        'ban_reason',
        'login_count',
        'mitra_requested_at',
        'date_of_birth',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_verified' => 'boolean',
        'is_active' => 'boolean',
        'is_banned' => 'boolean',
        'last_login_at' => 'datetime',
        'mitra_requested_at' => 'datetime',
        'date_of_birth' => 'date',
    ];

    // Relationships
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

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true)->where('is_banned', false);
    }

    public function scopeBanned($query)
    {
        return $query->where('is_banned', true);
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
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

    // Methods
    public function hasPendingMitraRequest()
    {
        return $this->mitraRequest()->where('status', 'pending')->exists();
    }

    public function hasApprovedMitraRequest()
    {
        return $this->mitraRequest()->where('status', 'approved')->exists();
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isMitra()
    {
        return $this->role === 'mitra';
    }

    public function isRegularUser()
    {
        return $this->role === 'user';
    }

    public function canCreateCompetition()
    {
        return $this->isAdmin() || $this->isMitra();
    }

    // AVATAR URL
    public function getAvatarUrlAttribute()
    {
        // Jika tidak ada avatar, return default
        if (!$this->avatar) {
            return $this->generateDefaultAvatar();
        }
        
        // Jika avatar adalah URL Cloudinary
        if (str_contains($this->avatar, 'res.cloudinary.com')) {
            // Optimize Cloudinary URL
            return $this->optimizeCloudinaryUrl($this->avatar);
        }
        
        // Jika avatar adalah URL eksternal lain
        if (filter_var($this->avatar, FILTER_VALIDATE_URL)) {
            return $this->avatar;
        }
        
        // Jika avatar adalah path lokal (OLD SYSTEM)
        // Hapus dari storage lokal dan generate default
        \Log::warning('Local avatar found for user ' . $this->id . ': ' . $this->avatar);
        
        // Coba hapus file lokal
        try {
            if (Storage::disk('public')->exists($this->avatar)) {
                Storage::disk('public')->delete($this->avatar);
                \Log::info('Deleted local avatar: ' . $this->avatar);
            }
        } catch (\Exception $e) {
            \Log::warning('Failed to delete local avatar: ' . $e->getMessage());
        }
        
        // Set avatar ke null
        $this->avatar = null;
        $this->save();
        
        // Return default avatar
        return $this->generateDefaultAvatar();
    }

    private function optimizeCloudinaryUrl($url)
    {
        // Jika sudah ada transformation, return as is
        if (str_contains($url, '/c_fill,g_face')) {
            return $url;
        }
        
        // Tambahkan transformation optimal
        if (str_contains($url, '/upload/')) {
            $parts = explode('/upload/', $url);
            if (count($parts) === 2) {
                $transformation = 'w_200,h_200,c_fill,g_face,q_auto,f_auto/';
                return $parts[0] . '/upload/' . $transformation . $parts[1];
            }
        }
        
        return $url;
    }

    private function generateDefaultAvatar()
    {
        $initials = $this->getUserInitials();
        $bgColor = $this->generateUserAvatarColor();
        
        return "https://ui-avatars.com/api/?name=" . urlencode($initials) . 
               "&background=" . $bgColor . 
               "&color=fff&size=200&bold=true";
    }

    private function getUserInitials()
    {
        $name = trim($this->name);
        if (empty($name)) {
            return 'U';
        }
        
        $names = explode(' ', $name);
        $initials = '';
        
        foreach ($names as $namePart) {
            if (!empty($namePart)) {
                $initials .= strtoupper($namePart[0]);
                if (strlen($initials) >= 2) {
                    break;
                }
            }
        }
        
        return $initials ?: 'U';
    }

    private function generateUserAvatarColor()
    {
        $colors = [
            'FF6B6B', '4ECDC4', '45B7D1', '96CEB4', 'FFEAA7',
            'DDA0DD', '98D8C8', 'F7DC6F', 'BB8FCE', '85C1E9'
        ];
        
        $hash = crc32($this->email ?? 'user@example.com');
        $index = abs($hash % count($colors));
        
        return $colors[$index];
    }

    // Status methods
    public function getStatusAttribute()
    {
        if ($this->is_banned) {
            return 'Diblokir';
        }
        
        if (!$this->is_active) {
            return 'Nonaktif';
        }
        
        return 'Aktif';
    }

    public function getStatusColorAttribute()
    {
        if ($this->is_banned) {
            return 'red';
        }
        
        if (!$this->is_active) {
            return 'yellow';
        }
        
        return 'green';
    }

    public function recordLogin()
    {
        $this->update([
            'login_count' => $this->login_count + 1,
            'last_login_at' => now()
        ]);
    }

    public function ban($reason = null)
    {
        $this->update([
            'is_banned' => true,
            'ban_reason' => $reason,
            'is_active' => false
        ]);
    }

    public function unban()
    {
        $this->update([
            'is_banned' => false,
            'ban_reason' => null,
            'is_active' => true
        ]);
    }

    public function deactivate()
    {
        $this->update(['is_active' => false]);
    }

    public function activate()
    {
        $this->update(['is_active' => true]);
    }
    
    /**
     * Get initials for public use (compatible with view)
     */
    public function getInitials()
    {
        return $this->getUserInitials();
    }
    
    /**
     * Generate avatar color for public use (compatible with view)
     */
    public function generateAvatarColor()
    {
        return $this->generateUserAvatarColor();
    }
}