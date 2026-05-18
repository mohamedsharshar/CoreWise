<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HrLetter extends Model
{
    protected $fillable = [
        'company_id',
        'employee_id',
        'issued_by',
        'letter_type',
        'content',
        'status',
        'issued_at',
        'notes',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function issuer()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
