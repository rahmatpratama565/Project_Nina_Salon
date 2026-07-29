<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Midtrans Server Key
    |--------------------------------------------------------------------------
    |
    | Server Key digunakan untuk proses transaksi di sisi server.
    | Ambil dari Dashboard Midtrans:
    | Settings → Access Keys
    |
    */

    'server_key' => env('MIDTRANS_SERVER_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Midtrans Client Key
    |--------------------------------------------------------------------------
    |
    | Client Key digunakan pada sisi frontend (Snap.js).
    | Ambil dari Dashboard Midtrans:
    | Settings → Access Keys
    |
    */

    'client_key' => env('MIDTRANS_CLIENT_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Environment
    |--------------------------------------------------------------------------
    |
    | false = Sandbox (Testing)
    | true  = Production (Live)
    |
    */

    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),

    /*
    |--------------------------------------------------------------------------
    | Sanitized
    |--------------------------------------------------------------------------
    |
    | Menyaring data transaksi sebelum dikirim ke Midtrans.
    | Sebaiknya selalu true.
    |
    */

    'is_sanitized' => env('MIDTRANS_IS_SANITIZED', true),

    /*
    |--------------------------------------------------------------------------
    | 3D Secure
    |--------------------------------------------------------------------------
    |
    | Digunakan untuk keamanan transaksi kartu kredit.
    | Sebaiknya selalu true.
    |
    */

    'is_3ds' => env('MIDTRANS_IS_3DS', true),

];