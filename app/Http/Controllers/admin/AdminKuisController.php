<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Option;
use App\Models\Course;
use App\Models\Materi;

class AdminKuisController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | LIST HALAMAN KUIS
    |--------------------------------------------------------------------------
    */
 public function index()
{
    $courses = Course::with('modules')->get();

    $quizzes = Quiz::with(['module.course', 'attempts'])->latest()->get();

    return view('admin.kuis', compact('courses', 'quizzes'));
}



    /*
    |--------------------------------------------------------------------------
    | SIMPAN KUIS
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            // ⚠️ SESUAIKAN DENGAN NAMA TABEL MATERI KAMU
            'module_id' => 'required|exists:materi,id',
            'title' => 'required|string|max:255',
            'questions' => 'required|array|min:1',
        ]);

        // Buat quiz
        $quiz = Quiz::create([
            'module_id' => $request->module_id,
            'title'     => $request->title
        ]);

        foreach ($request->questions as $qIndex => $questionText) {

            // Skip jika kosong
            if (!$questionText) continue;

            $question = Question::create([
                'quiz_id' => $quiz->id,
                'question' => $questionText
            ]);

            // Pastikan options tersedia
            if (isset($request->options[$qIndex]) && is_array($request->options[$qIndex])) {

                foreach ($request->options[$qIndex] as $oIndex => $optionText) {

                    if (!$optionText) continue;

                    Option::create([
                        'question_id' => $question->id,
                        'option_text' => $optionText,
                        'is_correct'  =>
                            isset($request->correct[$qIndex]) &&
                            $request->correct[$qIndex] == $oIndex
                                ? 1 : 0
                    ]);
                }
            }
        }

        return redirect()
            ->route('admin.kuis.index')
            ->with('success', 'Kuis berhasil dibuat');
    }


    /*
    |--------------------------------------------------------------------------
    | HALAMAN HASIL KUIS
    |--------------------------------------------------------------------------
    */
    public function result($id)
    {
        $quiz = Quiz::with('module', 'attempts.user')
                    ->findOrFail($id);

        return view('admin.kuis_result', compact('quiz'));
    }
    
    public function detail($id)
{
    $attempt = \App\Models\QuizAttempt::with([
        'user',
        'answers.question'
    ])->findOrFail($id);

    return view('admin.kuis.detail', compact('attempt'));
}


public function edit($id)
{
    $quiz = Quiz::with(['questions.options', 'module'])->findOrFail($id);
    $courses = Course::with('modules')->get();

    return view('admin.kuis_edit', compact('quiz', 'courses'));
}

public function update(Request $request, $id)
{
    $request->validate([
        'module_id' => 'required|exists:materi,id',
        'title' => 'required|string|max:255',
        'questions' => 'required|array|min:1',
    ]);

    $quiz = Quiz::with(['questions.options'])->findOrFail($id);

    $quiz->update([
        'module_id' => $request->module_id,
        'title' => $request->title,
    ]);

    // Hapus soal lama beserta opsinya
    foreach ($quiz->questions as $question) {
        $question->options()->delete();
    }
    $quiz->questions()->delete();

    // Simpan ulang soal & opsi baru
    foreach ($request->questions as $qIndex => $questionText) {
        if (!$questionText) continue;

        $question = Question::create([
            'quiz_id' => $quiz->id,
            'question' => $questionText
        ]);

        if (isset($request->options[$qIndex]) && is_array($request->options[$qIndex])) {
            foreach ($request->options[$qIndex] as $oIndex => $optionText) {
                if (!$optionText) continue;

                Option::create([
                    'question_id' => $question->id,
                    'option_text' => $optionText,
                    'is_correct' => isset($request->correct[$qIndex]) && $request->correct[$qIndex] == $oIndex ? 1 : 0
                ]);
            }
        }
    }

    return redirect()
        ->route('admin.kuis.index')
        ->with('success', 'Kuis berhasil diperbarui');
}
    /*
    |--------------------------------------------------------------------------
    | HAPUS KUIS
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        $quiz = Quiz::findOrFail($id);
        $quiz->delete();

        return back()->with('success', 'Kuis berhasil dihapus');
    }
}
