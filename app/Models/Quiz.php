<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    use HasFactory;

    protected $fillable = ['module_id','title'];

    // 🔹 Relasi ke Materi (module)
    public function module()
    {
        return $this->belongsTo(Materi::class, 'module_id');
    }

    // 🔹 Relasi ke Soal
    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    // 🔹 Relasi ke Attempt
    public function attempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function quiz()
{
    return $this->belongsTo(Quiz::class);
}

}
