<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $guarded = [];

    protected $casts = [
        'price_monthly' => 'array',
        'price_yearly' => 'array',
    ];

    public function features()
    {
        return $this->belongsToMany(Feature::class, 'plan_features');
    }
}
