<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reservation;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    // ================= INDEX =================

    public function index(Request $request)
    {
        // ================= QUERY =================

        $query = Reservation::with([
            'service',
            'user',
            'payments'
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

        // ================= GET DATA =================

        $reservations = $query
            ->latest()
            ->get();

        // ================= TOTAL APPROVED ONLY =================

       $total = 0;

foreach ($reservations as $reservation) {

    $payment = $reservation->payments
        ->sortByDesc('created_at')
        ->first();

    if (!$payment) {
        continue;
    }

    switch ($payment->payment_status) {

        case 'dp_paid':

            $total += $payment->dp_amount;
            break;

        case 'paid':

            $total += $payment->total_amount;
            break;
    }
}

        // ================= RETURN VIEW =================

        return view(
            'admin.report.index',
            compact(
                'reservations',
                'total'
            )
        );
    }

    // ================= PDF =================

    public function pdf(Request $request)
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

        // ================= GET DATA =================

        $reservations = $query
            ->latest()
            ->get();

        // ================= TOTAL APPROVED ONLY =================

        $total = $reservations
            ->where('status', 'approved')
            ->sum(function ($r) {

                return $r->service->price;
            });

        // ================= LOAD PDF VIEW =================

        $pdf = Pdf::loadView(
            'admin.report.pdf',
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

        // ================= DOWNLOAD PDF =================

        return $pdf->download(
            'laporan-reservasi.pdf'
        );
    }
}