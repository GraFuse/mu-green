<?php

namespace App\Models;

use App\Enums\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'faculty_id',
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
            'password' => 'hashed',
            'role' => Role::class,
            'is_active' => 'boolean',
        ];
    }

    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === Role::MuSuperAdmin;
    }

    public function canAccessFaculty(?int $facultyId): bool
    {
        if ($this->role === Role::MuSuperAdmin || $this->role === Role::MuExecutive) {
            return true;
        }

        return $facultyId !== null && (int) $this->faculty_id === (int) $facultyId;
    }

    public function isReadOnly(): bool
    {
        return in_array($this->role, [Role::MuExecutive, Role::FacultyExecutive], true);
    }

    public function canEditFacultyData(): bool
    {
        return in_array($this->role, [Role::MuSuperAdmin, Role::FacultyStaff], true);
    }

    public function canManageUsers(): bool
    {
        return $this->role === Role::MuSuperAdmin || $this->role === Role::FacultyStaff;
    }

    public function canManageSystemSettings(): bool
    {
        return $this->role === Role::MuSuperAdmin;
    }
}
