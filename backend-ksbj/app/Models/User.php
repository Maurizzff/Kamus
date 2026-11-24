<?php

/**
 * ==============================================================================
 * FILE: app/Models/User.php (Model Eloquent Pengguna / Kontributor KSBJ)
 * ==============================================================================
 * 1. INI BUAT APA:
 *    Sebagai model autentikasi dan representasi data pengguna di tabel `users` MySQL.
 * 
 * 2. FUNGSINYA APA:
 *    - Mengaktifkan fitur token autentikasi API via `Laravel\Sanctum\HasApiTokens`.
 *    - Mengelola informasi profil kontributor: nama, username, email, kata sandi,
 *      role (Sultan Slang / Kontributor), biodata, asal daerah, dan poin reputasi.
 *    - Menyembunyikan kolom sensitif (`password`, `remember_token`) agar tidak bocor
 *      saat data user diubah menjadi format JSON (`$hidden`).
 *    - Mengamankan password secara otomatis dengan casting `'hashed'`.
 * 
 * 3. AMBILNYA DARI MANA:
 *    - Authenticatable: `Illuminate\Foundation\Auth\User`
 *    - HasApiTokens: `Laravel\Sanctum\HasApiTokens` (Paket Laravel Sanctum)
 *    - Tabel database: `users` di MySQL XAMPP
 * ==============================================================================
 */

namespace App\Models;

// AMBIL DARI: Factory generator testing
use Database\Factories\UserFactory;

// AMBIL DARI: Framework Laravel
use Illuminate\Database\Eloquent\Factories\HasFactory;

// AMBIL DARI: Framework Laravel
// BUAT APA & FUNGSINYA: Kelas dasar User autentikasi bawaan Laravel
use Illuminate\Foundation\Auth\User as Authenticatable;

// AMBIL DARI: Framework Laravel
use Illuminate\Notifications\Notifiable;

// AMBIL DARI: Paket Laravel Sanctum
// BUAT APA & FUNGSINYA: Menyediakan method createToken(), tokens(), dll. untuk autentikasi Bearer API
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * INI BUAT APA: Kolom-kolom tabel yang dapat diisi secara massal saat registrasi/update
     * FUNGSINYA APA: Menentukan daftar field yang diizinkan masuk ke database MySQL
     * AMBILNYA DARI MANA: Tabel `users` di MySQL
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'role',
        'bio',
        'region',
        'avatar_text',
        'reputation_points',
    ];

    /**
     * INI BUAT APA: Atribut yang disembunyikan dari serialisasi JSON / Array
     * FUNGSINYA APA: Mencegah password dan remember token terkirim ke browser client
     * AMBILNYA DARI MANA: Standar keamanan data pengguna Laravel
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * INI BUAT APA: Penentuan casting tipe data
     * FUNGSINYA APA:
     *   - 'password' => 'hashed': Otomatis meng-hash password menggunakan Bcrypt saat disimpan
     *   - 'email_verified_at' => 'datetime': Mengonversi format tanggal verifikasi
     * AMBILNYA DARI MANA: Fitur casting Eloquent
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
