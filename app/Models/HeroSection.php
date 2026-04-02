<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class HeroSection extends Model
{
    /** @use HasFactory<\Database\Factories\HeroSectionFactory> */
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'subtitle', 'subtitle_class', 'description', 'image', 'gradient_class', 'links', 'status', 'position',
    ];

    protected $casts = [
        'links' => 'array',
        'status' => 'boolean',
    ];

    public function scopeIsActive($query){
        return $query->where('status', 1);
    }
}
