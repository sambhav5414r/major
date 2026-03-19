<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Footer extends Model
{
    /** @use HasFactory<\Database\Factories\FooterFactory> */
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'slug', 'links', 'status',
    ];

    protected $casts = [
        'links' => 'array',
        'status' => 'boolean',
    ];

    public function scopeIsActive($query)
    {
        return $query->where('status', 1);
    }
}
