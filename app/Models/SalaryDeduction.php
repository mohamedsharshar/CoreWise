<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryDeduction extends Model
{
    protected $fillable = [
        'template_id',
        'name',
        'type',
        'amount',
        'is_mandatory',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_mandatory' => 'boolean',
    ];

    public function template()
    {
        return $this->belongsTo(SalaryTemplate::class, 'template_id');
    }
}
