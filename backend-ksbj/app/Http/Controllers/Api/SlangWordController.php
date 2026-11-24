<?php

/**
 * ==============================================================================
 * FILE: app/Http/Controllers/Api/SlangWordController.php (Controller Kosakata API)
 * ==============================================================================
 * 1. INI BUAT APA:
 *    Sebagai controller yang menangani seluruh operasi CRUD dan interaksi sosial
 *    (pemberian like) terhadap data kosakata slang bahasa Jawa.
 * 
 * 2. FUNGSINYA APA:
 *    - `index()`:
 *      * Mengambil seluruh data kosakata dari tabel `slang_words`.
 *      * Menerapkan pencarian dinamis (search) berdasarkan kata, definisi, atau wilayah.
 *      * Menerapkan filter kategori (Ungkapan, Kata Sifat, Kata Kerja, dll).
 *      * Mengurutkan kata terbaru di posisi teratas (`orderBy('created_at', 'desc')`).
 *      * Memformat struktur output sesuai kebutuhan frontend (`toFrontendArray()`).
 *    - `store()`:
 *      * Memvalidasi form input usulan kata (word, definition wajib diisi).
 *      * Membuat slug unik otomatis dari nama kata menggunakan Str::slug().
 *      * Menyimpan kata baru ke tabel `slang_words` di database MySQL XAMPP.
 *      * Menambahkan +50 poin reputasi kepada user pengusul jika terautentikasi.
 *    - `show()`:
 *      * Mengambil rincian 1 kata berdasarkan slug atau id.
 *    - `like()`:
 *      * Menambah 1 poin apresiasi (increment likes) pada kata yang dipilih.
 * 
 * 3. AMBILNYA DARI MANA:
 *    - Model SlangWord: `App\Models\SlangWord` (Tabel `slang_words` MySQL)
 *    - Request: `Illuminate\Http\Request` (Query parameters & form body)
 *    - Str Helper: `Illuminate\Support\Str` (Pembuat URL-friendly slug)
 * ==============================================================================
 */

namespace App\Http\Controllers\Api;

// AMBIL DARI: Framework Laravel
// BUAT APA & FUNGSINYA: Kelas induk controller
use App\Http\Controllers\Controller;

// AMBIL DARI: Model Eloquent lokal
// BUAT APA & FUNGSINYA: Berinteraksi dengan tabel 'slang_words' di MySQL
use App\Models\SlangWord;

// AMBIL DARI: Framework Laravel
// BUAT APA & FUNGSINYA: Menangkap HTTP request dari frontend
use Illuminate\Http\Request;

// AMBIL DARI: Framework Laravel
// BUAT APA & FUNGSINYA: Utilitas string untuk pembuatan slug URL yang bersih
use Illuminate\Support\Str;

