<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Course;
use App\Models\CourseLink;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = [
        'user_id',
        'course_id',
        'batch_id', // 🔥 WAJIB TAMBAH
        'package_name',
        'harga',
        'metode_pembayaran',
        'bukti_transfer',
        'status',
        'expired_at'
    ];

    protected $casts = [
        'expired_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI KE USER
    |--------------------------------------------------------------------------
    */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI KE COURSE
    |--------------------------------------------------------------------------
    */
    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI KE BATCH (course_links) 🔥
    |--------------------------------------------------------------------------
    */
    public function batch()
    {
        return $this->belongsTo(CourseLink::class, 'batch_id');
    }
}