<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\UserAnswer;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function show($id)
    {
        // Load kuis beserta soal dan pilihan jawabannya
        $quiz = Quiz::with('questions.options')->findOrFail($id);

        return view('kuis.show', compact('quiz'));
    }

    public function submit(Request $request, $id)
    {
        $quiz = Quiz::with('questions.options')->findOrFail($id);

        if (!$request->has('answers')) {
            return back()->with('error', 'Jawaban belum dipilih.');
        }

        $totalQuestion = $quiz->questions->count();
        $score = 0;
        $userAnswers = $request->input('answers'); // Ambil array jawaban user [question_id => option_id]

        // 1. Buat data Attempt (Percobaan)
        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => auth()->id(),
            'score' => 0,
            'total_question' => $totalQuestion
        ]);

        $reviewData = [];

        foreach ($quiz->questions as $question) {
            $selectedOptionId = $userAnswers[$question->id] ?? null;
            
            // Cari mana yang benar dari database
            $correctOption = $question->options->where('is_correct', 1)->first();
            $selectedOption = $question->options->where('id', $selectedOptionId)->first();

            // Hitung skor
            if ($selectedOption && $selectedOption->is_correct) {
                $score++;
            }

            // Simpan jawaban detail ke database
            if ($selectedOptionId) {
                UserAnswer::create([
                    'quiz_attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                    'option_id' => $selectedOptionId
                ]);
            }

            // Simpan data untuk review di halaman kuis
            $reviewData[$question->id] = [
                'selected_id' => $selectedOptionId,
                'correct_id' => $correctOption ? $correctOption->id : null,
                'is_correct' => $selectedOption ? $selectedOption->is_correct : false
            ];
        }

        // 2. Update skor akhir
        $attempt->update(['score' => $score]);

        // 3. Redirect kembali ke halaman kuis (show) dengan data review
        // Ini kuncinya agar ABC tetap muncul dan ada reviewnya
        return redirect()->route('kuis.show', $id)->with([
            'success' => 'Kuis berhasil dikirim!',
            'score' => $score,
            'total' => $totalQuestion,
            'review' => $reviewData // Data ini dipakai di Blade untuk mewarnai jawaban
        ]);
    }

    public function riwayat()
    {
        $attempts = QuizAttempt::with(['quiz.module.course'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('kuis.riwayat', compact('attempts'));
    }
}