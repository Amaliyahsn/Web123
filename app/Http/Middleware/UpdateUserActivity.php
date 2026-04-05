<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class UpdateUserActivity
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check()) {

            $user = auth()->user();

            // =========================
            // 🚀 ADMIN (LEWAT SAJA)
            // =========================
            if ($user->role === 'admin') {
                $user->last_activity = now();
                $user->save();

                return $next($request);
            }

            // =========================
            // 👤 MEMBER
            // =========================

            // ⏱️ kalau idle > 30 detik
            if ($user->last_activity && $user->last_activity < now()->subSeconds(30)) {
                $user->device_tokens = null;
                $user->device_used = 0;
            }

            // update aktivitas
            $user->last_activity = now();
            $user->save();
        }

        return $next($request);
    }
}