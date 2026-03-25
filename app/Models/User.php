<?php

namespace App\Models;

use App\Notifications\VerifyEmailNotification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role',
        'is_admin',
        'is_active',
        'last_login',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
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
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
            'last_login' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $user): void {
            $user->normalizeAccessFields();
            $user->ensureRememberTokenValue();
        });
    }

    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new VerifyEmailNotification());
    }

    /**
     * Scope for active users
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for inactive users
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    /**
     * Check if user is active
     */
    public function isActive(): bool
    {
        return $this->is_active ?? true;
    }

    /**
     * Check if user has admin role.
     */
    public function isAdmin(): bool
    {
        return (bool) $this->is_admin || $this->role === 'admin' || $this->hasRole('admin');
    }

    public function syncAccessState(string $roleName): self
    {
        $normalizedRole = trim($roleName) ?: 'user';

        $this->forceFill([
            'role' => $normalizedRole,
            'is_admin' => $normalizedRole === 'admin',
        ]);

        if ($this->exists) {
            $this->saveQuietly();
        } else {
            $this->save();
        }

        $this->syncRoles([$normalizedRole]);

        return $this->refresh();
    }

    public function syncAccessStateFromRoles(): self
    {
        $roleName = $this->roles()->pluck('name')->first()
            ?? $this->role
            ?? ($this->is_admin ? 'admin' : 'user');

        $this->forceFill([
            'role' => $roleName,
            'is_admin' => $roleName === 'admin',
        ]);

        $this->ensureRememberTokenValue();
        $this->saveQuietly();

        return $this->refresh();
    }

    public function ensureRememberToken(): self
    {
        if ($this->ensureRememberTokenValue()) {
            $this->saveQuietly();
        }

        return $this;
    }

    /**
     * Get user initials
     */
    public function getInitialsAttribute(): string
    {
        $words = explode(' ', $this->name);
        $initials = '';
        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= mb_substr($word, 0, 1);
        }
        return mb_strtoupper($initials);
    }

    protected function normalizeAccessFields(): void
    {
        if ($this->isDirty('role') || blank($this->role)) {
            $roleName = trim((string) ($this->role ?: ($this->is_admin ? 'admin' : 'user')));
            $this->role = $roleName !== '' ? $roleName : 'user';
            $this->is_admin = $this->role === 'admin';

            return;
        }

        if ($this->isDirty('is_admin')) {
            $this->is_admin = (bool) $this->is_admin;

            if (blank($this->role) || $this->role === 'admin' || $this->is_admin) {
                $this->role = $this->is_admin ? 'admin' : 'user';
            }

            return;
        }

        $this->is_admin = (bool) ($this->is_admin ?? ($this->role === 'admin'));
    }

    protected function ensureRememberTokenValue(): bool
    {
        if (filled($this->remember_token)) {
            return false;
        }

        $this->setRememberToken(Str::random(60));

        return true;
    }
}
