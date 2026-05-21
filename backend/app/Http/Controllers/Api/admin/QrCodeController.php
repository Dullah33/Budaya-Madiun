<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\QrCode;
use App\Models\Location;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode as QrCodeGenerator;

class QrCodeController extends Controller
{
    public function index()
    {
        $qrcodes = QrCode::with('location')->latest()->get();
        return response()->json(['status' => 'success', 'data' => $qrcodes]);
    }

    public function generate($location_id)
    {
        $location = Location::findOrFail($location_id);
        $code     = Str::uuid();
        $url      = config('app.frontend_url') . '/qr/' . $code;
        $path     = 'qrcodes/' . $code . '.svg';
        $fullPath = storage_path('app/public/' . $path);

        if (!file_exists(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0755, true);
        }

        QrCodeGenerator::format('svg')->size(300)->generate($url, $fullPath);

        $qr = QrCode::create([
            'location_id'   => $location->id,
            'qr_code'       => $code,
            'qr_image_path' => $path,
            'is_active'     => true,
        ]);

        return response()->json(['status' => 'success', 'data' => $qr], 201);
    }

    public function destroy($id)
    {
        $qr       = QrCode::findOrFail($id);
        $fullPath = storage_path('app/public/' . $qr->qr_image_path);
        if (file_exists($fullPath)) unlink($fullPath);
        $qr->delete();

        return response()->json(['status' => 'success', 'message' => 'QR Code berhasil dihapus.']);
    }
}
