<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    // Tabel Utama Kursus
    Schema::create('courses', function (Blueprint $table) {
        $table->id();
        $table->string('nama_paket');
        $table->string('sub_judul');
        $table->string('image_url')->nullable();
        $table->timestamps();
    });

    // Tabel Materi/Modul
    Schema::create('modules', function (Blueprint $table) {
        $table->id();
        $table->foreignId('course_id')->constrained()->onDelete('cascade');
        $table->string('title');
        $table->string('video_id'); // ID YouTube
        $table->text('content');
        $table->timestamps();
    });

    // Tabel Pivot Akses User (Ini yang menentukan Aktif/Tidak)
    Schema::create('course_user', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained();
        $table->foreignId('course_id')->constrained();
        $table->timestamps();
    });
}
};
