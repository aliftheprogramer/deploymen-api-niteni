<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasApiTokens;

    // --- Role Constants Definition ---
    public const ROLE_FARMER = 'farmer';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_PARTNER = 'partner';

    public const ROLES = [
        self::ROLE_FARMER,
        self::ROLE_ADMIN,
        self::ROLE_PARTNER,
    ];
    // --- End of Constants Definition ---


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_number', // <-- Tambahkan ini
        'role',         // <-- Tambahkan ini
        'address',      // <-- Tambahkan ini
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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
        ];
    }

    // Relationships
    public function fields(): HasMany
    {
        return $this->hasMany(Field::class);
    }
    
    public function coordinatedCrops(): HasMany
    {
        return $this->hasMany(Crop::class, 'field_coordinator_id');
    }
}