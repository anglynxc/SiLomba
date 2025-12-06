<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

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
        'vertical_poster',       
        'slider_images',
        'featured_in_homepage',  
        'slider_order',  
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
        'views',
        'approved_at',
        'approved_by',
        'rejected_at',
        'rejected_by',
        'rejection_reason',
    ];

    protected $casts = [
        'registration_start' => 'datetime',
        'registration_end' => 'datetime',
        'competition_start' => 'datetime',
        'competition_end' => 'datetime',
        'fee' => 'decimal:2',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'views' => 'integer',
        'slider_images' => 'array',
        'featured_in_homepage' => 'boolean',
    ];

    protected $appends = [
        'is_registration_open',
        'is_free',
        'participants_count',
        'registration_status',
        'competition_status',
        'days_until_start',
        'days_until_end',
        'is_upcoming',
        'is_ongoing',
        'has_ended',
        'image_url',
        'vertical_poster_url',
        'slider_images_urls',
        'is_featured',
        'formatted_fee',
        'formatted_start_date',
        'formatted_end_date',
        'formatted_registration_start',
        'formatted_registration_end',
        'has_available_slots',
        'homepage_slider_images', // TAMBAHKAN INI
    ];

    // Relationships (tetap sama)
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

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function rejectedBy()
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    // Scopes (tetap sama)
    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured_in_homepage', true);
    }

    public function scopeForHomepageSlider($query, $limit = 10)
    {
        return $query->where('status', 'approved')
            ->where('featured_in_homepage', true)
            ->where(function($q) {
                $q->whereNotNull('vertical_poster')
                  ->orWhereNotNull('slider_images')
                  ->orWhereNotNull('poster');
            })
            ->where('competition_start', '>', now())
            ->orderBy('slider_order')
            ->orderBy('views', 'desc')
            ->limit($limit);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('competition_start', '>', now());
    }

    public function scopeOngoing($query)
    {
        return $query->where('competition_start', '<=', now())
                    ->where('competition_end', '>=', now());
    }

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
        $now = now();
        return $query->where('registration_start', '<=', $now)
                    ->where('registration_end', '>=', $now);
    }

    public function scopeRegistrationClosed($query)
    {
        return $query->where('registration_end', '<', now());
    }

    // Accessors yang sudah ada (tetap sama)
    public function getIsRegistrationOpenAttribute()
    {
        if (!$this->registration_start || !$this->registration_end) {
            return false;
        }
        
        $now = now();
        return $now->between($this->registration_start, $this->registration_end);
    }

    public function getIsFreeAttribute()
    {
        return $this->fee == 0;
    }

    public function getParticipantsCountAttribute()
    {
        return $this->registrations()->where('status', 'approved')->count();
    }

    public function getRegistrationStatusAttribute()
    {
        if (!$this->registration_start || !$this->registration_end) {
            return 'unknown';
        }
        
        $now = now();
        
        if ($now < $this->registration_start) {
            return 'upcoming';
        } elseif ($now > $this->registration_end) {
            return 'closed';
        } else {
            return 'open';
        }
    }

    public function getCompetitionStatusAttribute()
    {
        if (!$this->competition_start || !$this->competition_end) {
            return 'unknown';
        }
        
        $now = now();
        $competitionStart = $this->competition_start;
        $competitionEnd = $this->competition_end;

        if ($now < $competitionStart) {
            return 'upcoming';
        } elseif ($now >= $competitionStart && $now <= $competitionEnd) {
            return 'ongoing';
        } else {
            return 'ended';
        }
    }

    public function getDaysUntilStartAttribute()
    {
        $now = now();
        $competitionStart = $this->competition_start;
        
        if ($competitionStart && $now < $competitionStart) {
            return $competitionStart->diffInDays($now);
        }
        
        return null;
    }

    public function getDaysUntilEndAttribute()
    {
        $now = now();
        $competitionEnd = $this->competition_end;
        
        if ($competitionEnd && $now < $competitionEnd) {
            return $competitionEnd->diffInDays($now);
        }
        
        return null;
    }

    public function getIsUpcomingAttribute()
    {
        return $this->competition_status === 'upcoming';
    }

    public function getIsOngoingAttribute()
    {
        return $this->competition_status === 'ongoing';
    }

    public function getHasEndedAttribute()
    {
        return $this->competition_status === 'ended';
    }

    public function getFormattedFeeAttribute()
    {
        if ($this->fee == 0) {
            return 'Gratis';
        }
        
        return 'Rp ' . number_format($this->fee, 0, ',', '.');
    }

    public function getFormattedStartDateAttribute()
    {
        return $this->competition_start ? $this->competition_start->format('d M Y') : 'Belum Ditentukan';
    }

    public function getFormattedEndDateAttribute()
    {
        return $this->competition_end ? $this->competition_end->format('d M Y') : 'Belum Ditentukan';
    }

    public function getFormattedRegistrationStartAttribute()
    {
        return $this->registration_start ? $this->registration_start->format('d M Y') : 'Belum Ditentukan';
    }

    public function getFormattedRegistrationEndAttribute()
    {
        return $this->registration_end ? $this->registration_end->format('d M Y') : 'Belum Ditentukan';
    }

    public function getHasAvailableSlotsAttribute()
    {
        if (!$this->max_participants) {
            return true;
        }
        
        $approvedCount = $this->registrations()->where('status', 'approved')->count();
        return $approvedCount < $this->max_participants;
    }

    // ========== SLIDER IMAGES METHODS ==========
    
    /**
     * Accessor untuk homepage slider images
     * Mengembalikan array URL gambar untuk slider homepage
     */
    public function getHomepageSliderImagesAttribute()
    {
        $images = [];
        
        // 1. Prioritas: slider_images
        if ($this->hasSliderImages()) {
            $images = $this->slider_images_urls;
        }
        // 2. Fallback: vertical_poster
        elseif ($this->hasVerticalPoster()) {
            $images = [$this->vertical_poster_url];
        }
        // 3. Fallback: poster biasa
        elseif ($this->poster) {
            $images = [$this->image_url];
        }
        
        return $images;
    }

    /**
     * Accessor untuk vertical poster URL
     */
    public function getVerticalPosterUrlAttribute()
    {
        if ($this->vertical_poster && str_contains($this->vertical_poster, 'res.cloudinary.com')) {
            return $this->optimizeVerticalPosterUrl($this->vertical_poster);
        }
        
        if ($this->vertical_poster) {
            return asset('storage/competitions/vertical/' . $this->vertical_poster);
        }
        
        return $this->image_url;
    }

    /**
     * Accessor untuk slider image URLs
     */
    public function getSliderImagesUrlsAttribute()
    {
        if (!$this->slider_images || empty($this->slider_images)) {
            return [];
        }
        
        $urls = [];
        foreach ($this->slider_images as $image) {
            if (str_contains($image, 'res.cloudinary.com')) {
                $urls[] = $this->optimizeSliderUrl($image);
            } else {
                $urls[] = asset('storage/competitions/sliders/' . $image);
            }
        }
        
        return $urls;
    }

    /**
     * Optimize Cloudinary URL untuk vertical poster
     */
    private function optimizeVerticalPosterUrl($url)
    {
        if (str_contains($url, '/upload/')) {
            $parts = explode('/upload/', $url);
            if (count($parts) === 2) {
                $transformation = 'w_600,h_800,c_fill,q_auto,f_auto/';
                return $parts[0] . '/upload/' . $transformation . $parts[1];
            }
        }
        return $url;
    }

    /**
     * Optimize Cloudinary URL untuk slider images
     */
    private function optimizeSliderUrl($url)
    {
        if (str_contains($url, '/upload/')) {
            $parts = explode('/upload/', $url);
            if (count($parts) === 2) {
                $transformation = 'w_400,h_225,c_fill,q_auto,f_auto/';
                return $parts[0] . '/upload/' . $transformation . $parts[1];
            }
        }
        return $url;
    }

    /**
     * Check apakah ada vertical poster
     */
    public function hasVerticalPoster()
    {
        return !empty($this->vertical_poster);
    }

    /**
     * Check apakah ada slider images
     */
    public function hasSliderImages()
    {
        return !empty($this->slider_images) && count($this->slider_images) > 0;
    }

    /**
     * Alias untuk featured_in_homepage
     */
    public function getIsFeaturedAttribute()
    {
        return $this->featured_in_homepage;
    }

    /**
     * Method untuk menambahkan gambar ke slider
     */
    public function addToSlider($imageUrl)
    {
        $currentSlider = $this->slider_images ?? [];
        $currentSlider[] = $imageUrl;
        $this->slider_images = $currentSlider;
        $this->save();
    }

    /**
     * Method untuk menghapus gambar dari slider
     */
    public function removeFromSlider($index)
    {
        $currentSlider = $this->slider_images ?? [];
        if (isset($currentSlider[$index])) {
            unset($currentSlider[$index]);
            $this->slider_images = array_values($currentSlider);
            $this->save();
            return true;
        }
        return false;
    }

    // ========== METHOD-METHOD LAINNYA ==========
    
    public function getImageUrlAttribute()
    {
        if ($this->poster && filter_var($this->poster, FILTER_VALIDATE_URL)) {
            return $this->poster;
        }
        
        if ($this->poster) {
            $paths = [
                'public/competitions/' . $this->poster,
                'storage/competitions/' . $this->poster,
                'competitions/' . $this->poster,
            ];
            
            foreach ($paths as $path) {
                if (Storage::exists($path)) {
                    return Storage::url($path);
                }
            }
            
            $assetPaths = [
                'storage/competitions/' . $this->poster,
                'images/competitions/' . $this->poster,
                'uploads/competitions/' . $this->poster,
            ];
            
            foreach ($assetPaths as $path) {
                $fullPath = public_path($path);
                if (file_exists($fullPath)) {
                    return asset($path);
                }
            }
        }
        
        return asset('images/default-competition.jpg');
    }

    public function getStatusColorAttribute()
    {
        return match($this->competition_status) {
            'upcoming' => 'blue',
            'ongoing' => 'green',
            'ended' => 'gray',
            default => 'gray'
        };
    }

    public function getStatusTextAttribute()
    {
        return match($this->competition_status) {
            'upcoming' => 'Akan Datang',
            'ongoing' => 'Sedang Berlangsung',
            'ended' => 'Selesai',
            default => 'Tidak Diketahui'
        };
    }

    public function scopePopular($query, $limit = 6)
    {
        return $query->with(['category', 'mitra'])
            ->withCount('registrations')
            ->where('status', 'approved')
            ->orderBy('views', 'desc')
            ->orderBy('registrations_count', 'desc')
            ->limit($limit);
    }
    
    public function getImageUrl()
    {
        return $this->image_url;
    }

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
        $this->timestamps = false;
        $this->increment('views');
        $this->timestamps = true;
    }
}