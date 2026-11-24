<?php

/**
 * ==============================================================================
 * FILE: app/Http/Controllers/Api/KamusController.php (API Publik Kamus Format JSON)
 * ==============================================================================
 * 1. INI BUAT APA:
 *    Sebagai controller API publik read-only dengan format respons mirip wilayah.id:
 *    setiap endpoint berakhiran `.json` dan mengembalikan `{ data: [...], meta: {...} }`.
 *
 * 2. FUNGSINYA APA:
 *    - GET /api/dialek.json             -> Daftar dialek/daerah asal kata
 *    - GET /api/kategori.json           -> Daftar kategori kata
 *    - GET /api/dialek/{kode}.json      -> Daftar kata dalam satu dialek
 *    - GET /api/kategori/{kode}.json    -> Daftar kata dalam satu kategori
 *    - GET /api/kata/{slug}.json        -> Detail satu kata
 *    - GET /api/cari.json?q=...         -> Pencarian kata
 *
 * 3. AMBILNYA DARI MANA:
 *    - Model: `App\Models\SlangWord` (tabel `slang_words` MySQL)
 *    - `{kode}` = hasil Str::slug() dari nama (misal 'solo-jogja')
 * ==============================================================================
 */

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SlangWord;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class KamusController extends Controller
{
    /**
     * INI BUAT APA: Daftar seluruh dialek/daerah asal kosakata
     * FUNGSINYA APA: Mengelompokkan kolom `region`, kode = slug nama
     * AMBILNYA DARI MANA: GET /api/dialek.json
     */
    public function dialek()
    {
        return $this->respond($this->groupBy('region'), ['tingkat' => 'dialek']);
    }

    /**
     * INI BUAT APA: Daftar seluruh kategori tata bahasa
     * FUNGSINYA APA: Mengelompokkan kolom `category`, kode = slug nama
     * AMBILNYA DARI MANA: GET /api/kategori.json
     */
    public function kategori()
    {
        return $this->respond($this->groupBy('category'), ['tingkat' => 'kategori']);
    }

    /**
     * INI BUAT APA: Daftar kata berdasarkan kode dialek
     * FUNGSINYA APA: Mencocokkan slug region dengan parameter, 404 jika tidak ada
     * AMBILNYA DARI MANA: GET /api/dialek/{kode}.json
     */
    public function kataPerDialek(string $kode)
    {
        return $this->kataBy('region', $kode);
    }

    /**
     * INI BUAT APA: Daftar kata berdasarkan kode kategori
     * FUNGSINYA APA: Mencocokkan slug category dengan parameter, 404 jika tidak ada
     * AMBILNYA DARI MANA: GET /api/kategori/{kode}.json
     */
    public function kataPerKategori(string $kode)
    {
        return $this->kataBy('category', $kode);
    }

    /**
     * INI BUAT APA: Detail lengkap satu kosakata
     * FUNGSINYA APA: Mengembalikan objek tunggal di `data`, 404 jika slug tidak ada
     * AMBILNYA DARI MANA: GET /api/kata/{slug}.json
     */
    public function kata(string $slug)
    {
        $word = SlangWord::where('slug', $slug)->first();

        if (! $word) {
            return $this->notFound();
        }

        return response()->json([
            'data' => $this->detail($word),
            'meta' => ['tingkat' => 'kata', 'diperbarui' => $word->updated_at?->toIso8601String()],
        ]);
    }

    /**
     * INI BUAT APA: Pencarian kata berdasarkan teks
     * FUNGSINYA APA: Mencari di kolom word & definition, minimal 2 karakter
     * AMBILNYA DARI MANA: GET /api/cari.json?q=ambyar
     */
    public function cari(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        if (mb_strlen($q) < 2) {
            return response()->json(['errors' => ['q' => 'Minimal 2 karakter']], 422);
        }

        $words = SlangWord::where('word', 'like', "%{$q}%")
            ->orWhere('definition', 'like', "%{$q}%")
            ->orderBy('word')
            ->get();

        return $this->respond($words->map(fn($w) => $this->ringkas($w))->values(), [
            'tingkat' => 'kata',
            'kata_kunci' => $q,
        ]);
    }

    /**
     * INI BUAT APA: Helper pengelompokan kolom menjadi daftar {kode, nama, jumlah_kata}
     */
    private function groupBy(string $column)
    {
        return SlangWord::selectRaw("{$column} as nama, count(*) as jumlah")
            ->groupBy($column)
            ->orderBy($column)
            ->get()
            ->map(fn($row) => [
                'kode' => Str::slug($row->nama),
                'nama' => $row->nama,
                'jumlah_kata' => (int) $row->jumlah,
            ])
            ->values();
    }

    /**
     * INI BUAT APA: Helper daftar kata berdasarkan kolom + slug kode
     */
    private function kataBy(string $column, string $kode)
    {
        $nama = SlangWord::distinct()->pluck($column)
            ->first(fn($value) => Str::slug($value) === $kode);

        if ($nama === null) {
            return $this->notFound();
        }

        $words = SlangWord::where($column, $nama)->orderBy('word')->get();

        return $this->respond($words->map(fn($w) => $this->ringkas($w))->values(), [
            'tingkat' => 'kata',
            'induk' => ['kode' => $kode, 'nama' => $nama],
        ]);
    }

    /**
     * INI BUAT APA: Format ringkas satu kata untuk daftar
     */
    private function ringkas(SlangWord $w): array
    {
        return [
            'kode' => $w->slug,
            'nama' => $w->word,
            'kode_dialek' => Str::slug($w->region),
            'kode_kategori' => Str::slug($w->category),
        ];
    }

    /**
     * INI BUAT APA: Format lengkap satu kata untuk detail
     */
    private function detail(SlangWord $w): array
    {
        return $this->ringkas($w) + [
            'emoji' => $w->emoji,
            'dialek' => $w->region,
            'kategori' => $w->category,
            'arti' => $w->definition,
            'contoh' => $w->example,
            'suka' => $w->likes,
            'tag' => $w->tags ?? [],
            'pengusul' => $w->proposed_by_name,
            'dibuat' => $w->created_at?->toIso8601String(),
        ];
    }

    /**
     * INI BUAT APA: Pembungkus respons standar { data, meta }
     */
    private function respond($data, array $meta = [])
    {
        $updatedAt = SlangWord::max('updated_at');

        return response()->json([
            'data' => $data,
            'meta' => $meta + [
                'total' => count($data),
                'diperbarui' => $updatedAt ? Carbon::parse($updatedAt)->toIso8601String() : null,
            ],
        ]);
    }

    /**
     * INI BUAT APA: Respons 404 seragam
     */
    private function notFound()
    {
        return response()->json(['errors' => ['message' => 'Data tidak ditemukan']], 404);
    }
}
