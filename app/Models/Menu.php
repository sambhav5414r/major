<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'class', 'url', 'sort_order', 'is_active', 'parent_id',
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

    public function subMenus()
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('sort_order');
    }

    public function parent()
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }
}
