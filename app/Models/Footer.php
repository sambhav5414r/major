<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Footer extends Model
{
    /** @use HasFactory<\Database\Factories\FooterFactory> */
    use HasFactory, SoftDeletes;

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
