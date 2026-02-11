<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeDocument extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'employee_id',
        'title',
        'document_type',
        'description',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'status',
        'issue_date',
        'expiry_date',
        'rejection_reason',
        'uploaded_by',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'expiry_date' => 'date',
        'reviewed_at' => 'datetime',
    ];

    /**
     * Get the employee that owns the document
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    /**
     * Get the user who uploaded the document
     */
    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /**
     * Get the user who reviewed the document
     */
    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /**
     * Get the access permissions for this document
     */
    public function accessPermissions(): HasMany
    {
        return $this->hasMany(EmployeeDocumentAccess::class, 'document_id');
    }

    /**
     * Get the audit logs for this document
     */
    public function logs(): HasMany
    {
        return $this->hasMany(EmployeeDocumentLog::class, 'document_id');
    }

    /**
     * Log an action on this document
     */
    public function logAction(string $action, ?string $description = null, ?array $oldValues = null, ?array $newValues = null): void
    {
        $this->logs()->create([
            'user_id' => auth()->id(),
            'action' => $action,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Check if document is expired
     */
    public function isExpired(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    /**
     * Check if document is expiring soon (within 30 days)
     */
    public function isExpiringSoon(): bool
    {
        return $this->expiry_date && 
               $this->expiry_date->isFuture() && 
               $this->expiry_date->diffInDays(now()) <= 30;
    }

    /**
     * Log an action on this document
     */
    public function logAction(string $action, ?string $description = null, ?array $oldValues = null, ?array $newValues = null): void
    {
        $this->logs()->create([
            'user_id' => auth()->id(),
            'action' => $action,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Check if user has access to this document
     */
    public function userHasAccess(int $userId, string $permission = 'view'): bool
    {
        // HR and Admin always have access
        $user = User::find($userId);
        if ($user && $user->hasRole(['hr', 'admin'])) {
            return true;
        }

        // Document owner has access
        if ($this->employee_id === $userId) {
            return true;
        }

        // Check explicit permissions
        return $this->accessPermissions()
            ->where('user_id', $userId)
            ->where('permission', $permission)
            ->exists();
    }

    /**
     * Grant access to a user
     */
    public function grantAccess(int $userId, string $permission = 'view'): void
    {
        $this->accessPermissions()->updateOrCreate(
            [
                'user_id' => $userId,
                'permission' => $permission,
            ],
            [
                'granted_by' => auth()->id(),
            ]
        );

        $this->logAction('access_granted', "Access granted to user #{$userId} with {$permission} permission");
    }

    /**
     * Revoke access from a user
     */
    public function revokeAccess(int $userId, ?string $permission = null): void
    {
        $query = $this->accessPermissions()->where('user_id', $userId);
        
        if ($permission) {
            $query->where('permission', $permission);
        }
        
        $query->delete();

        $this->logAction('access_revoked', "Access revoked from user #{$userId}");
    }
}
