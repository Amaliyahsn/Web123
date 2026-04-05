<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Materi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminMateriController extends Controller
{
    public function index()
    {
        $courses = Course::all();
        $materi = Materi::with('course')->latest()->get();

        return view('admin.materi', compact('courses', 'materi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'judul'     => 'required|string|max:255',
            'video_url' => 'nullable|string', // Diubah dari url ke string karena di form hanya minta ID
            'pdf'       => 'nullable|mimes:pdf|max:10000',
            'deskripsi' => 'nullable'
        ]);

        $pdfPath = null;
        if ($request->hasFile('pdf')) {
            $pdfPath = $request->file('pdf')->store('materi_pdf', 'public');
        }

        Materi::create([
            'course_id' => $request->course_id,
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'video_url' => $request->video_url,
            'pdf_url'   => $pdfPath,
            'urutan'    => Materi::where('course_id', $request->course_id)->count() + 1,
        ]);

        return redirect()->back()->with('success', 'Materi berhasil ditambahkan!');
    }

    /**
     * Fungsi Update untuk mengedit materi
     */
    public function update(Request $request, $id)
    {
        $materi = Materi::findOrFail($id);

        $request->validate([
            'judul'     => 'required|string|max:255',
            'video_url' => 'nullable|string',
            'pdf'       => 'nullable|mimes:pdf|max:10000',
            'deskripsi' => 'nullable'
        ]);

        $data = [
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'video_url' => $request->video_url,
        ];

        // Logika Ganti File PDF
        if ($request->hasFile('pdf')) {
            // Hapus PDF lama jika ada
            if ($materi->pdf_url && Storage::disk('public')->exists($materi->pdf_url)) {
                Storage::disk('public')->delete($materi->pdf_url);
            }
            // Upload PDF baru
            $data['pdf_url'] = $request->file('pdf')->store('materi_pdf', 'public');
        }

        $materi->update($data);

        return redirect()->back()->with('success', 'Materi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $materi = Materi::findOrFail($id);

        if ($materi->pdf_url && Storage::disk('public')->exists($materi->pdf_url)) {
            Storage::disk('public')->delete($materi->pdf_url);
        }

        $materi->delete();

        return redirect()->back()->with('success', 'Materi berhasil dihapus!');
    }
}