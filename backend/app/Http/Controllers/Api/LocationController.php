<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index(Request $request)
    {
        $query = Location::with(['media', 'feedbacks' => fn($q) => $q->where('is_approved', true)])
            ->withCount('visitLogs')
            ->where('is_active', true);

        if ($request->type && $request->type !== 'semua') {
            $query->where('type', $request->type);
        }

        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        return response()->json([
            'status' => 'success',
            'data' => $query->latest()->get()
        ]);
    }

    public function show($id)
    {
        $location = Location::with([
            'media',
            'foodSpecialties',
            'quizzes',
            'feedbacks' => fn($q) => $q->where('is_approved', true)->latest(),
            'qrCodes' => fn($q) => $q->where('is_active', true)
        ])->where('is_active', true)->findOrFail($id);

        $nearby = Location::where('type', $location->type)
            ->where('id', '!=', $id)
            ->where('is_active', true)
            ->take(4)->get();

        return response()->json([
            'status' => 'success',
            'data' => $location,
            'nearby' => $nearby
        ]);
    }
}
