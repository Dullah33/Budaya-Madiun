<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::with('location')->latest()->get();
        return response()->json(['status' => 'success', 'data' => $quizzes]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'question'       => 'required|string',
            'option_a'       => 'required|string|max:255',
            'option_b'       => 'required|string|max:255',
            'option_c'       => 'required|string|max:255',
            'option_d'       => 'required|string|max:255',
            'correct_answer' => 'required|in:a,b,c,d',
            'location_id'    => 'nullable|exists:locations,id',
        ]);

        $quiz = Quiz::create($request->all());
        return response()->json(['status' => 'success', 'data' => $quiz], 201);
    }

    public function update(Request $request, $id)
    {
        $quiz = Quiz::findOrFail($id);
        $quiz->update($request->all());
        return response()->json(['status' => 'success', 'data' => $quiz]);
    }

    public function destroy($id)
    {
        Quiz::findOrFail($id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Soal berhasil dihapus.']);
    }
}
