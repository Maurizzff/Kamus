<?php

/**
 * ==============================================================================
 * FILE: bootstrap/app.php (Konfigurasi Inti Aplikasi Laravel 12)
 * ==============================================================================
 * 1. INI BUAT APA:
 *    Sebagai berkas bootstrap utama yang menginisialisasi framework Laravel 12,
 *    mendaftarkan berkas routing, konfigurasi middleware, dan exception handler.
 * 
 * 2. FUNGSINYA APA:
 *    - `Application::configure(basePath: ...)`: Menentukan direktori root aplikasi.
 *    - `withRouting(...)`:
 *      * Mendaftarkan file routing web (`routes/web.php`)
 *      * Mendaftarkan file routing RESTful API (`routes/api.php`)
 *      * Mendaftarkan rute konsol artisan (`routes/console.php`)
 *    - Mengembalikan instance aplikasi yang siap menangani incoming HTTP Request.
 * 
 * 3. AMBILNYA DARI MANA:
 *    - Framework Laravel: `Illuminate\Foundation\Application`
 * ==============================================================================
 */

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    // INI BUAT APA: Pendaftaran berkas routing
    // FUNGSINYA APA: Memastikan Laravel mengenali rute API di /api/... dan rute web
    // AMBILNYA DARI MANA: Direktori routes/
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    // INI BUAT APA: Konfigurasi global middleware HTTP
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    // INI BUAT APA: Penanganan exception & error global
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
