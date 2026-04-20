<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryAllowance extends Model
{
    protected $fillable = [
        'template_id',
        'name',
        'type',
        'amount',
        'is_taxable',
        'is_social_insurance',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_taxable' => 'boolean',
        'is_social_insurance' => 'boolean',
    ];

    public function template()
    {
        return $this->belongsTo(SalaryTemplate::class, 'template_id');
    }
}
