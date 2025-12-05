<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    // use SoftDeletes;
    use HasApiTokens, HasFactory, Notifiable, HasRoles;
    protected $table = 'users';
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'pin',
        'role',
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
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Menghindari hashing password saat disimpan
    public static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            // Jika password di-set, pastikan password tidak di-hash
            if ($user->password) {
                $user->password = $user->password;
            }
        });
    }

    // Atur fungsi untuk autentikasi jika diperlukan
    public function getAuthPassword()
    {
        return $this->password; // Tidak ada hashing untuk password
    }

    public function isToko()
    {
        return $this->role === 'toko';
    }
}