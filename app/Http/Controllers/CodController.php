<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CodController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN PEMBAYARAN COD
    |--------------------------------------------------------------------------
    */

  public function create(Request $request, $reservation)
{
    $reservation = $this->getReservation($reservation);

    $lastPayment = $reservation->payments()
        ->latest()
        ->first();

    // Payment terakhir
    $payment = $lastPayment;

    // Jenis pembayaran (dp / full)
    $paymentType = $request->get('payment_type', 'dp');

    // Hitung nominal
    $nominal = $this->calculatePayment(
        $reservation,
        $paymentType
    );

    // Apakah ini pelunasan setelah DP disetujui?
    $isPelunasan = false;

    if (
        $payment &&
        $payment->payment_status === 'dp_paid' &&
        $payment->remaining_amount > 0 &&
        $paymentType === 'full'
    ) {
        $isPelunasan = true;
    }

    return view(
        'pelanggan.payment.cod',
        compact(
            'reservation',
            'lastPayment',
            'payment',
            'paymentType',
            'nominal',
            'isPelunasan'
        )
    );
}

    /*
    |--------------------------------------------------------------------------
    | DETAIL PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    public function detail($reservation)
    {
        $reservation = $this->getReservation($reservation);

        $payment = $reservation->payments()
            ->latest()
            ->first();

        if (!$payment) {
            return redirect()
                ->route(
                    'payment.create',
                    $reservation->id
                );
        }

        return view(
            'pelanggan.payment.detail',
            compact(
                'reservation',
                'payment'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | AMBIL DATA RESERVASI
    |--------------------------------------------------------------------------
    */

    protected function getReservation($reservationId): Reservation
    {
        $reservation = Reservation::with([
            'service',
            'user',
            'payments'
        ])->findOrFail($reservationId);

        abort_if(
            $reservation->user_id !== Auth::id(),
            403
        );

        return $reservation;
    }

    /*
    |--------------------------------------------------------------------------
    | HITUNG NOMINAL PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    protected function calculatePayment(
        Reservation $reservation,
        string $paymentType
    ): array {

        $total = $reservation->service->price;

        if ($paymentType === 'dp') {

            $dp = $total * 0.5;

            $remaining = $total - $dp;

        } else {

            $dp = $total;

            $remaining = 0;

        }

        return [

            'total_amount'      => $total,

            'dp_amount'         => $dp,

            'remaining_amount'  => $remaining,

        ];
    }
    /*
|--------------------------------------------------------------------------
| SIMPAN PEMBAYARAN COD
|--------------------------------------------------------------------------
*/

