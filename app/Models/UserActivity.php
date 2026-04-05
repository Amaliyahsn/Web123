<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserActivity extends Model
{
    protected $fillable = [
        'user_id',
        'course_id',
        'materi_id',
        'activity_type'
    ];

    public function materi()
    {
        return $this->belongsTo(Materi::class);
    }
}
