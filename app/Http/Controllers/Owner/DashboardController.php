<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservation;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // =====================
        // ONLY APPROVED
        // =====================

        $query = Reservation::with(['service', 'user'])
            ->where('status', 'approved');

        // =====================
        // FILTER DATE
        // =====================

        if ($request->from && $request->to) {

            $query->whereBetween(
                'reservation_date',
                [$request->from, $request->to]
            );
        }

        $reservations = $query->get();

        // =====================
        // TOTAL DATA
        // =====================

        $totalReservasi = $reservations->count();

        $totalPendapatan = $reservations->sum(function ($r) {

            return $r->service->price ?? 0;
        });

        // =====================
        // DAILY CHART
        // =====================

        $dailyChart = $reservations
            ->groupBy('reservation_date')
            ->map(function ($rows) {

                return $rows->count();
            });

        // =====================
        // WEEKLY CHART
        // =====================

        $weeklyChart = $reservations
            ->groupBy(function ($r) {

                return date(
                    'Y-W',
                    strtotime($r->reservation_date)
                );
            })
            ->map(function ($rows) {

                return $rows->count();
            });

        // =====================
        // TOP USER
        // =====================

        $topUsers = $reservations
            ->groupBy('user_id')
            ->map(function ($rows) {

                return [

                    'name' =>
                        $rows->first()->user->name ?? '-',

                    'total' =>
                        $rows->count()
                ];
            })
            ->sortByDesc('total')
            ->take(5);

        // =====================
        // PREDICTION
        // =====================

        $days = count($dailyChart);

        $avgDaily = $days
            ? ($totalPendapatan / $days)
            : 0;

        $prediksi = $avgDaily * 30;

        // =====================
        // TREND
        // =====================

        $trendData = $dailyChart->values();

        $trendLine = [];

        if ($trendData->count()) {

            $avg = $trendData->avg();

            foreach ($trendData as $value) {

                $trendLine[] =
                    round(($value + $avg) / 2);
            }
        }

        // =====================
        // INSIGHT
        // =====================

        $insight =
            "📊 Pendapatan stabil";

        $rekomendasi =
            "💡 Pertahankan kualitas layanan";

        if ($totalReservasi < 5) {

            $insight =
                "⚠️ Reservasi approved rendah";

            $rekomendasi =
                "💡 Buat promo atau diskon";
        }

        if ($totalPendapatan > 2000000) {

            $insight =
                "🔥 Performa bisnis sangat baik";

            $rekomendasi =
                "💡 Tambahkan paket premium";
        }

        // =====================
        // NOTIFICATIONS
        // =====================

        $notifications = [];

        if ($totalReservasi < 5) {

            $notifications[] =
                "⚠️ Reservasi approved masih rendah";
        }

        if ($totalPendapatan > 2000000) {

            $notifications[] =
                "🔥 Pendapatan approved tinggi!";
        }

        if ($trendData->count() >= 2) {

            $last = $trendData->last();

            $prev = $trendData
                ->slice(-2, 1)
                ->first();

            $notifications[] =
                $last < $prev
                ? "📉 Tren reservasi menurun"
                : "📈 Tren reservasi meningkat";
        }

        // =====================
        // RETURN VIEW
        // =====================

        return view('owner.dashboard', compact(

            'totalReservasi',

            'totalPendapatan',

            'dailyChart',

            'weeklyChart',

            'topUsers',

            'prediksi',

            'trendLine',

            'insight',

            'rekomendasi',

            'notifications'
        ));
    }

    // =====================
    // EXPORT PDF
    // =====================

    public function exportPdf()
    {
        // ONLY APPROVED

        $reservations = Reservation::with('service')
            ->where('status', 'approved')
            ->get();

        $totalReservasi = $reservations->count();

        $totalPendapatan = $reservations->sum(function ($r) {

            return $r->service->price ?? 0;
        });

        $pdf = Pdf::loadView(
            'owner.dashboard_pdf',
            compact(
                'totalReservasi',
                'totalPendapatan'
            )
        );

        return $pdf->download(
            'dashboard-owner.pdf'
        );
    }
}