public function store(Request $request)
{
    $request->validate([

        'reservation_id' => 'required|exists:reservations,id',

        'payment_type' => 'required|in:dp,full',

    ]);

    DB::beginTransaction();

    try {

        /*
        |--------------------------------------------------------------------------
        | AMBIL RESERVASI
        |--------------------------------------------------------------------------
        */

        $reservation = Reservation::with([
            'service',
            'user',
            'payments',
        ])->findOrFail($request->reservation_id);

        abort_if(
            $reservation->user_id !== Auth::id(),
            403
        );

        /*
        |--------------------------------------------------------------------------
        | CEK SOFT DELETE
        |--------------------------------------------------------------------------
        */

        if ($reservation->trashed()) {

            DB::rollBack();

            return back()->with(
                'error',
                'Reservasi sudah dihapus.'
            );

        }

        /*
        |--------------------------------------------------------------------------
        | STATUS RESERVASI
        |--------------------------------------------------------------------------
        */

        if ($reservation->status !== 'pending') {

            DB::rollBack();

            return back()->with(
                'error',
                'Reservasi sudah tidak dapat diproses.'
            );

        }

        /*
        |--------------------------------------------------------------------------
        | PAYMENT TERAKHIR
        |--------------------------------------------------------------------------
        */

        $payment = $reservation->payments()
            ->latest()
            ->first();

                    /*
        |--------------------------------------------------------------------------
        | JIKA SUDAH ADA PEMBAYARAN
        |--------------------------------------------------------------------------
        */

        if ($payment) {

            /*
            |--------------------------------------------------------------------------
            | SUDAH LUNAS
            |--------------------------------------------------------------------------
            */

            if ($payment->payment_status === 'paid') {

                DB::rollBack();

                return redirect()
                    ->route(
                        'payment.success',
                        $reservation->id
                    )
                    ->with(
                        'success',
                        'Pembayaran sudah lunas.'
                    );

            }

            /*
            |--------------------------------------------------------------------------
            | MENUNGGU KONFIRMASI ADMIN
            |--------------------------------------------------------------------------
            */

            if ($payment->payment_status === 'waiting_confirmation') {

                DB::rollBack();

                return redirect()
                    ->route(
                        'payment.detail',
                        $reservation->id
                    )
                    ->with(
                        'info',
                        'Pembayaran sedang menunggu konfirmasi Admin.'
                    );

            }

            /*
            |--------------------------------------------------------------------------
            | DP SUDAH DISETUJUI
            |--------------------------------------------------------------------------
            */

            if (

                $payment->payment_status === 'dp_paid'

                &&

                $payment->payment_type === 'dp'

            ) {

                $pelunasan = $reservation->payments()
                    ->where('payment_type', 'full')
                    ->latest()
                    ->first();

                if ($pelunasan) {

                    if ($pelunasan->payment_status === 'waiting_confirmation') {

                        DB::rollBack();

                        return redirect()
                            ->route(
                                'payment.detail',
                                $reservation->id
                            )
                            ->with(
                                'info',
                                'Pelunasan COD sedang menunggu konfirmasi Admin.'
                            );

                    }

                    if ($pelunasan->payment_status === 'paid') {

                        DB::rollBack();

                        return redirect()
                            ->route(
                                'payment.success',
                                $reservation->id
                            );

                    }

                }

            }

            /*
            |--------------------------------------------------------------------------
            | DITOLAK ADMIN
            |--------------------------------------------------------------------------
            */

            if ($payment->payment_status === 'rejected') {

                DB::rollBack();

                return redirect()
                    ->route(
                        'payment.create',
                        $reservation->id
                    )
                    ->with(
                        'error',
                        'Pembayaran ditolak Admin. Silakan lakukan pembayaran kembali.'
                    );

            }

            /*
            |--------------------------------------------------------------------------
            | DIBATALKAN
            |--------------------------------------------------------------------------
            */

            if ($payment->payment_status === 'cancelled') {

                DB::rollBack();

                return redirect()
                    ->route(
                        'payment.create',
                        $reservation->id
                    )
                    ->with(
                        'info',
                        'Silakan lakukan pembayaran COD kembali.'
                    );

            }

            /*
            |--------------------------------------------------------------------------
            | STATUS LAINNYA
            |--------------------------------------------------------------------------
            */

            DB::rollBack();

            return redirect()
                ->route(
                    'payment.detail',
                    $reservation->id
                )
                ->with(
                    'info',
                    'Silakan lanjutkan proses pembayaran.'
                );

        }
                /*
        |--------------------------------------------------------------------------
        | BELUM ADA PAYMENT
        |--------------------------------------------------------------------------
        */

        $nominal = $this->calculatePayment(
            $reservation,
            $request->payment_type
        );

        $payment = Payment::create([

            'reservation_id'   => $reservation->id,

            'payment_method'   => 'cod',

            'payment_type'     => $request->payment_type,

            'total_amount'     => $nominal['total_amount'],

            'dp_amount'        => $nominal['dp_amount'],

            'remaining_amount' => $nominal['remaining_amount'],

            'payment_status'   => 'waiting_confirmation',

            'transaction_code' => null,

            'paid_at'          => now(),

        ]);

        DB::commit();

        return redirect()
            ->route(
                'payment.success',
                $reservation->id
            )
            ->with(
                'success',
                'Permintaan pembayaran COD berhasil dikirim dan sedang menunggu konfirmasi Admin.'
            );

    } catch (\Throwable $e) {

        DB::rollBack();

        report($e);

        return back()
            ->withInput()
            ->with(
                'error',
                'Terjadi kesalahan saat memproses pembayaran COD.'
            );

    }

}

