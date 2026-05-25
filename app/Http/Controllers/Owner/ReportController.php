<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservation;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    // =========================
    // REPORT OWNER
    // =========================

    public function index(Request $request)
    {
        // ================= QUERY =================

        $query = Reservation::with([
            'service',
            'user'
        ]);

        // ================= FILTER TANGGAL =================

        if ($request->from && $request->to) {

            $query->whereBetween(
                'reservation_date',
                [
                    $request->from,
                    $request->to
                ]
            );
        }

        // ================= FILTER STATUS =================

        if ($request->status) {

            $query->where(
                'status',
                $request->status
            );
        }

        // ================= FILTER USER =================

        if ($request->user_id) {

            $query->where(
                'user_id',
                $request->user_id
            );
        }

        // ================= GET DATA =================

        $reservations = $query
            ->latest()
            ->get();

        // ================= TOTAL PENDAPATAN =================
        // HANYA APPROVED

        $total = $reservations
            ->where('status', 'approved')
            ->sum(function ($r) {

                return $r->service->price;
            });

        // ================= LIST USER =================

        $users = User::latest()->get();

        // ================= STATISTIK USER =================

        $userStats = Reservation::with([
                'user',
                'service'
            ])
            ->get()
            ->groupBy('user_id')
            ->map(function ($rows) {

                return [

                    'name' => $rows->first()->user->name ?? '-',

                    'email' => $rows->first()->user->email ?? '-',

                    'phone' => $rows->first()->user->phone ?? '-',

                    'total_reservasi' => $rows->count(),

                    'total_spending' => $rows
                        ->where('status', 'approved')
                        ->sum(function ($r) {

                            return $r->service->price;
                        }),
                ];
            });

        // ================= GRAFIK RESERVASI =================
        // MYSQL VERSION

        $chart = Reservation::selectRaw("
                DATE_FORMAT(
                    reservation_date,
                    '%Y-%m'
                ) as month,

                count(*) as total
            ")
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        // ================= GRAFIK PENDAPATAN =================

        $revenueChart = Reservation::with('service')
            ->get()
            ->groupBy(function ($r) {

                return substr(
                    $r->reservation_date,
                    0,
                    7
                );
            })
            ->map(function ($rows) {

                return $rows
                    ->where('status', 'approved')
                    ->sum(function ($r) {

                        return $r->service->price;
                    });
            });

        // ================= RETURN VIEW =================

        return view(
            'owner.report.index',
            compact(
                'reservations',
                'total',
                'chart',
                'revenueChart',
                'users',
                'userStats'
            )
        );
    }

    // =========================
    // EXPORT PDF
    // =========================

    public function exportPdf(Request $request)
    {
        // ================= GET DATA =================

        $reservations = Reservation::with([
                'service',
                'user'
            ])
            ->latest()
            ->get();

        // ================= TOTAL =================
        // HANYA APPROVED

        $total = $reservations
            ->where('status', 'approved')
            ->sum(function ($r) {

                return $r->service->price;
            });

        // ================= LOAD PDF =================

        $pdf = Pdf::loadView(
            'owner.report.pdf',
            compact(
                'reservations',
                'total'
            )
        );

        // ================= PDF SETTING =================

        $pdf->setPaper(
            'A4',
            'landscape'
        );

        // ================= DOWNLOAD =================

        return $pdf->download(
            'laporan-owner.pdf'
        );
    }

    // =========================
    // INVOICE USER
    // =========================

    public function invoice($id)
    {
        // ================= GET USER =================

        $user = User::with([
                'reservations.service'
            ])
            ->findOrFail($id);

        // ================= RETURN VIEW =================

        return view(
            'owner.invoice',
            compact('user')
        );
    }
}