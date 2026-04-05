<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Materi extends Model
{
    use HasFactory;

    protected $table = 'materi';

    protected $fillable = [
        'course_id',
        'judul',
        'deskripsi',
        'video_url',
        'pdf_url',
        'urutan'
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function quizzes()
{
    return $this->hasMany(\App\Models\Quiz::class, 'module_id');
}

}
