<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\User;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NewParticipantRegistered;

class CheckoutController extends Controller
{
    // ==============================
    // TAMPIL HALAMAN CHECKOUT
    // ==============================
    public function show($id)
    {
        $course = Course::findOrFail($id);
        return view('checkout', compact('course'));
    }

    // ==============================
    // PROSES CHECKOUT
    // ==============================
    public function store(Request $request, $id)
    {
        $course = Course::findOrFail($id);

        // Ambil harga final (diskon jika ada)
        $finalPrice = ($course->harga_diskon && $course->harga_diskon > 0)
            ? $course->harga_diskon
            : $course->harga_asli;

        // ===============================
        // VALIDASI DASAR (SELALU WAJIB)
        // ===============================
        $rules = [
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ];

        // ===============================
        // TAMBAH VALIDASI JIKA BERBAYAR
        // ===============================
        if ($finalPrice > 0) {
            $rules['metode_pembayaran'] = 'required|string';
            $rules['bukti_transfer']    = 'required|image|mimes:jpeg,png,jpg|max:2048';
        }

        $request->validate($rules);

        // ===============================
        // BUAT USER
        // ===============================
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'user',
        ]);

        // ===============================
        // JIKA BERBAYAR
        // ===============================
        if ($finalPrice > 0) {

            $nama_file = null;

            if ($request->hasFile('bukti_transfer')) {
                $file = $request->file('bukti_transfer');
                $nama_file = time() . '_' . str_replace(' ', '_', $request->name) . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('bukti_transfer'), $nama_file);
            }

            $transaksi = Transaksi::create([
                'user_id'           => $user->id,
                'course_id'         => $course->id,
                'package_name'      => $course->nama_paket,
                'harga'             => $finalPrice,
                'metode_pembayaran' => $request->metode_pembayaran,
                'bukti_transfer'    => $nama_file,
                'status'            => 'pending'
            ]);

        }
        // ===============================
        // JIKA GRATIS
        // ===============================
        else {

            $transaksi = Transaksi::create([
                'user_id'      => $user->id,
                'course_id'    => $course->id,
                'package_name' => $course->nama_paket,
                'harga'        => 0,
                'status'       => 'approved'
            ]);

            // 🔥 AKTIFKAN AKSES KELAS
            $user->courses()->attach($course->id, [
                'status'       => 'active',
                'expired_at'   => null,
                'transaksi_id' => $transaksi->id,
            ]);
        }

        // 🔥 KIRIM NOTIFIKASI KE ADMIN
        Notification::route('mail', env('ADMIN_EMAIL', 'amaliyahsyahidatunnimah27@gmail.com'))
            ->notify(new NewParticipantRegistered($user, $transaksi));

        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Pendaftaran berhasil!');
    }

    // ==============================
    // DAFTAR KELAS (USER SUDAH LOGIN)
    // ==============================
    public function daftarKelas(Request $request)
    {
        $course = Course::findOrFail($request->course_id);

        $finalPrice = ($course->harga_diskon && $course->harga_diskon > 0)
            ? $course->harga_diskon
            : $course->harga_asli;

        $rules = [
            'course_id' => 'required',
        ];

        if ($finalPrice > 0) {
            $rules['metode_pembayaran'] = 'required|string';
            $rules['bukti_transfer']    = 'required|image|mimes:jpeg,png,jpg|max:2048';
        }

        $request->validate($rules);

        if ($finalPrice > 0) {

            $path = $request->file('bukti_transfer')->store('bukti_transfer', 'public');

            $transaksi = Transaksi::create([
                'user_id'           => auth()->id(),
                'course_id'         => $course->id,
                'package_name'      => $course->nama_paket,
                'harga'             => $finalPrice,
                'metode_pembayaran' => $request->metode_pembayaran,
                'bukti_transfer'    => $path,
                'status'            => 'pending'
            ]);

        } else {

            $transaksi = Transaksi::create([
                'user_id'      => auth()->id(),
                'course_id'    => $course->id,
                'package_name' => $course->nama_paket,
                'harga'        => 0,
                'status'       => 'approved'
            ]);

            // Optional: kalau kelas gratis dari user login juga langsung aktif
            $user = auth()->user();

            if (!$user->courses()->where('course_id', $course->id)->exists()) {
                $user->courses()->attach($course->id, [
                    'status'       => 'active',
                    'expired_at'   => null,
                    'transaksi_id' => $transaksi->id,
                ]);
            }
        }

        // 🔥 KIRIM NOTIFIKASI KE ADMIN
        Notification::route('mail', env('ADMIN_EMAIL', 'amaliyahsyahidatunnimah27@gmail.com'))
            ->notify(new NewParticipantRegistered(auth()->user(), $transaksi));

        return back()->with('success', 'Berhasil daftar kelas.');
    }
}