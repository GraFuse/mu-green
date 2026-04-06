<?php

namespace App\Models;

use App\Enums\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'department_id',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    // ── Relationships ─────────────────────────────────────────────────────────

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function userRoles(): HasMany
    {
        return $this->hasMany(UserRole::class);
    }

    // ── Role helpers ──────────────────────────────────────────────────────────

    /** All Role enum cases assigned to this user (uses Eloquent lazy-load cache). */
    public function getRolesAttribute(): Collection
    {
        return $this->userRoles->map(fn (UserRole $ur) => $ur->role);
    }

    public function hasRole(Role $role): bool
    {
        return $this->userRoles->contains('role', $role);
    }

    public function hasAnyRole(Role ...$roles): bool
    {
        foreach ($roles as $role) {
            if ($this->hasRole($role)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Replace all current roles with the given set of Role enum values (strings).
     *
     * @param  string[]  $roleValues
     */
    public function syncRoles(array $roleValues): void
    {
        $this->userRoles()->delete();
        $this->unsetRelation('userRoles');

        foreach (array_unique($roleValues) as $value) {
            // Validate each value is a known Role
            if (Role::tryFrom($value) !== null) {
                $this->userRoles()->create(['role' => $value]);
            }
        }
    }

    // ── Permission gates ──────────────────────────────────────────────────────

    public function isDeveloper(): bool
    {
        return $this->hasRole(Role::Developer);
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasAnyRole(Role::Developer, Role::MuSuperAdmin);
    }

    public function canAccessDepartment(?int $departmentId): bool
    {
        if ($this->hasAnyRole(Role::Developer, Role::MuSuperAdmin, Role::MuExecutive)) {
            return true;
        }

        return $departmentId !== null && (int) $this->department_id === (int) $departmentId;
    }

    /** Read-only users can view but not create/edit/delete data. */
    public function isReadOnly(): bool
    {
        // If user has any write-capable role → not read-only
        return ! $this->hasAnyRole(Role::Developer, Role::MuSuperAdmin, Role::FacultyStaff);
    }

    public function canEditFacultyData(): bool
    {
        return $this->hasAnyRole(Role::Developer, Role::MuSuperAdmin, Role::FacultyStaff);
    }

    public function canManageUsers(): bool
    {
        return $this->hasAnyRole(Role::Developer, Role::MuSuperAdmin, Role::FacultyStaff);
    }

    public function canManageSystemSettings(): bool
    {
        return $this->hasAnyRole(Role::Developer, Role::MuSuperAdmin);
    }
}
