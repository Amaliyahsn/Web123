<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

   protected $fillable = [
    'name',
    'email',
    'password',
    'role',
    'device_limit',
    'device_used',
    'device_tokens', // TAMBAHKAN INI
];


    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // ===============================
    // RELASI TRANSAKSI
    // ===============================
    public function transaksi()
    {
        return $this->hasMany(Transaksi::class, 'user_id');
    }

    // ===============================
    // RELASI KELAS (PIVOT)
    // ===============================
    public function courses()
    {
        return $this->belongsToMany(Course::class, 'course_user')
                    ->withPivot('expired_at', 'status', 'transaksi_id')
                    ->withTimestamps();
    }


    public function sendPasswordResetNotification($token)
{
    $this->notify(new \App\Notifications\ResetPasswordNotification($token));
}

    
}