class SlangWordController extends Controller
{
    /**
     * INI BUAT APA: Mengambil daftar seluruh kata slang (List API)
     * FUNGSINYA APA:
     *   - Menerima parameter pencarian `search` (opsional) dan menyaring kata yang cocok.
     *   - Menerima parameter filter `category` (opsional) untuk menyaring kategori tertentu.
     *   - Mengembalikan daftar kata dalam format JSON standar frontend.
     * AMBILNYA DARI MANA: Query string dari GET /api/words?search=...&category=...
     */
    public function index(Request $request)
    {
        $query = SlangWord::query();

        // Fitur pencarian kata kunci
        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('word', 'like', "%{$search}%")
                  ->orWhere('definition', 'like', "%{$search}%")
                  ->orWhere('region', 'like', "%{$search}%");
            });
        }

        // Fitur filter kategori
        if ($category = $request->query('category')) {
            if ($category !== 'Semua') {
                $query->where('category', $category);
            }
        }

        // Urutkan dari kosakata paling baru
        $words = $query->orderBy('created_at', 'desc')->get();

        // Format ulang setiap objek kata ke bentuk JSON yang diharapkan frontend
        $formatted = $words->map(fn($w) => $w->toFrontendArray());

        return response()->json([
            'status' => 'success',
            'total' => $words->count(),
            'data' => $formatted,
        ]);
    }

    /**
     * INI BUAT APA: Menyimpan usulan kosakata slang baru (Store / Usulkan Kata)
     * FUNGSINYA APA:
     *   1. Validasi input kata dan definisi wajib diisi.
     *   2. Buat slug unik dari nama kata (misal 'ambyar-1234').
     *   3. Deteksi identitas pengusul (dari user login atau nama tamu).
     *   4. Simpan ke tabel `slang_words` MySQL.
     *   5. Tambahkan poin reputasi kontributor sebesar +50 poin.
     *   6. Mengembalikan data kata baru dengan status 201 Created.
     * AMBILNYA DARI MANA: Payload form modal UsulkanKataModal.jsx via POST /api/words
     */
    public function store(Request $request)
    {
        // Validasi input request
        $request->validate([
            'word' => 'required|string|max:100',
            'definition' => 'required|string',
            'emoji' => 'nullable|string|max:16',
            'category' => 'nullable|string|max:50',
            'region' => 'nullable|string|max:100',
            'example' => 'nullable|string',
            'proposerName' => 'nullable|string|max:100',
        ]);

        // Buat slug unik berbasis timestamp 4 digit belakang
        $baseSlug = Str::slug($request->word);
        $slug = $baseSlug . '-' . substr(time(), -4);

        // Ambil user login jika ada
        $currentUser = $request->user();
        $proposerName = $currentUser ? $currentUser->name : ($request->input('proposerName') ?: 'Kontributor Tamu');
        $proposerAvatar = $currentUser
            ? ($currentUser->avatar_text ?: $this->generateInitials($currentUser->name))
            : $this->generateInitials($proposerName);

        // Insert ke database MySQL
        $slangWord = SlangWord::create([
            'slug' => $slug,
            'word' => trim($request->word),
            'emoji' => $request->emoji ?: '✨',
            'category' => $request->category ?: 'Ungkapan',
            'region' => $request->region ?: 'Umum Jawa',
            'definition' => trim($request->definition),
            'example' => $request->example ? trim($request->example) : null,
            'proposed_by_name' => $proposerName,
            'proposed_by_avatar' => $proposerAvatar,
            'likes' => 1,
            'tags' => [strtolower($request->word), strtolower($request->category ?: 'slang')],
        ]);

        // Tambah poin reputasi akun pengguna
        if ($currentUser) {
            $currentUser->increment('reputation_points', 50);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Kosakata kasil diusulake (berhasil ditambahkan)!',
            'data' => $slangWord->toFrontendArray(),
        ], 201);
    }

    /**
     * INI BUAT APA: Menampilkan detail satu kata slang tertentu (Show Detail API)
     * FUNGSINYA APA: Mengambil 1 baris kata dari database berdasarkan slug atau ID
     * AMBILNYA DARI MANA: Parameter URL `slug` pada GET /api/words/{slug}
     */
    public function show($slug)
    {
        $word = SlangWord::where('slug', $slug)
            ->orWhere('id', $slug)
            ->firstOrFail();

        return response()->json([
            'status' => 'success',
            'data' => $word->toFrontendArray(),
        ]);
    }

    /**
     * INI BUAT APA: Menambah apresiasi / like pada kata slang (Like API)
     * FUNGSINYA APA: Menaikkan nilai kolom `likes` sebanyak 1 di tabel database MySQL
     * AMBILNYA DARI MANA: Parameter URL `slug` pada POST /api/words/{slug}/like
     */
    public function like($slug)
    {
        $word = SlangWord::where('slug', $slug)
            ->orWhere('id', $slug)
            ->firstOrFail();

        // Naikkan jumlah like +1
        $word->increment('likes');

        return response()->json([
            'status' => 'success',
            'message' => 'Matur nuwun atas apresiasinya!',
            'likes' => $word->likes,
        ]);
    }

    /**
     * INI BUAT APA: Helper pembuat inisial avatar profil pengguna
     * FUNGSINYA APA:
     *   - 1 kata (misal 'moriz' atau 'siti'): menghasilkan 1 huruf kapital ('M', 'S')
     *   - 2 kata atau lebih (misal 'joko boso'): menghasilkan 2 huruf inisial ('JB')
     * AMBILNYA DARI MANA: Parameter string $name
     */
    public function generateInitials(?string $name): string
    {
        if (empty($name)) {
            return 'KT';
        }
        $words = preg_split('/\s+/', trim($name));
        if (empty($words) || empty($words[0])) {
            return 'KT';
        }
        if (count($words) === 1) {
            return strtoupper(mb_substr($words[0], 0, 1));
        }
        return strtoupper(mb_substr($words[0], 0, 1) . mb_substr($words[1], 0, 1));
    }
}
