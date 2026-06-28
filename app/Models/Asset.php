<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Asset extends Model
{
    use HasFactory, SoftDeletes, HasTranslations;

    protected $fillable = [
        'company_id',
        'name',
        'serial_number',
        'asset_type',
        'purchase_date',
        'warranty_expiry',
        'assigned_to',
        'status',
        'location',
        'notes',
        'created_by',
    ];

    public $translatable = ['name', 'notes'];

    protected $casts = [
        'purchase_date' => 'date',
        'warranty_expiry' => 'date',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function assignments()
    {
        return $this->hasMany(AssetAssignment::class);
    }
}
