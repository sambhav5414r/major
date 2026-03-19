<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    /** @use HasFactory<\Database\Factories\MenuFactory> */
    use HasFactory;

    protected $fillable = [
        'title', 'class', 'url', 'sort_order', 'is_active'
    ];

     public function items()
    {
        return $this->hasMany(MenuItem::class)->isActive()->orderBy('sort_order');
    }

    public function scopeIsActive($query)
    {
        return $query->where('is_active', 1);
    }

    public function allItems()
    {
        return $this->hasMany(MenuItem::class)->orderBy('sort_order');
    }
}
