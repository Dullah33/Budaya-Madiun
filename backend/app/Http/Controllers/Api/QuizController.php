<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use App\Models\QuizResult;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index(Request $request)
    {
        $query = Quiz::query();

        if ($request->location_id) {
            $query->where('location_id', $request->location_id);
        }

        $quizzes = $query->inRandomOrder()->take(10)->get()
            ->map(fn($q) => [
                'id'       => $q->id,
                'question' => $q->question,
                'option_a' => $q->option_a,
                'option_b' => $q->option_b,
                'option_c' => $q->option_c,
                'option_d' => $q->option_d,
            ]);

        return response()->json([
            'status' => 'success',
            'data'   => $quizzes
        ]);
    }

    public function submit(Request $request)
    {
        $request->validate([
            'answers'      => 'required|array',
            'visitor_name' => 'nullable|string|max:100',
            'location_id'  => 'nullable|exists:locations,id',
        ]);

        $quizIds = array_keys($request->answers);
        $quizzes = Quiz::whereIn('id', $quizIds)->get()->keyBy('id');

        $score = 0;
        foreach ($request->answers as $id => $answer) {
            if (isset($quizzes[$id]) && $quizzes[$id]->correct_answer === $answer) {
                $score++;
            }
        }

        QuizResult::create([
            'visitor_name'    => $request->visitor_name,
            'score'           => $score,
            'total_questions' => count($quizIds),
            'location_id'     => $request->location_id,
        ]);

        return response()->json([
            'status' => 'success',
            'score'  => $score,
            'total'  => count($quizIds),
        ]);
    }
}
