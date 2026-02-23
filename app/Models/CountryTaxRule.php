<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CountryTaxRule extends Model
{
    protected $fillable = [
        'country_code',
        'country_name',
        'tax_brackets',
        'social_insurance_employee',
        'social_insurance_employer',
        'has_gosi',
        'notes',
    ];

    protected $casts = [
        'tax_brackets' => 'array',
        'social_insurance_employee' => 'decimal:2',
        'social_insurance_employer' => 'decimal:2',
        'has_gosi' => 'boolean',
    ];
}
