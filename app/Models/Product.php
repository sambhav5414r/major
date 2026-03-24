<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'image',
        'description',
        'content',
        'features',
        'specs',
        'status',
        'position',
        'price',
    ];

    protected $casts = [
        'content' => 'array',
        'features' => 'array',
        'specs' => 'array',
        'price' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

static::creating(function ($product) {
            $baseSlug = Str::slug($product->title);
            $product->slug = $baseSlug;
            $count = 1;
            while (Product::whereSlug($product->slug)->exists()) {
                $product->slug = $baseSlug . '-' . $count++;
            }
        });
    }

    public function scopeIsActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeLatest($query)
    {
        return $query->orderBy('position', 'asc')->orderBy('created_at', 'desc');
    }
}

