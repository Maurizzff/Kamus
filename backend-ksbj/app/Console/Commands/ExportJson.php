<?php

/**
 * ==============================================================================
 * FILE: app/Console/Commands/ExportJson.php (Export API Kamus ke File JSON Statis)
 * ==============================================================================
 * 1. INI BUAT APA:
 *    Mengubah seluruh endpoint KamusController menjadi file .json statis agar bisa
 *    di-hosting gratis di GitHub Pages (seperti wilayah.id).
 *
 * 2. FUNGSINYA APA:
 *    - Menulis api/dialek.json, api/kategori.json
 *    - Menulis api/dialek/{kode}.json, api/kategori/{kode}.json, api/kata/{slug}.json
 *    - Endpoint cari.json tidak diekspor (butuh query ?q=, tidak bisa statis)
 *
 * 3. AMBILNYA DARI MANA:
 *    - Dijalankan: php artisan kamus:export [folder_tujuan]
 *    - Default tujuan: ../ksbj-api (sejajar folder backend-ksbj)
 * ==============================================================================
 */

namespace App\Console\Commands;

use App\Http\Controllers\Api\KamusController;
use App\Models\SlangWord;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ExportJson extends Command
{
    protected $signature = 'kamus:export {dir? : Folder tujuan}';

    protected $description = 'Export API kamus menjadi file JSON statis untuk GitHub Pages';

    public function handle(KamusController $kamus): int
    {
        $root = $this->argument('dir') ?: base_path('../ksbj-api');
        $api = $root . '/api';

        File::deleteDirectory($api);

        $this->save("$api/dialek.json", $kamus->dialek());
        $this->save("$api/kategori.json", $kamus->kategori());

        foreach (SlangWord::distinct()->pluck('region') as $nama) {
            $kode = Str::slug($nama);
            $this->save("$api/dialek/$kode.json", $kamus->kataPerDialek($kode));
        }

        foreach (SlangWord::distinct()->pluck('category') as $nama) {
            $kode = Str::slug($nama);
            $this->save("$api/kategori/$kode.json", $kamus->kataPerKategori($kode));
        }

        foreach (SlangWord::pluck('slug') as $slug) {
            $this->save("$api/kata/$slug.json", $kamus->kata($slug));
        }

        // Matikan Jekyll agar GitHub Pages menyajikan file apa adanya
        File::put("$root/.nojekyll", '');

        $this->info("Selesai! File JSON ada di: " . realpath($root));

        return self::SUCCESS;
    }

    /**
     * INI BUAT APA: Menyimpan isi respons JSON ke file
     */
    private function save(string $path, $response): void
    {
        File::ensureDirectoryExists(dirname($path));
        File::put($path, json_encode($response->getData(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }
}
