<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_PESERTA = 'peserta';

    public const ROLES = [
        self::ROLE_ADMIN,
        self::ROLE_PESERTA,
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'points_balance' => 0,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'points_balance',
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
            'points_balance' => 'integer',
        ];
    }

    /**
     * Determine whether the user has the given role.
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Determine whether the user is an admin.
     */
    public function isAdmin(): bool
    {
        return $this->hasRole(self::ROLE_ADMIN);
    }

    /**
     * Determine whether the user is a peserta.
     */
    public function isPeserta(): bool
    {
        return $this->hasRole(self::ROLE_PESERTA);
    }

    /**
     * Get the default dashboard route name for the user's role.
     */
    public function dashboardRouteName(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'admin.dashboard',
            default => 'peserta.dashboard',
        };
    }

    /**
     * Get all waste submissions owned by this user.
     */
    public function wasteSubmissions(): HasMany
    {
        return $this->hasMany(WasteSubmission::class, 'user_id');
    }

    /**
     * Get all point redemptions owned by this user.
     */
    public function pointRedemptions(): HasMany
    {
        return $this->hasMany(PointRedemption::class, 'user_id');
    }

    /**
     * Get all waste submissions verified by this admin user.
     */
    public function verifiedWasteSubmissions(): HasMany
    {
        return $this->hasMany(WasteSubmission::class, 'verified_by');
    }

    /**
     * Get all point redemptions processed by this admin user.
     */
    public function processedPointRedemptions(): HasMany
    {
        return $this->hasMany(PointRedemption::class, 'processed_by');
    }
}
