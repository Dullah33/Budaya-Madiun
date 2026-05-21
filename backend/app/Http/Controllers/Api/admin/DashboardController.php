<?php
namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Location;
use App\Models\VisitLog;
use App\Models\Feedback;
use App\Models\QrCode;

class DashboardController extends Controller
{
    public function index()
    {
        $kunjunganPerHari = VisitLog::selectRaw('DATE(visited_at) as date, COUNT(*) as total')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->take(7)
            ->get();

        $lokasiTerpopuler = Location::withCount('visitLogs')
            ->orderBy('visit_logs_count', 'desc')
            ->take(5)
            ->get();

        return response()->json([
            'status' => 'success',
            'data'   => [
                'total_lokasi'      => Location::count(),
                'total_kunjungan'   => VisitLog::count(),
                'total_feedback'    => Feedback::where('is_approved', false)->count(),
                'total_qr'          => QrCode::count(),
                'kunjungan_per_hari' => $kunjunganPerHari,
                'lokasi_terpopuler' => $lokasiTerpopuler,
            ]
        ]);
    }
}