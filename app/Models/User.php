<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // <--- PENTING BUAT API

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role', 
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
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            // 'password' => 'hashed', // <--- SAYA BIARKAN MATI SESUAI REQUEST MAS (Agar tidak double hash)
        ];
    }

    // ========================================================
    // TAMBAHAN RELASI (SUPAYA API LOGIN BISA BACA PROFIL)
    // ========================================================

    // Relasi: 1 User Login -> 1 Data Atlet
    public function atlet()
    {
        return $this->hasOne(Atlet::class, 'user_id');
    }

    /** Children linked to this guardian account; legacy athlete accounts remain supported. */
    public function athletes()
    {
        return $this->belongsToMany(Atlet::class, 'wali_atlet', 'user_id', 'atlet_id')->withTimestamps();
    }

    // Relasi: 1 User Login -> 1 Data Pelatih
    public function pelatih()
    {
        return $this->hasOne(Pelatih::class, 'user_id');
    }
}
