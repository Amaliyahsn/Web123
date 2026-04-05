<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use App\Models\Transaksi;
use App\Notifications\NewParticipantRegistered;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\DB; // Ditambahkan untuk akses database langsung
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    /**
     * Tampilkan halaman register
     */ // Pastikan import ini di bagian atas

public function create()
{
    $courses = Course::all();
    
    $batches = DB::table('course_links')
        ->join('courses', 'course_links.course_id', '=', 'courses.id')
        ->select(
            'course_links.*',
            'courses.nama_paket',
            'courses.harga_diskon',
            'courses.harga_asli'
        )
        ->get();

    return view('auth.register', compact('courses', 'batches'));
}
    /**
     * Proses register
     */
    public function store(Request $request): RedirectResponse
    {
        // =========================
        // VALIDASI DASAR
        // =========================
        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password'  => ['required', 'confirmed', Rules\Password::defaults()],
            'course_id' => ['required', 'exists:courses,id'],
        ]);

        $course = Course::findOrFail($request->course_id);

        $finalPrice = ($course->harga_diskon && $course->harga_diskon > 0)
            ? $course->harga_diskon
            : $course->harga_asli;

        if ($finalPrice > 0) {
            $request->validate([
                'metode_pembayaran' => ['required'],
                'bukti_transfer'    => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            ]);
        }

        // =========================
        // BUAT USER
        // =========================
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user',
        ]);

        // =========================
        // DATA TRANSAKSI
        // =========================
        $transaksiData = [
            'user_id'      => $user->id,
            'course_id'    => $course->id,
            'batch_name'   => $request->batch_name, // Menyimpan nama batch
            'package_name' => $course->nama_paket,
            'harga'        => $finalPrice,
            'status'       => $finalPrice > 0 ? 'pending' : 'success',
        ];

        if ($finalPrice > 0) {
            $path = $request->file('bukti_transfer')
                ->store('bukti_transfer', 'public');

            $transaksiData['metode_pembayaran'] = $request->metode_pembayaran;
            $transaksiData['bukti_transfer']    = $path;
        }

        $transaksi = Transaksi::create($transaksiData);

        // =========================
        // NOTIFIKASI & LOGIN
        // =========================
        Notification::route('mail', env('ADMIN_EMAIL', 'amaliyahsyahidatunnimah27@gmail.com'))
            ->notify(new NewParticipantRegistered($user, $transaksi));

        event(new Registered($user));
        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Pendaftaran berhasil! Menunggu verifikasi admin.');
    }
}