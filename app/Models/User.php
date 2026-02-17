<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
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
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /**
     * Get the profile attributes for the user.
     */
    public function profile(): HasOne
    {
        return $this->hasOne(UserProfile::class);
    }

    /**
     * Get the roles assigned to the user.
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }

    /**
     * Get the catalog types associated to the user.
     */
    public function userTypes(): BelongsToMany
    {
        return $this->belongsToMany(UserType::class)->withTimestamps();
    }

    /**
     * Determine if the user can authenticate into the system.
     */
    public function canAccessSystem(): bool
    {
        return $this->profile?->can_access_system ?? true;
    }

    /**
     * Get all permission slugs assigned through user roles.
     *
     * @return list<string>
     */
    public function permissionSlugs(): array
    {
        $roles = $this->relationLoaded('roles')
            ? $this->roles->loadMissing('permissions:id,slug')
            : $this->roles()->with('permissions:id,slug')->get();

        return $roles
            ->pluck('permissions')
            ->flatten()
            ->pluck('slug')
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    /**
     * Determine if the user has a given permission.
     */
    public function hasPermission(string $permissionSlug): bool
    {
        return in_array($permissionSlug, $this->permissionSlugs(), true);
    }

    /**
     * Determine if the user has at least one of the provided permissions.
     *
     * @param  array<int, string>  $permissionSlugs
     */
    public function hasAnyPermission(array $permissionSlugs): bool
    {
        if ($permissionSlugs === []) {
            return true;
        }

        $availablePermissions = collect($this->permissionSlugs());

        return collect($permissionSlugs)
            ->contains(fn (string $permissionSlug): bool => $availablePermissions->contains($permissionSlug));
    }
}
