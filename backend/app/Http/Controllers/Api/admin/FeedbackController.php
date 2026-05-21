<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;

class FeedbackController extends Controller
{
    public function index()
    {
        $feedbacks = Feedback::with('location')->latest()->get();
        return response()->json(['status' => 'success', 'data' => $feedbacks]);
    }

    public function approve($id)
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->update(['is_approved' => true]);
        return response()->json(['status' => 'success', 'message' => 'Ulasan disetujui.']);
    }

    public function destroy($id)
    {
        Feedback::findOrFail($id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Ulasan dihapus.']);
    }
}
