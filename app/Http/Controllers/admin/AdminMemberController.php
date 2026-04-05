<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminMemberController extends Controller
{
    public function index()
    {
        // Mengurutkan dari yang terbaru daftar agar mudah memantau
        $members = User::where('role', 'user')->latest()->get();

        return view('admin.member', compact('members'));
    }

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
        'courses' => 'nullable|array',
        'courses.*' => 'exists:courses,id',
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'user',
        'device_limit' => 1,
        'device_used' => 0
    ]);

    if ($request->has('courses')) {
        foreach ($request->courses as $courseId) {
            $course = \App\Models\Course::find($courseId);

            \App\Models\Transaksi::create([
                'user_id' => $user->id,
                'course_id' => $courseId,
                'package_name' => $course->nama_paket ?? $course->title ?? 'Paket',
                'harga' => $course->harga_diskon ?? $course->harga_asli ?? 0,
                'status' => 'success',
                'expired_at' => now()->addYears(10),
            ]);
        }
    }

    return back()->with('success', 'Member berhasil ditambahkan');
}

    public function update(Request $request, $id)
    {
        $member = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users')->ignore($member->id), // Agar email sendiri tidak dianggap duplikat
            ],
            'device_limit' => 'required|integer|min:1',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'device_limit' => $request->device_limit,
        ];

        // Update password hanya jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $member->update($data);

        return back()->with('success', 'Member berhasil diupdate');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        // Pastikan redirect ke route yang benar (sesuaikan nama routenya)
        return back()->with('success', 'Member berhasil dihapus.');
    }

    public function resetDevice($id)
    {
        $member = User::findOrFail($id);
        
        // Memaksa angka device kembali ke 0
        $member->update(['device_used' => 0]);

        return back()->with('success', 'Device ' . $member->name . ' berhasil direset menjadi 0');
    }
}