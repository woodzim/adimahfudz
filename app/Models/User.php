<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_superadmin',
        'phone',
        'avatar',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_superadmin' => 'boolean',
    ];

    // Add this relationship
    public function news()
    {
        return $this->hasMany(News::class, 'author_id');
    }

    // Password reset requests relationship
    public function passwordResetRequests()
    {
        return $this->hasMany(PasswordResetRequest::class);
    }

    // Helper methods - Keep these for backward compatibility
    public function isSuperAdmin()
    {
        return $this->hasRole('super-admin') || $this->is_superadmin === true || $this->is_superadmin === 1;
    }

    public function isAdmin()
    {
        return $this->hasRole('admin') || $this->role === 'admin';
    }

    public function isWriter()
    {
        return $this->hasRole('writer') || $this->role === 'writer';
    }

    // Optional: Auto-sync role with Spatie
    protected static function booted()
    {
        static::created(function ($user) {
            if ($user->role) {
                $user->syncRoles([$user->role]);
            }
        });

        static::updated(function ($user) {
            if ($user->isDirty('role')) {
                $user->syncRoles([$user->role]);
            }
        });
    }
}