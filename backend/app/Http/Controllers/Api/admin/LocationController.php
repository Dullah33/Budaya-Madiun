<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        $locations = Location::withCount(['feedbacks', 'visitLogs'])->latest()->get();
        return response()->json(['status' => 'success', 'data' => $locations]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:255',
            'type'      => 'required|in:situs,kuliner',
            'language'  => 'in:id,en',
            'latitude'  => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $location = Location::create($request->all());
        return response()->json(['status' => 'success', 'data' => $location], 201);
    }

    public function show($id)
    {
        $location = Location::with(['media', 'qrCodes', 'feedbacks', 'foodSpecialties', 'quizzes'])->findOrFail($id);
        return response()->json(['status' => 'success', 'data' => $location]);
    }

    public function update(Request $request, $id)
    {
        $location = Location::findOrFail($id);
        $location->update($request->all());
        return response()->json(['status' => 'success', 'data' => $location]);
    }

    public function destroy($id)
    {
        Location::findOrFail($id)->delete();
        return response()->json(['status' => 'success', 'message' => 'Lokasi berhasil dihapus.']);
    }
}
