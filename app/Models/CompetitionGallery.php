<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompetitionGallery extends Model
{
    use HasFactory;

    protected $fillable = [
        'competition_id',
        'image',
        'caption'
    ];

    public function competition()
    {
        return $this->belongsTo(Competition::class);
    }
}