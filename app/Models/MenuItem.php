<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MenuItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'menu_id', 'title', 'url', 'class', 'sort_order', 'is_active'
    ];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function scopeIsActive($query)
    {
        return $query->where('is_active', 1);
    }
}
