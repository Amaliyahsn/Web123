<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MemberProfileController extends Controller
{
    public function index()
    {
        return view('profile.index');
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        // 1. Validasi hanya untuk name dan password
        $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'nullable|min:6'
        ]);

        // 2. Update Nama
        $user->name = $request->name;

        // 3. Update Password jika diisi
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        // 4. Simpan ke database
        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}