<?php

/**
 * ==============================================================================
 * FILE: config/cors.php (Konfigurasi Cross-Origin Resource Sharing / CORS)
 * ==============================================================================
 * 1. INI BUAT APA:
 *    Sebagai konfigurasi keamanan browser untuk mengizinkan aplikasi Frontend
 *    (yang berjalan di domain/port berbeda, misal localhost:5173 atau localhost:8100)
 *    dapat melakukan pemanggilan HTTP Request (Fetch/XHR) ke Backend Laravel (port 8000).
 * 
 * 2. FUNGSINYA APA:
 *    - Mengatasi error browser: "CORS policy: No 'Access-Control-Allow-Origin' header".
 *    - Menentukan path URL mana saja yang diberi izin CORS (`paths => ['api/*', ...]`).
 *    - Menentukan origin pengirim mana saja yang diperbolehkan (`allowed_origins => ['*']`).
 *    - Mengizinkan seluruh metode HTTP RESTful: GET, POST, PUT, DELETE, OPTIONS.
 * 
 * 3. AMBILNYA DARI MANA:
 *    - Konfigurasi middleware HandleCors bawaan Laravel
 * ==============================================================================
 */

return [

    /*
    |--------------------------------------------------------------------------
    | Jalur Path Rute yang Diberikan Akses CORS
    |--------------------------------------------------------------------------
    | INI BUAT APA: Menentukan awalan URL yang boleh diakses lintas origin
    | FUNGSINYA: Mengizinkan seluruh rute yang berawalan 'api/*'
    */
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    /*
    |--------------------------------------------------------------------------
    | Metode HTTP yang Diizinkan
    |--------------------------------------------------------------------------
    | INI BUAT APA: Mengizinkan method GET, POST, PUT, DELETE, PATCH, OPTIONS
    | FUNGSINYA: Nilai wildcard '*' mengizinkan seluruh jenis method HTTP
    */
    'allowed_methods' => ['*'],

    /*
    |--------------------------------------------------------------------------
    | Asal Domain / Port Pengirim yang Diizinkan (Origins)
    |--------------------------------------------------------------------------
    | INI BUAT APA: Menentukan domain mana saja yang boleh menghubungi server ini
    | FUNGSINYA: '*' mengizinkan localhost Vite (5173), Ionic (8100), maupun emulator mobile
    */
    'allowed_origins' => ['*'],

    'allowed_origins_patterns' => [],

    /*
    |--------------------------------------------------------------------------
    | Header HTTP yang Diizinkan
    |--------------------------------------------------------------------------
    | INI BUAT APA: Mengizinkan header khusus seperti Content-Type dan Authorization (Bearer Token)
    | FUNGSINYA: '*' membebaskan pengiriman header standar API
    */
    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
