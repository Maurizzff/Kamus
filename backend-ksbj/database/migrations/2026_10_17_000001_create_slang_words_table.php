<?php

/**
 * ==============================================================================
 * FILE: database/migrations/..._create_slang_words_table.php (Migrasi Skema Tabel)
 * ==============================================================================
 * 1. INI BUAT APA:
 *    Sebagai berkas cetak biru (blueprint) skema database yang mendefinisikan
 *    struktur tabel `slang_words` di MySQL server (XAMPP).
 * 
 * 2. FUNGSINYA APA:
 *    - Method `up()`:
 *      * Membuat tabel `slang_words` dengan kolom-kolom:
 *        - `id`: Auto increment primary key
 *        - `slug`: String unik sebagai identifier URL (misal 'ambyar-1234')
 *        - `word`: Nama kosakata slang
 *        - `emoji`: Simbol ekspresi emoji (default '✨')
 *        - `category`: Kategori tata bahasa (default 'Ungkapan')
 *        - `region`: Wilayah asal dialek (default 'Umum Jawa')
 *        - `definition`: Teks penjelasan makna/arti kosakata
 *        - `example`: Teks contoh kalimat percakapan (nullable)
 *        - `proposed_by_name`: Nama orang yang mengusulkan kata
 *        - `proposed_by_avatar`: 2 karakter inisial avatar
 *        - `likes`: Integer penghitung apresiasi masyarakat (default 1)
 *        - `tags`: Kolom JSON untuk kata kunci pencarian
 *        - `created_at` & `updated_at`: Waktu pembuatan dan pembaruan data
 *    - Method `down()`:
 *      * Menghapus tabel `slang_words` jika migrasi di-rollback (`dropIfExists`).
 * 
 * 3. AMBILNYA DARI MANA:
 *    - Framework Laravel: `Illuminate\Database\Migrations\Migration`
 *    - Schema & Blueprint: `Illuminate\Support\Facades\Schema` dan `Illuminate\Database\Schema\Blueprint`
 * ==============================================================================
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * INI BUAT APA: Menjalankan pembuatan tabel ke database (Run Migration)
     * FUNGSINYA APA: Mengeksekusi DDL (Data Definition Language) SQL CREATE TABLE ke MySQL
     * AMBILNYA DARI MANA: Dipanggil saat menjalankan 'php artisan migrate'
     */
    public function up(): void
    {
        Schema::create('slang_words', function (Blueprint $table) {
            $table->id();                                          // Primary Key
            $table->string('slug')->unique();                     // Slug unik URL
            $table->string('word');                               // Kosakata slang
            $table->string('emoji', 16)->default('✨');            // Ikon emoji
            $table->string('category')->default('Ungkapan');      // Kategori kata
            $table->string('region')->default('Umum Jawa');       // Asal daerah / dialek
            $table->text('definition');                           // Penjelasan arti
            $table->text('example')->nullable();                  // Contoh kalimat nyata
            $table->string('proposed_by_name')->default('Kontributor'); // Nama pengusul
            $table->string('proposed_by_avatar', 5)->default('KT');     // Inisial avatar
            $table->integer('likes')->default(1);                 // Total likes / apresiasi
            $table->json('tags')->nullable();                     // Tag JSON untuk query pencarian
            $table->timestamps();                                 // created_at & updated_at
        });
    }

    /**
     * INI BUAT APA: Membatalkan/menghapus migrasi (Rollback)
     * FUNGSINYA APA: Menghapus tabel dari database jika migrasi di-reset
     * AMBILNYA DARI MANA: Dipanggil saat menjalankan 'php artisan migrate:rollback'
     */
    public function down(): void
    {
        Schema::dropIfExists('slang_words');
    }
};
