<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Course;

class CourseLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'batch_name',
        'whatsapp_link',
        'is_active',
        'open_at',
        'close_at',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'open_at' => 'datetime',
        'close_at' => 'datetime',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
}