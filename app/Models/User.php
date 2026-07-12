<?php

namespace App\Models;

use App\Enums\EmployeeStatus;
use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name', 'username', 'first_name', 'last_name', 'email', 'phone', 'password', 'role',
        'employee_status', 'region_id', 'zone_id', 'district_id', 'avatar', 'contract_path',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'employee_status' => EmployeeStatus::class,
        ];
    }

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function zone(): BelongsTo
    {
        return $this->belongsTo(Zone::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function collectedRecords(): HasMany
    {
        return $this->hasMany(FieldRecord::class, 'collector_id');
    }

    public function assignedTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    public function createdTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'assigned_by');
    }

    public function collectedQueueItems(): HasMany
    {
        return $this->hasMany(DataEntryQueueItem::class, 'created_by');
    }

    public function assignedQueueItems(): HasMany
    {
        return $this->hasMany(DataEntryQueueItem::class, 'assigned_to');
    }

    public function salesRegistrations(): HasMany
    {
        return $this->hasMany(SalesRegistration::class, 'sales_rep_id');
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isSupervisor(): bool
    {
        return $this->role === UserRole::Supervisor;
    }

    public function isDistributor(): bool
    {
        return $this->role === UserRole::Distributor;
    }

    public function isSalesManager(): bool
    {
        return $this->role === UserRole::SalesManager;
    }

    public function isAreaScopedManager(): bool
    {
        return $this->isSalesManager() || $this->isDistributor();
    }

    public function isFieldCollector(): bool
    {
        return $this->role === UserRole::FieldCollector;
    }

    public function isDataEntryOfficer(): bool
    {
        return $this->role === UserRole::DataEntryOfficer;
    }

    public function isActive(): bool
    {
        return $this->employee_status === EmployeeStatus::Active;
    }

    public function hasRole(UserRole ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function managesUser(User $target): bool
    {
        if (! $this->isAreaScopedManager()) {
            return false;
        }

        if (! $target->isFieldCollector() && ! $target->isSalesManager()) {
            return false;
        }

        return $this->region_id === $target->region_id
            && $this->zone_id === $target->zone_id
            && $this->district_id === $target->district_id;
    }

    public function managesSalesRep(User $salesRep): bool
    {
        return $this->isAreaScopedManager()
            && $salesRep->isFieldCollector()
            && $this->managesUser($salesRep);
    }

    public static function normalizeUsername(?string $username): ?string
    {
        if ($username === null || trim($username) === '') {
            return null;
        }

        return strtoupper(trim($username));
    }

    public static function normalizePhone(?string $phone): ?string
    {
        if ($phone === null || trim($phone) === '') {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $phone);

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '251')) {
            return $digits;
        }

        if (str_starts_with($digits, '0')) {
            return '251'.substr($digits, 1);
        }

        return $digits;
    }

    public static function findByLoginIdentifier(string $identifier): ?self
    {
        $identifier = trim($identifier);

        if ($identifier === '') {
            return null;
        }

        $username = self::normalizeUsername($identifier);
        if ($username) {
            $user = static::query()->where('username', $username)->first();
            if ($user) {
                return $user;
            }
        }

        $phone = self::normalizePhone($identifier);
        if ($phone) {
            return static::query()->where('phone', $phone)->first();
        }

        return null;
    }

    protected static function booted(): void
    {
        static::saving(function (self $user) {
            if ($user->isDirty('username')) {
                $user->username = self::normalizeUsername($user->username);
            }

            if ($user->isDirty('phone')) {
                $user->phone = self::normalizePhone($user->phone);
            }
        });
    }
}
