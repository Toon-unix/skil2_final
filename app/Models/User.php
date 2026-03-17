<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Cashier\Billable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use Billable, HasFactory, Notifiable, TwoFactorAuthenticatable;

    protected $primaryKey = 'userId';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'userName',
        'email',
        'password',
        'isAdmin',
        'isFarmer',
        'phoneNumber',
        'userNameTelegram',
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
            'isAdmin' => 'boolean',
            'isFarmer' => 'boolean',
            'trial_ends_at' => 'datetime',
        ];
    }

    public function farm(): HasOne
    {
        return $this->hasOne(Farm::class, 'userId', 'userId');
    }

    public function farms(): HasMany
    {
        return $this->hasMany(Farm::class, 'userId', 'userId');
    }

    public function productOffers(): HasMany
    {
        return $this->hasMany(UserProduct::class, 'userId', 'userId');
    }

    public function isClient(): bool
    {
        return ! $this->isAdmin && ! $this->isFarmer;
    }

    public function getNameAttribute(): string
    {
        return (string) ($this->attributes['userName'] ?? '');
    }

    public function setNameAttribute(string $value): void
    {
        $this->attributes['userName'] = $value;
    }

    public function getIdAttribute(): ?int
    {
        return $this->attributes['userId'] ?? null;
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->userName)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }
}
