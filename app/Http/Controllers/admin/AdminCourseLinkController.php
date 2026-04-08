<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseLink;
use Illuminate\Http\Request;

class AdminCourseLinkController extends Controller
{
    public function index()
    {
        $courses = Course::with(['links' => function ($query) {
            $query->latest();
        }])->get();

        return view('admin.course-links', compact('courses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'batch_name' => 'required|string|max:255',
            'whatsapp_link' => 'required|url',
            'open_at' => 'nullable|date',
            'close_at' => 'nullable|date|after_or_equal:open_at',
        ]);

        CourseLink::create([
            'course_id' => $request->course_id,
            'batch_name' => $request->batch_name,
            'whatsapp_link' => $request->whatsapp_link,
            'open_at' => $request->open_at,
            'close_at' => $request->close_at,
            'is_active' => 0,
        ]);

        return back()->with('success', 'Batch berhasil dibuat.');
    }

    public function activate($id)
    {
        $link = CourseLink::findOrFail($id);

        // nonaktifkan semua batch di course ini
        CourseLink::where('course_id', $link->course_id)
            ->update(['is_active' => 0]);

        // aktifkan batch yang dipilih
        $link->update([
            'is_active' => 1
        ]);

        // 🔥 TAMBAHAN PENTING (INI YANG SEBELUMNYA GAK ADA)
        Course::where('id', $link->course_id)
            ->update([
                'current_batch_id' => $link->id
            ]);

        return back()->with('success', 'Batch berhasil diaktifkan.');
    }

    public function deactivate($id)
    {
        $link = CourseLink::findOrFail($id);

        $link->update([
            'is_active' => 0
        ]);

        return back()->with('success', 'Batch berhasil dinonaktifkan.');
    }

    public function update(Request $request, $id)
    {
        $link = CourseLink::findOrFail($id);

        $request->validate([
            'batch_name' => 'required|string|max:255',
            'whatsapp_link' => 'required|url',
            'open_at' => 'nullable|date',
            'close_at' => 'nullable|date|after_or_equal:open_at',
        ]);

        $link->update([
            'batch_name' => $request->batch_name,
            'whatsapp_link' => $request->whatsapp_link,
            'open_at' => $request->open_at,
            'close_at' => $request->close_at,
        ]);

        return back()->with('success', 'Batch berhasil diperbarui.');
    }
}