<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Competition extends Model
{
    use HasFactory;

protected $fillable = [
        'mitra_id',
        'category_id',
        'title',
        'slug',
        'description',
        'requirements',
        'benefits',
        'poster',
        'registration_start',
        'registration_end',
        'competition_start',
        'competition_end',
        'type',
        'location',
        'website',
        'fee',
        'max_participants',
        'status',
        'payment_method',
        'payment_account_name',
        'payment_account_number',
        'organizer_phone',
        'payment_instructions',
    ];

    protected $casts = [
        'registration_start' => 'date',
        'registration_end' => 'date',
        'competition_start' => 'date',
        'competition_end' => 'date',
        'fee' => 'decimal:2',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime'
    ];
    // Relationships
    public function mitra()
    {
        return $this->belongsTo(User::class, 'mitra_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function galleries()
    {
        return $this->hasMany(CompetitionGallery::class);
    }

    // Tambahan relasi untuk admin
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejectedBy()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    // Scopes
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('registration_start', '>', now());
    }

    public function scopeOngoing($query)
    {
        return $query->where('registration_start', '<=', now())
                    ->where('registration_end', '>=', now());
    }

    // Tambahan scopes untuk admin
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeRegistrationOpen($query)
    {
        return $query->where('registration_end', '>=', now());
    }

    public function scopeRegistrationClosed($query)
    {
        return $query->where('registration_end', '<', now());
    }

    // Accessors & Mutators
    public function getIsRegistrationOpenAttribute()
    {
        return now()->between($this->registration_start, $this->registration_end);
    }

    public function getIsFreeAttribute()
    {
        return $this->fee == 0;
    }

    public function getParticipantsCountAttribute()
    {
        return $this->registrations()->where('status', 'approved')->count();
    }

    // Tambahan accessors untuk admin
    public function getCanBeApprovedAttribute()
    {
        return $this->status === 'pending' && $this->registration_end >= now();
    }

    public function getCanBeRejectedAttribute()
    {
        return $this->status === 'pending';
    }

    public function getCanBeDeletedByAdminAttribute()
    {
        return $this->registrations()->count() === 0;
    }

 public function getRegistrationStatusAttribute()
{
    // DEBUG: Log untuk troubleshooting
    \Log::info('Registration Status Debug', [
        'competition_id' => $this->id,
        'title' => $this->title,
        'now' => now()->format('Y-m-d H:i:s'),
        'timezone' => config('app.timezone'),
        'registration_start' => $this->registration_start->format('Y-m-d H:i:s'),
        'registration_end' => $this->registration_end->format('Y-m-d H:i:s'),
        'now < start' => now() < $this->registration_start ? 'YES' : 'NO',
        'now > end' => now() > $this->registration_end ? 'YES' : 'NO'
    ]);

    if (now() < $this->registration_start) {
        return 'upcoming';
    } elseif (now() > $this->registration_end) {
        return 'closed';
    } else {
        return 'open';
    }
}
    // Business Logic Methods
    public function canBeEdited()
    {
        return !in_array($this->status, ['active', 'completed']);
    }

    public function canBeDeleted()
    {
        return !$this->registrations()->exists();
    }

    public function incrementViews()
    {
        $this->timestamps = false; // Prevent updated_at change
        $this->increment('views');
        $this->timestamps = true;
    }

    // Tambahan methods untuk admin
    public function approve($adminId)
    {
        if (!$this->canBeApproved) {
            return false;
        }

        $this->update([
            'status' => 'approved',
            'approved_at' => now(),
            'approved_by' => $adminId,
            'rejected_at' => null,
            'rejected_by' => null,
            'rejection_reason' => null
        ]);

        return true;
    }

    public function reject($adminId, $reason = null)
    {
        if (!$this->canBeRejected) {
            return false;
        }

        $this->update([
            'status' => 'rejected',
            'rejected_at' => now(),
            'rejected_by' => $adminId,
            'rejection_reason' => $reason,
            'approved_at' => null,
            'approved_by' => null
        ]);

        return true;
    }

    public function markAsActive()
    {
        if ($this->status === 'approved' && $this->competition_start <= now()) {
            $this->update(['status' => 'active']);
            return true;
        }
        return false;
    }

    public function markAsCompleted()
    {
        if ($this->status === 'active' && $this->competition_end <= now()) {
            $this->update(['status' => 'completed']);
            return true;
        }
        return false;
    }

    // Helper methods untuk status
    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }

    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    public function isActive()
    {
        return $this->status === 'active';
    }

    public function isCompleted()
    {
        return $this->status === 'completed';
    }

    // Method untuk info peserta
    public function getParticipantStats()
    {
        $total = $this->registrations()->count();
        $approved = $this->registrations()->where('status', 'approved')->count();
        $pending = $this->registrations()->where('status', 'pending')->count();
        $rejected = $this->registrations()->where('status', 'rejected')->count();

        return [
            'total' => $total,
            'approved' => $approved,
            'pending' => $pending,
            'rejected' => $rejected,
            'available_slots' => $this->max_participants ? $this->max_participants - $approved : null,
            'is_full' => $this->max_participants ? $approved >= $this->max_participants : false
        ];
    }
     public function getImageUrl()
    {
        // Jika poster adalah URL Cloudinary (sudah full URL)
        if ($this->poster && filter_var($this->poster, FILTER_VALIDATE_URL)) {
            return $this->poster;
        }
        
        // Default image jika tidak ada poster
        return asset('images/default-competition.jpg');
    }

  
}