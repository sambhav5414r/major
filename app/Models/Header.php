<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Header extends Model
{
    /** @use HasFactory<\Database\Factories\HeaderFactory> */
    use HasFactory, SoftDeletes;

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