/*
|--------------------------------------------------------------------------
| PELUNASAN COD
|--------------------------------------------------------------------------
*/

public function pelunasan($paymentId)
{
    DB::beginTransaction();

    try {

        $payment = Payment::with([
            'reservation.service',
            'reservation.user',
            'reservation.payments',
        ])->findOrFail($paymentId);

        abort_if(
            $payment->reservation->user_id !== Auth::id(),
            403
        );

        /*
        |--------------------------------------------------------------------------
        | HANYA DP YANG BOLEH DILUNASI
        |--------------------------------------------------------------------------
        */

        if (

            $payment->payment_type !== 'dp'

            ||

            $payment->payment_status !== 'dp_paid'

        ) {

            DB::rollBack();

            return back()->with(
                'error',
                'Pembayaran ini tidak dapat dilunasi.'
            );

        }

        /*
        |--------------------------------------------------------------------------
        | CEK APAKAH SUDAH ADA PELUNASAN
        |--------------------------------------------------------------------------
        */

        $pelunasan = $payment->reservation
            ->payments()
            ->where('payment_type', 'full')
            ->latest()
            ->first();

        if ($pelunasan) {

            DB::rollBack();

            if ($pelunasan->payment_status === 'waiting_confirmation') {

                return redirect()
                    ->route(
                        'payment.detail',
                        $payment->reservation_id
                    )
                    ->with(
                        'info',
                        'Pelunasan sedang menunggu konfirmasi Admin.'
                    );

            }

            if ($pelunasan->payment_status === 'paid') {

                return redirect()
                    ->route(
                        'payment.success',
                        $payment->reservation_id
                    );

            }

        }

        /*
        |--------------------------------------------------------------------------
        | BUAT DATA PELUNASAN
        |--------------------------------------------------------------------------
        */

        Payment::create([

            'reservation_id'   => $payment->reservation_id,

            'payment_method'   => 'cod',

            'payment_type'     => 'full',

            'total_amount'     => $payment->remaining_amount,

            'dp_amount'        => $payment->remaining_amount,

            'remaining_amount' => 0,

            'payment_status'   => 'waiting_confirmation',

            'transaction_code' => null,

            'paid_at'          => now(),

        ]);

        DB::commit();

        return redirect()
            ->route(
                'payment.success',
                $payment->reservation_id
            )
            ->with(
                'success',
                'Permintaan pelunasan COD berhasil dikirim.'
            );

    } catch (\Throwable $e) {

        DB::rollBack();

        report($e);

        return back()->with(
            'error',
            'Terjadi kesalahan saat memproses pelunasan.'
        );

    }
}

/*
|--------------------------------------------------------------------------
| HALAMAN SUCCESS
|--------------------------------------------------------------------------
*/

public function success($reservation)
{
    $reservation = $this->getReservation($reservation);

    $payment = $reservation->payments()
        ->latest()
        ->first();

    return view(
        'pelanggan.payment.success',
        compact(
            'reservation',
            'payment'
        )
    );
}

/*
|--------------------------------------------------------------------------
| HALAMAN FAILED
|--------------------------------------------------------------------------
*/

public function failed($reservation)
{
    $reservation = $this->getReservation($reservation);

    $payment = $reservation->payments()
        ->latest()
        ->first();

    return view(
        'pelanggan.payment.failed',
        compact(
            'reservation',
            'payment'
        )
    );
}

/*
|--------------------------------------------------------------------------
| SIMULASI SUCCESS (LOCAL ONLY)
|--------------------------------------------------------------------------
*/

public function simulateSuccess(Payment $payment)
{
    abort_unless(
        app()->environment('local'),
        403
    );

    abort_if(
        $payment->reservation->user_id !== Auth::id(),
        403
    );

    $payment->update([

        'payment_status' => 'waiting_confirmation',

        'paid_at' => now(),

    ]);

    return redirect()->route(
        'payment.success',
        $payment->reservation_id
    );
}

}