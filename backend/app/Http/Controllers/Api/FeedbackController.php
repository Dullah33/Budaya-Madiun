<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'location_id'  => 'required|exists:locations,id',
            'visitor_name' => 'nullable|string|max:100',
            'rating'       => 'required|integer|min:1|max:5',
            'comment'      => 'nullable|string|max:1000',
        ]);

        $feedback = Feedback::create($request->all());

        return response()->json([
            'status'  => 'success',
            'message' => 'Ulasan berhasil dikirim, menunggu persetujuan.',
            'data'    => $feedback
        ], 201);
    }
}
