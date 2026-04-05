<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

class AdminCourseController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LIST COURSE
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        // 🔥 Load batch aktif supaya bisa ditampilkan di table
        $courses = Course::with('activeBatch')->get();

        return view('admin.courses.index', compact('courses'));
    }

    /*
    |--------------------------------------------------------------------------
    | EDIT COURSE
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        // 🔥 Load semua batch untuk dropdown
        $course = Course::with('links')->findOrFail($id);

        return view('admin.courses.edit', compact('course'));
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE COURSE (Harga + Batch)
    |--------------------------------------------------------------------------
    */
public function update(Request $request, $id)
{
    $request->validate([
        'nama_paket' => 'required|string|max:255',
        'sub_judul' => 'nullable|string|max:255',
        'harga_asli' => 'required|numeric|min:0',
        'harga_diskon' => 'nullable|numeric|min:0',
        'fitur' => 'nullable|array'
    ]);

    $course = Course::findOrFail($id);

    if ($request->harga_diskon && $request->harga_diskon >= $request->harga_asli) {
        return back()->with('error', 'Harga diskon harus lebih kecil dari harga asli.');
    }

    $course->update([
        'nama_paket' => $request->nama_paket,
        'sub_judul' => $request->sub_judul,
        'harga_asli' => $request->harga_asli,
        'harga_diskon' => $request->harga_diskon,
        'fitur' => array_values(array_filter($request->fitur ?? []))
    ]);

    return redirect()->route('admin.courses.index')
        ->with('success', 'Course berhasil diperbarui.');
}
}