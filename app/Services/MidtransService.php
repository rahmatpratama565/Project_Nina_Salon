<?php

namespace App\Services;

use App\Models\Payment;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;

class MidtransService
{
    /**
     * Konfigurasi Midtrans
     */
    public function __construct()
    {
        Config::$serverKey = config('midtrans.server_key');
        Config::$clientKey = config('midtrans.client_key');

        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');
    }

   /**
 * Generate Snap Token
 */
public function createSnapToken(Payment $payment)
{
    $reservation = $payment->reservation;

    /*
    |--------------------------------------------------------------------------
    | Jika Snap Token sudah ada, gunakan kembali
    |--------------------------------------------------------------------------
    */

    if (!empty($payment->snap_token)) {

        return $payment->snap_token;

    }

    /*
    |--------------------------------------------------------------------------
    | Tentukan nominal pembayaran
    |--------------------------------------------------------------------------
    */

    $grossAmount = $payment->payment_type == 'full'
        ? $payment->total_amount
        : $payment->dp_amount;

    /*
    |--------------------------------------------------------------------------
    | Generate Order ID
    |--------------------------------------------------------------------------
    */

    $orderId = 'ORDER-' . $payment->id . '-' . now()->timestamp;

    $payment->update([

        'transaction_code' => $orderId

    ]);

    /*
    |--------------------------------------------------------------------------
    | Parameter Midtrans
    |--------------------------------------------------------------------------
    */

    $params = [

        'transaction_details' => [

            'order_id' => $orderId,

            'gross_amount' => (int) $grossAmount,

        ],

        'customer_details' => [

            'first_name' => $reservation->user->name,

            'email' => $reservation->user->email,

        ],

        'item_details' => [

            [

                'id' => $reservation->service->id,

                'price' => (int) $grossAmount,

                'quantity' => 1,

                'name' => $reservation->service->name,

            ]

        ]

    ];

    /*
    |--------------------------------------------------------------------------
    | Generate Snap Token
    |--------------------------------------------------------------------------
    */

    $snapToken = Snap::getSnapToken($params);

    /*
    |--------------------------------------------------------------------------
    | Simpan Snap Token
    |--------------------------------------------------------------------------
    */

    $payment->update([

        'snap_token' => $snapToken,

    ]);

    return $snapToken;
}

    /**
     * Cek Status Transaksi
     */
    public function status($orderId)
    {
        return Transaction::status($orderId);
    }

    /**
     * Batalkan Transaksi
     */
    public function cancel($orderId)
    {
        return Transaction::cancel($orderId);
    }

    /**
     * Expire Transaksi
     */
    public function expire($orderId)
    {
        return Transaction::expire($orderId);
    }
}