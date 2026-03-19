<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Header extends Model
{
    /** @use HasFactory<\Database\Factories\HeaderFactory> */
    use HasFactory;

    protected $fillable = [
        'title', 'sub_title', 'description', 'image', 'slug', 'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function scopeIsActive($query)
    {
        return $query->where('status', 1);
    }
}
