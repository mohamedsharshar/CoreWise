<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, HasRoles, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'name_en',
        'username',
        'email',
        'password',
        'company_id',
        'role',
        'avatar',
        'birth_date',
        'nationality',
        'gender',
        'marital_status',
        'national_id',
        'phone',
        'phone_secondary',
        'linkedin',
        'city',
        'district',
        'street',
        'building_number',
        'zip_code',
        'country',
        'job_title',
        'job_title_en',
        'department',
        'employee_id',
        'hire_date',
        'employment_type',
        'employment_status',
        'manager_id',
        'salary',
        'salary_currency',
        'vacation_balance',
        'skills',
        'bio',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'salary',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birth_date' => 'date',
            'hire_date' => 'date',
            'skills' => 'array',
            'salary' => 'decimal:2',
            'vacation_balance' => 'integer',
        ];
    }

    /**
     * Get the user's manager.
     */
    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    /**
     * Get the correct dashboard route for the user based on their role.
     */
    public function getDashboardRouteAttribute(): string
    {
        if ($this->hasRole(['admin', 'super-admin'])) {
            return route('dashboard.admin');
        }

        if ($this->hasRole('hr')) {
            return route('dashboard.hr');
        }

        return route('dashboard');
    }

    /**
     * Get the users managed by this user.
     */
    public function subordinates()
    {
        return $this->hasMany(User::class, 'manager_id');
    }

    /**
     * Get the company this user belongs to
     */
    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get linked social login accounts.
     */
    public function socialAccounts(): HasMany
    {
        return $this->hasMany(SocialAccount::class);
    }

    /**
     * Get the user's initials.
     */
    public function getInitialsAttribute(): string
    {
        $names = explode(' ', $this->name);
        $initials = '';
        foreach (array_slice($names, 0, 2) as $name) {
            $initials .= mb_substr($name, 0, 1);
        }

        return $initials;
    }

    /**
     * Get the user's avatar URL.
     */
    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar) {
            $publicPath = public_path('storage/'.$this->avatar);
            if (! File::exists($publicPath)) {
                $sourcePath = Storage::disk('public')->path($this->avatar);
                if (File::exists($sourcePath)) {
                    File::ensureDirectoryExists(dirname($publicPath));
                    File::copy($sourcePath, $publicPath);
                }
            }
            return asset('storage/'.$this->avatar);
        }

        return 'https://ui-avatars.com/api/?name='.urlencode($this->name).'&background=00838f&color=fff&size=200';
    }

    /**
     * Get years of service.
     */
    public function getYearsOfServiceAttribute(): ?int
    {
        if ($this->hire_date) {
            return $this->hire_date->diffInYears(now());
        }

        return null;
    }

    /**
     * Get the user's documents.
     */
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    /**
     * Get the user's employee documents.
     */
    public function employeeDocuments()
    {
        return $this->hasMany(EmployeeDocument::class, 'employee_id');
    }

    /**
     * Get chat messages sent by this user.
     */
    public function sentMessages()
    {
        return $this->hasMany(ChatMessage::class, 'user_id');
    }

    /**
     * Get chat messages received by this user.
     */
    public function receivedMessages()
    {
        return $this->hasMany(ChatMessage::class, 'receiver_id');
    }

    /**
     * Get the user's salary information.
     */
    public function employeeSalary()
    {
        // Always resolve the currently active salary to avoid showing stale historical records.
        return $this->hasOne(EmployeeSalary::class)
            ->where('is_active', true)
            ->latestOfMany('effective_date');
    }

    /**
     * Get the user's salary history.
     */
    public function employeeSalaries()
    {
        return $this->hasMany(EmployeeSalary::class);
    }

    /**
     * Get the user's payslips.
     */
    public function payslips()
    {
        return $this->hasMany(Payslip::class);
    }

    /**
     * Get the user's financial transactions.
     */
    public function financialTransactions()
    {
        return $this->hasMany(FinancialTransaction::class);
    }

    /**
     * Get the user's overtime records.
     */
    public function overtimeRecords()
    {
        return $this->hasMany(OvertimeRecord::class);
    }

    /**
     * Get the user's attendance records.
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get the user's leave requests.
     */
    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    /**
     * Get the user's leave balance.
     */
    public function leaveBalance()
    {
        return $this->hasOne(LeaveBalance::class);
    }
        /**
     * كل الشيفتات التي تم تعيينها للموظف (الحالية والقديمة)
     */
    public function shifts()
    {
        return $this->belongsToMany(Shift::class, 'shift_user')
                    ->withPivot(['start_date', 'end_date', 'is_active'])
                    ->withTimestamps();
    }

    /**
     * الشيفت الحالي النشط للموظف
     */
    public function currentShift()
    {
        return $this->shifts()
                    ->wherePivot('is_active', true)
                    ->where(function ($query) {
                        $query->whereNull('shift_user.end_date')
                              ->orWhere('shift_user.end_date', '>=', now()->toDateString());
                    })
                    ->latest('shift_user.start_date')
                    ->limit(1);
    }

}
