<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FactoryTour extends Model
{
    protected $fillable = [
        'product_id', 'step_name', 'media_url', 'description', 'extra_info', 'step_order', 'hotspots',
    ];

    protected $casts = [
        'hotspots' => 'array',
    ];
}
