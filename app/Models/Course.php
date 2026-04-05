<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Materi;
use App\Models\User;
use App\Models\CourseLink;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_paket',
        'sub_judul',
        'harga_asli',
        'harga_diskon',
        'fitur',
        'is_featured',
        'current_batch_id'
    ];

    // 🔥 WAJIB supaya fitur otomatis jadi array
    protected $casts = [
        'fitur' => 'array',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI KE MATERI
    |--------------------------------------------------------------------------
    */
    public function materi()
    {
        return $this->hasMany(Materi::class, 'course_id');
    }

    /*
    |--------------------------------------------------------------------------
    | RELASI KE USER (PIVOT course_user)
    |--------------------------------------------------------------------------
    */
    public function users()
    {
        return $this->belongsToMany(User::class, 'course_user')
                    ->withPivot('expired_at', 'status', 'transaksi_id')
                    ->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | SEMUA BATCH (course_links)
    |--------------------------------------------------------------------------
    */
    public function links()
    {
        return $this->hasMany(CourseLink::class, 'course_id');
    }

    /*
    |--------------------------------------------------------------------------
    | BATCH YANG SEDANG AKTIF
    |--------------------------------------------------------------------------
    */
    public function activeBatch()
    {
        return $this->belongsTo(CourseLink::class, 'current_batch_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ALIAS MODULES (kompatibilitas lama)
    |--------------------------------------------------------------------------
    */
    public function modules()
    {
        return $this->hasMany(Materi::class, 'course_id');
    }

    /*
|--------------------------------------------------------------------------
| RELASI KE TRANSAKSI
|--------------------------------------------------------------------------
*/
public function transaksi()
{
    return $this->hasMany(\App\Models\Transaksi::class, 'course_id');
}
}