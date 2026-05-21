<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\LocationMedia;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'location_id' => 'required|exists:locations,id',
            'type'        => 'required|in:photo,video,audio',
            'file'        => 'required|file|max:51200',
            'caption'     => 'nullable|string|max:255',
            'order'       => 'nullable|integer',
        ]);

        $path = $request->file('file')->store('media/' . $request->type, 'public');

        $media = LocationMedia::create([
            'location_id' => $request->location_id,
            'type'        => $request->type,
            'file_path'   => $path,
            'caption'     => $request->caption,
            'order'       => $request->order ?? 0,
        ]);

        return response()->json(['status' => 'success', 'data' => $media], 201);
    }

    public function destroy($id)
    {
        $media    = LocationMedia::findOrFail($id);
        $fullPath = storage_path('app/public/' . $media->file_path);
        if (file_exists($fullPath)) unlink($fullPath);
        $media->delete();

        return response()->json(['status' => 'success', 'message' => 'Media berhasil dihapus.']);
    }
}
