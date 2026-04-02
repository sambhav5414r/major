<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FactoryInfo extends Model
{
    protected $fillable = [
        'production_capacity', 'workers', 'experience_years', 'certifications',
    ];
}
