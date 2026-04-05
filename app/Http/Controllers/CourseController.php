<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Transaksi;
use App\Models\UserActivity;
use Illuminate\Http\Request;
use App\Models\Option;
use Carbon\Carbon; // Tambahkan ini jika ingin manipulasi waktu lebih lanjut
use App\Notifications\NewParticipantRegistered; // Jangan lupa import
use Illuminate\Support\Facades\Notification;

class CourseController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN DAFTAR KELAS
    |--------------------------------------------------------------------------
    */

public function index()
{
    $courses = Course::all();

    // Ambil semua transaksi aktif user
    $transactions = Transaksi::where('user_id', auth()->id())
        ->where('status', 'success')
        ->get()
        ->groupBy('course_id');

    // Mapping data tambahan per course
    $courseStatus = [];

    foreach ($courses as $course) {
        $userTransaksi = $transactions->get($course->id);

        if ($userTransaksi) {
            // Ambil transaksi terbaru
            $lastTransaction = $userTransaksi->sortByDesc('created_at')->first();

            $isExpired = $lastTransaction->expired_at 
                ? Carbon::parse($lastTransaction->expired_at)->isPast()
                : false;

            $courseStatus[$course->id] = [
                'isUnlocked' => true,
                'isExpired' => $isExpired,
                'expired_at' => $lastTransaction->expired_at
            ];
        } else {
            $courseStatus[$course->id] = [
                'isUnlocked' => false,
                'isExpired' => true,
                'expired_at' => null
            ];
        }
    }

    // Modal: hanya tampilkan yang BELUM aktif
    $userCourseIds = collect($courseStatus)
        ->filter(fn($c) => $c['isUnlocked'] && !$c['isExpired'])
        ->keys()
        ->toArray();

    $batches = \DB::table('course_links')
        ->join('courses', 'course_links.course_id', '=', 'courses.id')
        ->whereNotIn('course_links.course_id', $userCourseIds)
        ->get();

    return view('kursus.index', compact('courses', 'batches', 'courseStatus'));
}

    public function show(Request $request, $id)
{
    $course = Course::with([
        'modules.quizzes.questions'
    ])->findOrFail($id);

    // 🔒 Cek akses user
    $hasAccess = Transaksi::where('user_id', auth()->id())
        ->where('course_id', $id)
        ->where('status', 'success')
        ->where(function($query) {
            $query->whereNull('expired_at')
                  ->orWhere('expired_at', '>', now());
        })
        ->exists();

    if (!$hasAccess) {
        return redirect()
            ->route('kursus.index')
            ->with('error', 'Masa aktif akses kelas Anda telah berakhir.');
    }

    // 🔥 Ambil semua materi (modules)
    $materiList = $course->modules->sortBy('urutan');

    // 🔥 Tentukan materi aktif
    if ($request->has('materi')) {
        $currentModule = $materiList
            ->where('id', $request->materi)
            ->first();
    } else {
        $currentModule = $materiList->first();
    }

    if (!$currentModule) {
        return view('kursus.show', [
            'course' => $course,
            'currentModule' => null,
            'materiList' => []
        ]);
    }

    // 🔥 Simpan aktivitas
    UserActivity::create([
        'user_id' => auth()->id(),
        'course_id' => $course->id,
        'materi_id' => $currentModule->id,
        'activity_type' => 'buka_materi'
    ]);

    return view('kursus.show', compact('course', 'currentModule', 'materiList'));
}

    public function daftarKelas(Request $request)
{
    // 1. Validasi Input
    $request->validate([
        'course_id' => 'required|exists:courses,id',
        'metode_pembayaran' => 'required',
        'bukti_transfer' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    // 2. Upload Bukti Transfer
    $path = $request->file('bukti_transfer')->store('bukti_transfer', 'public');

    // 3. Buat Transaksi (Status 'pending' agar admin verifikasi dulu)
    $transaksi = Transaksi::create([
        'user_id' => auth()->id(),
        'course_id' => $request->course_id,
        'metode_pembayaran' => $request->metode_pembayaran,
        'bukti_transfer' => $path,
        'status' => 'pending', 
    ]);

    // 4. Kirim Notifikasi ke Admin
    // Pastikan env('ADMIN_EMAIL') sudah diset di file .env
    $adminEmail = env('ADMIN_EMAIL', 'amaliyahsyahidatunnimah27@gmail.com');
    
    Notification::route('mail', $adminEmail)
        ->notify(new NewParticipantRegistered(auth()->user(), $transaksi));

    return back()->with('success', 'Pendaftaran berhasil! Silakan tunggu konfirmasi dari admin.');
}
}