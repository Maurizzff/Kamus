<?php

/**
 * ==============================================================================
 * FILE: app/Models/SlangWord.php (Model Eloquent Data Kosakata Slang Jawa)
 * ==============================================================================
 * 1. INI BUAT APA:
 *    Sebagai representasi Object Relational Mapping (ORM) dari tabel database `slang_words`
 *    di MySQL (XAMPP).
 * 
 * 2. FUNGSINYA APA:
 *    - Menentukan kolom yang aman untuk diisi secara massal (`$fillable`).
 *    - Mengonversi format tipe data database ke tipe native PHP (`$casts`), misalnya
 *      kolom JSON tags menjadi array PHP dan likes menjadi integer.
 *    - Menyediakan method transformasi `toFrontendArray()` agar format penamaan
 *      properti objek (misal `proposedBy.avatarText`) sesuai dengan komponen React frontend.
 * 
 * 3. AMBILNYA DARI MANA:
 *    - Model dasar Eloquent: `Illuminate\Database\Eloquent\Model`
 *    - Tabel database: `slang_words` di MySQL database `db_kamus_slang`
 * ==============================================================================
 */

namespace App\Models;

// AMBIL DARI: Framework Laravel
// BUAT APA & FUNGSINYA: Trait untuk generate data testing/seeding
use Illuminate\Database\Eloquent\Factories\HasFactory;

// AMBIL DARI: Framework Laravel
// BUAT APA & FUNGSINYA: Kelas dasar Eloquent ORM
use Illuminate\Database\Eloquent\Model;

class SlangWord extends Model
{
    use HasFactory;

    /**
     * INI BUAT APA: Daftar atribut/kolom tabel yang diizinkan untuk diisi massal (Mass Assignment)
     * FUNGSINYA APA: Mencegah celah keamanan Mass Assignment Vulnerability
     * AMBILNYA DARI MANA: Kolom-kolom di tabel `slang_words` hasil file migrasi
     */
    protected $fillable = [
        'slug',
        'word',
        'emoji',
        'category',
        'region',
        'definition',
        'example',
        'proposed_by_name',
        'proposed_by_avatar',
        'likes',
        'tags',
    ];

    /**
     * INI BUAT APA: Casting tipe data atribut model
     * FUNGSINYA APA:
     *   - 'tags' => 'array': Mengonversi format JSON string di MySQL menjadi array PHP otomatis
     *   - 'likes' => 'integer': Memastikan angka like selalu berupa bilangan bulat (int)
     * AMBILNYA DARI MANA: Fitur Attribute Casting bawaan Eloquent Laravel
     */
    protected $casts = [
        'tags' => 'array',
        'likes' => 'integer',
    ];

    /**
     * INI BUAT APA: Helper pemformat response JSON untuk Frontend Ionic React
     * FUNGSINYA APA:
     *   Mengubah nama kolom snake_case (seperti proposed_by_name) menjadi struktur
     *   nested camelCase yang diharapkan oleh komponen React (proposedBy.name, proposedBy.date, dll.)
     * AMBILNYA DARI MANA: Data instance model SlangWord ini (`$this`)
     */
    public function toFrontendArray(): array
    {
        return [
            'id' => $this->slug,
            'word' => $this->word,
            'emoji' => $this->emoji,
            'category' => $this->category,
            'region' => $this->region,
            'definition' => $this->definition,
            'example' => $this->example,
            'proposedBy' => [
                'name' => $this->proposed_by_name,
                'date' => $this->created_at ? $this->created_at->translatedFormat('d F Y') : 'Terbaru',
                'avatarText' => $this->proposed_by_avatar,
            ],
            'likes' => $this->likes,
            'tags' => $this->tags ?? [$this->slug, strtolower($this->category)],
        ];
    }
}
