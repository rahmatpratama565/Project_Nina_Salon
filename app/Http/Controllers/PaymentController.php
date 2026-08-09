<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Reservation;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    /**
     * Midtrans Service
     */
    protected MidtransService $midtrans;

    /**
     * Constructor
     */
    public function __construct(MidtransService $midtrans)
    {
        $this->midtrans = $midtrans;
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN PEMBAYARAN
    |--------------------------------------------------------------------------
    */
public function create($reservation)
{
    /*
    |--------------------------------------------------------------------------
    | AMBIL DATA RESERVASI
    |--------------------------------------------------------------------------
    */

    $reservation = Reservation::with([
        'service',
        'user',
        'payments'
    ])->findOrFail($reservation);

    /*
    |--------------------------------------------------------------------------
    | VALIDASI PEMILIK
    |--------------------------------------------------------------------------
    */

    abort_if(
        $reservation->user_id != Auth::id(),
        403
    );

    /*
    |--------------------------------------------------------------------------
    | AMBIL PAYMENT TERAKHIR
    |--------------------------------------------------------------------------
    */

    $lastPayment = $reservation->payments()
        ->latest()
        ->first();

    /*
    |--------------------------------------------------------------------------
    | TAMPILKAN HALAMAN
    |--------------------------------------------------------------------------
    */

    return view(
        'pelanggan.payment.create',
        compact(
            'reservation',
            'lastPayment'
        )
    );
}


   public function store(Request $request)
{
    // ==========================================================
    // VALIDASI
    // ==========================================================

    $request->validate([

        'reservation_id' => 'required|exists:reservations,id',

        'payment_method' => 'required|in:midtrans,cod',

        'payment_type' => 'required|in:dp,full',

    ]);

    DB::beginTransaction();

    try {

        // ==========================================================
        // AMBIL DATA RESERVASI
        // ==========================================================

        $reservation = Reservation::with([
            'service',
            'payments'
        ])->findOrFail($request->reservation_id);

        // ==========================================================
        // VALIDASI PEMILIK
        // ==========================================================

        abort_if(
            $reservation->user_id !== Auth::id(),
            403
        );

        // ==========================================================
        // CEK SOFT DELETE
        // ==========================================================

        if ($reservation->trashed()) {

            DB::rollBack();

            return back()->with(
                'error',
                'Reservasi sudah dihapus.'
            );
        }

        // ==========================================================
        // CEK STATUS RESERVASI
        // HANYA RESERVASI PENDING YANG BOLEH MELAKUKAN PEMBAYARAN
        // ==========================================================

       if (!in_array($reservation->status, ['pending', 'approved'])) {

    DB::rollBack();

    return back()->with(
        'error',
        'Reservasi sudah tidak dapat diproses untuk pembayaran.'
    );
}

        // ==========================================================
        // AMBIL PEMBAYARAN TERAKHIR
        // ==========================================================

        $payment = $reservation->payments
            ->sortByDesc('created_at')
            ->first();

        // ==========================================================
        // JIKA SUDAH PERNAH MEMILIKI PEMBAYARAN
        // ==========================================================

        if ($payment) {

            // ======================================================
            // SUDAH LUNAS
            // ======================================================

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

            // ======================================================
            // MENUNGGU VERIFIKASI ADMIN
            // ======================================================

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

            // ======================================================
            // DP SUDAH DISETUJUI
            // BUAT / LANJUTKAN PELUNASAN
            // ======================================================

            if (

                $payment->payment_status === 'dp_paid'

                &&

                $payment->payment_type === 'dp'

            ) {

                // ==============================================
                // CEK APAKAH SUDAH ADA PAYMENT PELUNASAN
                // ==============================================

                $pelunasan = $reservation->payments
                    ->where('payment_type', 'full')
                    ->sortByDesc('created_at')
                    ->first();

                // ==============================================
                // JIKA SUDAH ADA
                // ==============================================

                if ($pelunasan) {

                    DB::rollBack();

                    return redirect()
                        ->route(
                            'payment.midtrans',
                            $pelunasan->id
                        )
                        ->with(
                            'info',
                            'Silakan lanjutkan pembayaran pelunasan.'
                        );
                }

                // ==============================================
                // BUAT PAYMENT PELUNASAN
                // ==============================================

                $totalPelunasan = $payment->remaining_amount;

                $newPayment = Payment::create([

                    'reservation_id'   => $reservation->id,

                    'payment_method' => $payment->payment_method,

                    'payment_type'     => 'full',

                    'total_amount'     => $totalPelunasan,

                    'dp_amount'        => $totalPelunasan,

                    'remaining_amount' => 0,

                    'payment_status'   => 'pending',

                    'transaction_code' => null,

                    'paid_at'          => null,

                ]);

               DB::commit();

if ($payment->payment_method === 'midtrans') {

    return redirect()->route(
    'payment.midtrans',
    $newPayment->id
);

}

/*
|--------------------------------------------------------------------------
| COD
|--------------------------------------------------------------------------
*/

$payment->update([

    'payment_status' => 'waiting_confirmation',

    'paid_at' => now(),

]);

return redirect()
    ->route(
        'payment.success',
        $reservation->id
    )
    ->with(
        'success',
        'Permintaan COD berhasil dikirim.'
    );
    
            }

            // ======================================================
            // PEMBAYARAN DITOLAK ADMIN
            // ======================================================

            if ($payment->payment_status === 'rejected') {

                DB::rollBack();

                return redirect()
                    ->route(
                        'payment.detail',
                        $reservation->id
                    )
                    ->with(
                        'error',
                        'Pembayaran ditolak Admin. Silakan lakukan pembayaran kembali.'
                    );
            }

            // ======================================================
            // PEMBAYARAN DIBATALKAN / EXPIRED
            // ======================================================

            if ($payment->payment_status === 'cancelled') {

                DB::rollBack();

                return redirect()
                    ->route(
                        'payment.midtrans',
                        $payment->id
                    )
                    ->with(
                        'info',
                        'Silakan lakukan pembayaran kembali.'
                    );
            }

            // ======================================================
            // PAYMENT MASIH PENDING
            // ======================================================

            DB::rollBack();

            return redirect()
                ->route(
                    'payment.midtrans',
                    $payment->id
                )
                ->with(
                    'info',
                    'Silakan lanjutkan pembayaran.'
                );
        }

        // ==========================================================
        // TOTAL HARGA
        // ==========================================================

        $total = $reservation->service->price;

        // ==========================================================
        // HITUNG DP / FULL PAYMENT
        // ==========================================================

        if ($request->payment_type === 'dp') {

            $dp = $total * 0.5;

            $remaining = $total - $dp;

        } else {

            $dp = $total;

            $remaining = 0;

        }

        // ==========================================================
        // SIMPAN DATA PEMBAYARAN
        // ==========================================================

        $payment = Payment::create([

            'reservation_id'   => $reservation->id,

            'payment_method'   => $request->payment_method,

            'payment_type'     => $request->payment_type,

            'total_amount'     => $total,

            'dp_amount'        => $dp,

            'remaining_amount' => $remaining,

            'payment_status'   => 'pending',

            'transaction_code' => null,

            'paid_at'          => null,

        ]);

        // ==========================================================
        // STATUS RESERVASI
        // ==========================================================
        // Tetap pending.
        // Status akan diubah Admin setelah pembayaran diverifikasi.
        // ==========================================================

        DB::commit();

        // ==========================================================
        // MIDTRANS
        // ==========================================================

        if ($payment->payment_method === 'midtrans') {

            return redirect()->route(
                'payment.midtrans',
                $payment->id
            );

        }

        // ==========================================================
        // COD
        // ==========================================================

        return redirect()
            ->route(
                'payment.success',
                $reservation->id
            )
            ->with(
                'success',
                'Metode pembayaran COD berhasil dipilih.'
            );

    } catch (\Throwable $e) {

        DB::rollBack();

        report($e);

        return back()

            ->withInput()

            ->with(
                'error',
                'Terjadi kesalahan saat memproses pembayaran.'
            );

    }
} 

public function pelunasan($reservation)
{
    // ==========================================================
    // AMBIL DATA RESERVASI
    // ==========================================================
    $reservation = Reservation::with([
        'service',
        'payments'
    ])->findOrFail($reservation);

    // ==========================================================
    // VALIDASI PEMILIK
    // ==========================================================
    abort_if(
        $reservation->user_id !== Auth::id(),
        403
    );

    // ==========================================================
    // AMBIL PEMBAYARAN DP
    // ==========================================================
    $payment = $reservation->payments()
        ->latest()
        ->first();

    if (!$payment) {
        return redirect()
            ->route('payment.create', $reservation->id)
            ->with('error', 'Data pembayaran tidak ditemukan.');
    }

    // ==========================================================
    // HARUS DP YANG SUDAH DISETUJUI
    // ==========================================================
    if (
        $payment->payment_type !== 'dp' ||
        $payment->payment_status !== 'dp_paid'
    ) {
        return redirect()
            ->route('payment.detail', $reservation->id)
            ->with('error', 'Pelunasan belum dapat dilakukan.');
    }

    // ==========================================================
    // HARUS MIDTRANS
    // ==========================================================
    if ($payment->payment_method !== 'midtrans') {
        return redirect()
            ->route('payment.detail', $reservation->id)
            ->with('error', 'Pelunasan hanya tersedia untuk pembayaran Midtrans.');
    }

    // ==========================================================
    // CEK APAKAH SUDAH ADA PAYMENT PELUNASAN
    // ==========================================================
    $pelunasan = $reservation->payments()
        ->where('payment_type', 'full')
        ->latest()
        ->first();

    // ==========================================================
    // JIKA BELUM ADA MAKA BUAT
    // ==========================================================
    if (!$pelunasan) {

        $pelunasan = Payment::create([
            'reservation_id'   => $reservation->id,
            'payment_method'   => $payment->payment_method,
            'payment_type'     => 'full',
            'total_amount'     => $payment->remaining_amount,
            'dp_amount'        => $payment->remaining_amount,
            'remaining_amount' => 0,
            'payment_status'   => 'pending',
            'transaction_code' => null,
            'snap_token'       => null,
            'paid_at'          => null,
        ]);
    }

    // ==========================================================
    // LANGSUNG KE MIDTRANS
    // ==========================================================
    return redirect()->route(
        'payment.midtrans',
        $pelunasan->id
    );
}

    /*
    |--------------------------------------------------------------------------
    | DETAIL PEMBAYARAN
    |--------------------------------------------------------------------------
    */

    public function detail($reservation)
    {
        $reservation = Reservation::with([
            'service',
            'user',
            'payments'
        ])->findOrFail($reservation);

        abort_if(
            $reservation->user_id != Auth::id(),
            403
        );

        $payment = $reservation->payments()
    ->latest()
    ->first();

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
    | HALAMAN MIDTRANS
    |--------------------------------------------------------------------------
    */

  public function midtrans($payment)
{
    $payment = Payment::with([
        'reservation.user',
        'reservation.service'
    ])->findOrFail($payment);

    abort_if(
        $payment->reservation->user_id != Auth::id(),
        403
    );

    if ($payment->payment_method != 'midtrans') {

        return redirect()
            ->route(
                'payment.detail',
                $payment->reservation_id
            )
            ->with(
                'error',
                'Metode pembayaran bukan Midtrans.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | JIKA PEMBAYARAN SUDAH MENUNGGU KONFIRMASI
    |--------------------------------------------------------------------------
    */

    if ($payment->payment_status == 'waiting_confirmation') {

        return redirect()
            ->route(
                'payment.detail',
                $payment->reservation_id
            )
            ->with(
                'info',
                'Pembayaran sedang diverifikasi Admin.'
            );
    }

   /*
|--------------------------------------------------------------------------
| GENERATE SNAP TOKEN
|--------------------------------------------------------------------------
*/

$snapToken = $this->midtrans->createSnapToken($payment);

    return view(
        'pelanggan.payment.midtrans',
        compact(
            'payment',
            'snapToken'
        )
    );
}

        /*
    |--------------------------------------------------------------------------
    | PEMBAYARAN BERHASIL
    |--------------------------------------------------------------------------
    */

    public function success($reservation)
    {
        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA RESERVASI
        |--------------------------------------------------------------------------
        */

        $reservation = Reservation::with([
            'service',
            'user',
            'payments'
        ])->findOrFail($reservation);

        /*
        |--------------------------------------------------------------------------
        | VALIDASI PEMILIK
        |--------------------------------------------------------------------------
        */

        abort_if(
            $reservation->user_id != Auth::id(),
            403
        );

             $payment = $reservation->payments()
    ->latest()
    ->first();

        /*
        |--------------------------------------------------------------------------
        | TAMPILKAN HALAMAN SUCCESS
        |--------------------------------------------------------------------------
        */

        return view(
            'pelanggan.payment.success',
            compact('reservation','payment')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PEMBAYARAN GAGAL
    |--------------------------------------------------------------------------
    */

    public function failed($reservation)
    {
        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA RESERVASI
        |--------------------------------------------------------------------------
        */

        $reservation = Reservation::with([
            'service',
            'user',
            'payments'
        ])->findOrFail($reservation);

        /*
        |--------------------------------------------------------------------------
        | VALIDASI PEMILIK
        |--------------------------------------------------------------------------
        */

        abort_if(
            $reservation->user_id != Auth::id(),
            403
        );

        $payment = $reservation->payments()
    ->latest()
    ->first();

        /*
        |--------------------------------------------------------------------------
        | TAMPILKAN HALAMAN FAILED
        |--------------------------------------------------------------------------
        */

       return view(
        'pelanggan.payment.failed',
        compact('reservation','payment'));
    }

/*
|--------------------------------------------------------------------------
| CALLBACK MIDTRANS
|--------------------------------------------------------------------------
*/

public function callback(Request $request)
{
    DB::beginTransaction();

    try {

        // ==========================================================
        // AMBIL DATA DARI MIDTRANS
        // ==========================================================

        $orderId = $request->order_id;

        $transactionStatus = $request->transaction_status;

        $fraudStatus = $request->fraud_status;

        // ==========================================================
        // CARI PAYMENT
        // ==========================================================

        $payment = Payment::with('reservation')
            ->where(
                'transaction_code',
                $orderId
            )
            ->first();

        if (!$payment) {

            DB::rollBack();

            return response()->json([
                'message' => 'Payment tidak ditemukan.'
            ], 404);
        }

        // ==========================================================
        // CEGAH CALLBACK GANDA
        // ==========================================================

        if ($payment->payment_status === 'paid') {

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Payment sudah diproses.'
            ]);
        }

        // ==========================================================
        // TRANSAKSI BERHASIL
        // ==========================================================

        if (

            $transactionStatus === 'settlement'

            ||

            (

                $transactionStatus === 'capture'

                &&

                $fraudStatus === 'accept'

            )

        ) {

            $payment->update([

                'payment_status' => 'waiting_confirmation',

                'paid_at' => now(),

            ]);

            /*
            ===========================================================
            Status reservasi tetap pending.
            ==========================================================
            */

        }

        // ==========================================================
        // MENUNGGU PEMBAYARAN
        // ==========================================================

        elseif ($transactionStatus === 'pending') {

            $payment->update([

                'payment_status' => 'pending',

            ]);

        }

        // ==========================================================
        // CHALLENGE (FRAUD CHECK)
        // ==========================================================

        elseif ($transactionStatus === 'challenge') {

            $payment->update([

                'payment_status' => 'waiting_confirmation',

            ]);

        }

        // ==========================================================
        // TRANSAKSI GAGAL / DIBATALKAN / EXPIRED
        // ==========================================================

        elseif (

            in_array(

                $transactionStatus,

                [

                    'deny',

                    'cancel',

                    'expire',

                ]

            )

        ) {

            $payment->update([

                'payment_status' => 'cancelled',

            ]);

            /*
            ===========================================================
            Reservasi tetap pending.

            Customer masih dapat mencoba melakukan pembayaran kembali.

            ==========================================================
            */

        }

        DB::commit();

        return response()->json([

            'success' => true,

        ]);

    } catch (\Throwable $e) {

        DB::rollBack();

        report($e);

        return response()->json([

            'success' => false,

            'message' => $e->getMessage(),

        ], 500);

    }
}

    
   public function simulateSuccess(Payment $payment)
{
    if (!app()->environment('local')) {

        abort(403);

    }

    $payment->update([

        'payment_status' => 'waiting_confirmation',

        'paid_at' => now(),

    ]);

    // JANGAN UPDATE STATUS RESERVASI

    return redirect()->route(
        'payment.success',
        $payment->reservation_id
    );
}

// public function simulateSuccess(Payment $payment)
// {
//     dd([
//         'payment_id'       => $payment->id,
//         'reservation_id'   => $payment->reservation_id,
//         'payment_status'   => $payment->payment_status,
//     ]);
// }

}