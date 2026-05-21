<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\QrCode;
use App\Models\VisitLog;

class VisitLogController extends Controller
{
    public function scan($qr_code)
    {
        $qr = QrCode::where('qr_code', $qr_code)
            ->where('is_active', true)
            ->first();

        if (!$qr) {
            return response()->json([
                'status' => 'error',
                'message' => 'QR Code tidak ditemukan atau tidak aktif.'
            ], 404);
        }

        VisitLog::create([
            'qr_code_id'  => $qr->id,
            'location_id' => $qr->location_id,
            'ip_address'  => request()->ip(),
            'device_info' => request()->userAgent(),
        ]);

        return response()->json([
            'status'      => 'success',
            'location_id' => $qr->location_id
        ]);
    }
}
