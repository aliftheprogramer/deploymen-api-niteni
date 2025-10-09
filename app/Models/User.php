<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // --- Definisi Konstanta untuk Peran (Role) ---
    public const ROLE_FARMER = 'farmer';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_PARTNER = 'partner';

    public const ROLES = [
        self::ROLE_FARMER,
        self::ROLE_ADMIN,
        self::ROLE_PARTNER,
    ];
    // --- Akhir Definisi Konstanta ---

    // --- Definisi Konstanta untuk Status ---
    public const STATUS_PENDING = 'pending';
    public const STATUS_VERIFIED = 'verified';
    public const STATUS_REJECTED = 'rejected';

    public const STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_VERIFIED,
        self::STATUS_REJECTED,
    ];
    // --- Akhir Definisi Konstanta ---

    /**
     * Atribut yang dapat diisi secara massal (mass assignable).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_number',
        'role',
        'status',
        'address',
    ];

    /**
     * Atribut yang harus disembunyikan saat serialisasi.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Atribut yang harus di-cast ke tipe data tertentu.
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

    /**
     * Mendapatkan semua lahan (fields) yang dimiliki oleh pengguna ini.
     */
    public function fields(): HasMany
    {
        return $this->hasMany(Field::class, 'user_id', 'id');
    }

    /**
     * Mendapatkan semua persemaian (nurseries) yang dibuat oleh pengguna ini.
     */
    public function nurseries(): HasMany
    {
        return $this->hasMany(Nursery::class, 'user_id', 'id');
    }

    /**
     * Mendapatkan semua tanaman (crops) di mana pengguna ini menjadi koordinator.
     */
    public function coordinatedCrops(): HasMany
    {
        return $this->hasMany(Crop::class, 'field_coordinator_id', 'id');
    }
}