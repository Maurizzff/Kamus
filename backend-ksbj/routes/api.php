<?php

/**
 * ==============================================================================
 * FILE: routes/api.php (Daftar Rute Endpoint RESTful API Backend Laravel)
 * ==============================================================================
 * 1. INI BUAT APA:
 *    Sebagai berkas pendaftaran seluruh rute (endpoints) API yang dapat diakses oleh
 *    Frontend Ionic React melalui protokol HTTP (JSON Response).
 * 
 * 2. FUNGSINYA APA:
 *    - Menyediakan endpoint health check ('/') untuk mengecek status online server.
 *    - Mendaftarkan rute autentikasi publik (Login, Register).
 *    - Mendaftarkan rute publik kamus (Melihat daftar kata, detail kata, dan like).
 *    - Mengamankan rute sensitif dengan middleware Laravel Sanctum (`auth:sanctum`):
 *      * GET /user -> Mengambil profil pengguna yang sedang login
 *      * POST /logout -> Mencabut token sesi pengguna
 *      * POST /words -> Menambahkan kosakata slang baru ke database MySQL
 * 
 * 3. AMBILNYA DARI MANA:
 *    - AuthController: Controller di `app/Http/Controllers/Api/AuthController.php`
 *    - SlangWordController: Controller di `app/Http/Controllers/Api/SlangWordController.php`
 *    - Route Facade: Framework bawaan Laravel `Illuminate\Support\Facades\Route`
 * ==============================================================================
 */

// AMBIL DARI: Berkas Controller Api lokal
// BUAT APA & FUNGSINYA: Menangani logika autentikasi (login, register, logout, profile)
use App\Http\Controllers\Api\AuthController;

// AMBIL DARI: Berkas Controller Api lokal
// BUAT APA & FUNGSINYA: Menangani operasi data kosakata (tampil kata, detail, like, usul kata)
use App\Http\Controllers\Api\SlangWordController;

// AMBIL DARI: Berkas Controller Api lokal
// BUAT APA & FUNGSINYA: API kamus publik read-only bergaya wilayah.id
use App\Http\Controllers\Api\KamusController;

// AMBIL DARI: Framework Laravel ('Illuminate\Support\Facades\Route')
// BUAT APA & FUNGSINYA: Kelas facade pengatur routing HTTP di Laravel
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| RUTE 1: HEALTH CHECK (Pengecekan Server Aktif)
|--------------------------------------------------------------------------
| INI BUAT APA: Mengetahui apakah service API Laravel sedang menyala
| FUNGSINYA APA: Mengembalikan respon JSON dengan status 200 OK dan daftar endpoint
| AMBILNYA DARI MANA: Akses HTTP GET ke http://127.0.0.1:8000/api/
*/
Route::get('/', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'KSBJ (Kamus Slang Bahasa Jawa) API is running!',
        'endpoints' => [
            'words' => '/api/words',
            'login' => '/api/login',
            'register' => '/api/register'
        ]
    ]);
});

/*
|--------------------------------------------------------------------------
| RUTE 2 & 3: AUTENTIKASI PUBLIK (TANPA TOKEN)
|--------------------------------------------------------------------------
| INI BUAT APA: Memproses login dan registrasi akun pengunjung
| FUNGSINYA APA:
|   - POST /login -> Memvalidasi kredensial dan menerbitkan token Sanctum
|   - POST /register -> Menyimpan akun baru ke tabel users MySQL
| AMBILNYA DARI MANA: Method login() dan register() pada AuthController
*/
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

/*
|--------------------------------------------------------------------------
| RUTE 4, 5, 6: EKSPLORASI KOSAKATA (PUBLIK)
|--------------------------------------------------------------------------
| INI BUAT APA: Mengambil data kamus dan memberikan apresiasi
| FUNGSINYA APA:
|   - GET /words -> Mengambil list kata (bisa difilter search & category)
|   - GET /words/{id} -> Mengambil detail arti satu kata berdasarkan slug / id
|   - POST /words/{id}/like -> Menambah 1 poin apresiasi like kata di database
| AMBILNYA DARI MANA: Method index(), show(), dan like() pada SlangWordController
*/
Route::get('/words', [SlangWordController::class, 'index']);
Route::get('/words/{id}', [SlangWordController::class, 'show'])->where('id', '[^.]+'); // Jangan tangkap /words/{region}.json
Route::post('/words/{id}/like', [SlangWordController::class, 'like']);

/*
|--------------------------------------------------------------------------
| RUTE 7, 8, 9: RUTE TERPROTEKSI (WAJIB MENYERTAKAN TOKEN SANCTUM)
|--------------------------------------------------------------------------
| INI BUAT APA: Mengamankan endpoint yang membutuhkan identitas pengguna
| FUNGSINYA APA:
|   - Middleware 'auth:sanctum' memeriksa header HTTP "Authorization: Bearer <token>"
|   - GET /user -> Mengambil profil lengkap user dari token yang valid
|   - POST /logout -> Menghapus personal access token di tabel MySQL
|   - POST /words -> Menyimpan usulan kata baru ke tabel slang_words
| AMBILNYA DARI MANA: Laravel Sanctum guard & AuthController / SlangWordController
*/
/*
|--------------------------------------------------------------------------
| RUTE KAMUS PUBLIK (GAYA wilayah.id)
|--------------------------------------------------------------------------
| INI BUAT APA: API read-only berformat { data, meta } dengan akhiran .json
| FUNGSINYA APA:
|   - GET /dialek.json -> Daftar dialek
|   - GET /kategori.json -> Daftar kategori
|   - GET /dialek/{kode}.json -> Kata per dialek
|   - GET /kategori/{kode}.json -> Kata per kategori
|   - GET /kata/{slug}.json -> Detail kata
|   - GET /cari.json?q= -> Pencarian kata
| AMBILNYA DARI MANA: KamusController
*/
Route::get('/dialek.json', [KamusController::class, 'dialek']);
Route::get('/kategori.json', [KamusController::class, 'kategori']);
Route::get('/dialek/{kode}.json', [KamusController::class, 'kataPerDialek'])->where('kode', '[a-z0-9-]+');
Route::get('/kategori/{kode}.json', [KamusController::class, 'kataPerKategori'])->where('kode', '[a-z0-9-]+');
Route::get('/kata/{slug}.json', [KamusController::class, 'kata'])->where('slug', '[A-Za-z0-9-]+');
Route::get('/cari.json', [KamusController::class, 'cari']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'profile']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/words', [SlangWordController::class, 'store']); // Usulkan kata baru
});
