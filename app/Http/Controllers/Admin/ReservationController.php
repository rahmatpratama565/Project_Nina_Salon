<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
   public function index(Request $request)
{
    $period = $request->period ?? 'month';

    $query = Reservation::with(['user', 'service', 'payments']);

    switch ($period) {
        case 'today':
            $query->whereDate('reservation_date', today());
            break;

        case 'next_month':
            $query->whereYear('reservation_date', now()->addMonth()->year)
                  ->whereMonth('reservation_date', now()->addMonth()->month);
            break;

        case 'next_year':
            $query->whereYear('reservation_date', now()->addYear()->year);
            break;

        case 'month':
        default:
            $query->whereYear('reservation_date', now()->year)
                  ->whereMonth('reservation_date', now()->month);
            break;
    }

    // JANGAN filter approved dulu
    $reservations = $query
        ->orderBy('reservation_date')
        ->orderBy('reservation_time')
        ->get();

    $todayCount = Reservation::whereDate('reservation_date', today())->count();

    $thisMonthCount = Reservation::whereYear('reservation_date', now()->year)
        ->whereMonth('reservation_date', now()->month)
        ->count();

    $nextMonthCount = Reservation::whereYear('reservation_date', now()->addMonth()->year)
        ->whereMonth('reservation_date', now()->addMonth()->month)
        ->count();

    $nextYearCount = Reservation::whereYear('reservation_date', now()->addYear()->year)
        ->count();

    return view('admin.reservation.index', compact(
        'reservations',
        'period',
        'todayCount',
        'thisMonthCount',
        'nextMonthCount',
        'nextYearCount'
    ));
}

    // =====================
// UPDATE STATUS RESERVASI
// =====================

public function updateStatus($id, $status)
{
    DB::beginTransaction();

    try {

        // ==========================================================
        // AMBIL DATA RESERVASI
        // ==========================================================

        $reservation = Reservation::with('payments')
            ->findOrFail($id);

        // ==========================================================
        // AMBIL PAYMENT TERBARU
        // ==========================================================

        $payment = $reservation->payments
            ->sortByDesc('created_at')
            ->first();

        // ==========================================================
        // VALIDASI STATUS
        // ==========================================================

        if (!in_array($status, [

            'pending',

            'approved',

            'rejected'

        ])) {

            DB::rollBack();

            abort(400, 'Status tidak valid.');

        }

        // ==========================================================
        // APPROVE RESERVASI
        // ==========================================================

        if ($status === 'approved') {

            // -----------------------------------------
            // HARUS SUDAH ADA PEMBAYARAN
            // -----------------------------------------

            if (!$payment) {

                DB::rollBack();

                return back()->with(
                    'error',
                    'Reservasi belum memiliki pembayaran.'
                );

            }

            // -----------------------------------------
            // HARUS MENUNGGU VERIFIKASI
            // -----------------------------------------

            if ($payment->payment_status !== 'waiting_confirmation') {

                DB::rollBack();

                return back()->with(
                    'error',
                    'Pembayaran belum dapat diverifikasi.'
                );

            }

            // -----------------------------------------
            // DP
            // -----------------------------------------

            if ($payment->payment_type === 'dp') {

                $payment->update([

                    'payment_status' => 'dp_paid'

                ]);

            }

            // -----------------------------------------
            // FULL PAYMENT
            // -----------------------------------------

            else {

                $payment->update([

                    'payment_status' => 'paid'

                ]);

            }

            $reservation->update([

                'status' => 'approved'

            ]);

        }

        
        // ==========================================================
// TOLAK RESERVASI
// ==========================================================

elseif ($status === 'rejected') {

    /*
    |--------------------------------------------------------------------------
    | UBAH STATUS PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    if ($payment) {

        $payment->update([

            'payment_status' => 'rejected'

        ]);

    }

    /*
    |--------------------------------------------------------------------------
    | UBAH STATUS RESERVASI
    |--------------------------------------------------------------------------
    */

    $reservation->update([

        'status' => 'rejected'

    ]);

}

        // ==========================================================
        // KEMBALIKAN KE PENDING
        // ==========================================================

        else {

            if ($payment) {

                $payment->update([

                    'payment_status' => 'pending'

                ]);

            }

            $reservation->update([

                'status' => 'pending'

            ]);

        }

        DB::commit();

        return back()->with(

            'success',

            'Status reservasi berhasil diperbarui.'

        );

    } catch (\Throwable $e) {

        DB::rollBack();

        report($e);

        return back()->with(

            'error',

            'Terjadi kesalahan saat memperbarui status reservasi.'

        );

    }
}

// =====================
// DETAIL RESERVASI
// =====================

public function show($id)
{
    /*
    |--------------------------------------------------------------------------
    | AMBIL DATA RESERVASI
    |--------------------------------------------------------------------------
    */

    $reservation = Reservation::with([

        'user',

        'service',

        'payments'

    ])->findOrFail($id);

    /*
    |--------------------------------------------------------------------------
    | AMBIL PEMBAYARAN TERBARU
    |--------------------------------------------------------------------------
    */

    $payment = $reservation->payments
        ->sortByDesc('created_at')
        ->first();

    /*
    |--------------------------------------------------------------------------
    | TAMPILKAN HALAMAN
    |--------------------------------------------------------------------------
    */

    return view(

        'admin.reservation.show',

        [

            'reservation' => $reservation,

            'payment' => $payment,

        ]

    );
}

// =====================
// HAPUS RESERVASI
// =====================

public function destroy($id)
{
    DB::beginTransaction();

    try {

        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA RESERVASI
        |--------------------------------------------------------------------------
        */

        $reservation = Reservation::with('payments')
            ->findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | AMBIL PEMBAYARAN TERBARU
        |--------------------------------------------------------------------------
        */

        $payment = $reservation->payments
            ->sortByDesc('created_at')
            ->first();

        /*
        |--------------------------------------------------------------------------
        | VALIDASI STATUS RESERVASI
        |--------------------------------------------------------------------------
        */

        if (

            in_array(

                $reservation->status,

                [

                    'approved',

                    'completed',

                ],

                true

            )

        ) {

            DB::rollBack();

            return back()->with(
                'error',
                'Reservasi yang telah disetujui atau selesai tidak dapat dihapus.'
            );

        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI STATUS PEMBAYARAN
        |--------------------------------------------------------------------------
        */

        if (

            $payment &&

            in_array(

                $payment->payment_status,

                [

                    'waiting_confirmation',

                    'dp_paid',

                    'paid',

                ],

                true

            )

        ) {

            DB::rollBack();

            return back()->with(
                'error',
                'Reservasi tidak dapat dihapus karena pembayaran sedang diproses atau telah disetujui.'
            );

        }

        /*
        |--------------------------------------------------------------------------
        | SOFT DELETE
        |--------------------------------------------------------------------------
        */

        $reservation->delete();

        DB::commit();

        return back()->with(
            'success',
            'Reservasi berhasil dihapus.'
        );

    } catch (\Throwable $e) {

        DB::rollBack();

        report($e);

        return back()->with(
            'error',
            'Terjadi kesalahan saat menghapus reservasi.'
        );

    }
}

}