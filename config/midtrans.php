<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Midtrans Configuration
    |--------------------------------------------------------------------------
    |
    | Server Key  : untuk komunikasi backend ke Midtrans (RAHASIA, jangan expose ke frontend)
    | Client Key  : untuk Snap.js di frontend (aman ditampilkan)
    | Is Production: false = sandbox/testing, true = production
    |
    */

    'server_key'    => env('MIDTRANS_SERVER_KEY', ''),
    'client_key'    => env('MIDTRANS_CLIENT_KEY', ''),
    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),
    'is_sanitized'  => true,
    'is_3ds'        => true,

    /*
    | Biaya pendaftaran (dalam Rupiah)
    | Sesuaikan dengan kebijakan sekolah
    */
    'registration_fee' => env('PPDB_REGISTRATION_FEE', 150000),
];
