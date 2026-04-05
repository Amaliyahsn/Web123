<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        try {
            $request->authenticate();
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->with('login_error', 'Email atau password yang Anda masukkan salah.');
        }

        $request->session()->regenerate();

        // 🔥 HAPUS redirect lama biar tidak nyasar
        $request->session()->forget('url.intended');

        $user = Auth::user();

        // ===============================
        // 🚀 ADMIN (BEBAS)
        // ===============================
        if ($user->role === 'admin') {

            $user->update([
                'last_activity' => now()
            ]);

            // 🔥 FIX: langsung ke dashboard admin
            return redirect()->route('admin.dashboard');
        }

        // ===============================
        // 👤 MEMBER
        // ===============================

        // 🔥 RESET jika idle
        if ($user->last_activity && $user->last_activity < now()->subSeconds(30)) {
            $user->device_tokens = null;
            $user->device_used = 0;
        }

        // 🔐 Generate device token
        $deviceToken = md5($request->userAgent());

        // Ambil device lama
        $devices = $user->device_tokens
            ? json_decode($user->device_tokens, true)
            : [];

        // Jika device belum terdaftar
        if (!in_array($deviceToken, $devices)) {

            // 🚫 CEK LIMIT
            if (count($devices) >= $user->device_limit) {

                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return back()->withErrors([
                    'email' => 'Akses ditolak. Anda telah mencapai batas maksimal '
                        . $user->device_limit . ' perangkat.'
                ]);
            }

            // Tambahkan device baru
            $devices[] = $deviceToken;
        }

        // 🔥 SIMPAN FINAL
        $user->update([
            'device_tokens' => json_encode($devices),
            'device_used' => count($devices),
            'last_activity' => now()
        ]);

        // 🔥 FIX: arahkan member ke halaman kursus
        return redirect()->route('kursus.index');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user) {
            $user->update([
                'device_tokens' => null,
                'device_used' => 0,
                'last_activity' => null
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}