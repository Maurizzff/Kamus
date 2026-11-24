<?php

/**
 * ==============================================================================
 * FILE: database/seeders/DatabaseSeeder.php (Seeder Data Awal MySQL)
 * ==============================================================================
 * 1. INI BUAT APA:
 *    Sebagai berkas pengisi data awal otomatis (Data Seeder) ke dalam tabel database
 *    MySQL (`users` dan `slang_words`) saat perintah `php artisan db:seed` dijalankan.
 * 
 * 2. FUNGSINYA APA:
 *    - Menghindari database kosong saat pertama kali diinstal/dimigrasikan.
 *    - Membuat 2 akun demo awal terverifikasi:
 *      * 'joko_boso' (Joko Sudiro - Sultan Slang Kontributor Senior)
 *      * 'siti_arekan' (Siti Rahmawati - Kontributor Arekan)
 *    - Mengisi puluhan kosakata slang bahasa Jawa populer ke tabel `slang_words`
 *      menggunakan method `SlangWord::firstOrCreate()` agar tidak terjadi duplikasi data.
 * 
 * 3. AMBILNYA DARI MANA:
 *    - Model User & SlangWord: `App\Models\User` dan `App\Models\SlangWord`
 *    - Hash Facade: `Illuminate\Support\Facades\Hash` untuk enkripsi password demo
 *    - Dijalankan via perintah terminal: `php artisan migrate --seed`
 * ==============================================================================
 */

namespace Database\Seeders;

use App\Models\SlangWord;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * INI BUAT APA: Metode eksekusi utama pengisian data awal
     * FUNGSINYA APA: Menjalankan urutan pembuatan user demo dan penyisipan data kamus ke MySQL
     * AMBILNYA DARI MANA: Dipanggil otomatis oleh Artisan runner DatabaseSeeder
     */
    public function run(): void
    {
        // ----------------------------------------------------------------------
        // TAHAP 1: PEMBUATAN AKUN PENGGUNA DEMO
        // ----------------------------------------------------------------------
        User::firstOrCreate(
            ['username' => 'joko_boso'],
            [
                'name' => 'Joko Sudiro',
                'email' => 'joko.slang@jawa.id',
                'password' => Hash::make('password123'),
                'role' => 'Sultan Slang (Kontributor Senior)',
                'bio' => 'Pecinta dialek Jawa Mataraman & Suroboyoan. Aktif ngumpulake kosakata slang Jawa anyar wiwit 2023.',
                'region' => 'Surakarta & Surabaya',
                'avatar_text' => 'JO',
                'reputation_points' => 2480,
            ]
        );

        User::firstOrCreate(
            ['username' => 'siti_arekan'],
            [
                'name' => 'Siti Rahmawati',
                'email' => 'siti.arekan@jawa.id',
                'password' => Hash::make('password123'),
                'role' => 'Kontributor Arekan',
                'bio' => 'Penggiat budaya dan dialek boso Arekan Suroboyo.',
                'region' => 'Surabaya',
                'avatar_text' => 'SR',
                'reputation_points' => 1540,
            ]
        );

        // ----------------------------------------------------------------------
        // TAHAP 2: DAFTAR KOSAKATA SLANG AWAL (INITIAL SLANG DATA)
        // ----------------------------------------------------------------------
        $words = [
            [
                'slug' => 'ambyar',
                'word' => 'Ambyar',
                'emoji' => '💔',
                'category' => 'Ungkapan',
                'region' => 'Solo / Jogja',
                'definition' => 'Keadaan di mana hati, perasaan, rencana, atau suatu hal hancur berkeping-keping hingga tak tersisa. Sering dipakai untuk menggambarkan patah hati yang teramat parah.',
                'example' => 'Loro ati iki lur, weruh mantan rabi karo kancaku dewe, rasane langsung ambyar tenan!',
                'proposed_by_name' => 'Sobat Ambyar Solo',
                'proposed_by_avatar' => 'SA',
                'likes' => 1240,
            ],
            [
                'slug' => 'mbois',
                'word' => 'Mbois',
                'emoji' => '😎',
                'category' => 'Kata Sifat',
                'region' => 'Surabaya / Malang',
                'definition' => 'Keren, bergaya, modis, atau sangat memukau (slang khas Arek Jawa Timur, sering disandingkan dengan Mbois Ilakes).',
                'example' => 'Gayamu saiki mbois pol rek, numpak vespa matic anyar nganggo jaket levis!',
                'proposed_by_name' => 'Bambang Mbois',
                'proposed_by_avatar' => 'BM',
                'likes' => 980,
            ],
            [
                'slug' => 'rungkad',
                'word' => 'Rungkad',
                'emoji' => '🥀',
                'category' => 'Kata Sifat',
                'region' => 'Jawa Tengah & Timur',
                'definition' => 'Tumbang, roboh, hancur lebur sampai ke akar-akarnya, atau kondisi keuangan/mental yang sedang bangkrut total.',
                'example' => 'Minggu iki rungkad entek-entekan lur, dompet tipis tur ora iso tuku kopi sachet acan.',
                'proposed_by_name' => 'Cak Lontong',
                'proposed_by_avatar' => 'CL',
                'likes' => 1150,
            ],
            [
                'slug' => 'sambat',
                'word' => 'Sambat',
                'emoji' => '😩',
                'category' => 'Kata Kerja',
                'region' => 'Umum Jawa',
                'definition' => 'Mengeluh atau mencurahkan kepenatan beban hidup, lelahnya rutinitas, maupun pekerjaan kepada orang lain ataupun media sosial.',
                'example' => 'Kerjo yo kerjo mas, ning ojo lali sambat ben ora njebluk utekmu.',
                'proposed_by_name' => 'Giyarto Sleman',
                'proposed_by_avatar' => 'GS',
                'likes' => 875,
            ],
            [
                'slug' => 'mletre',
                'word' => 'Mletre',
                'emoji' => '🥴',
                'category' => 'Kata Sifat',
                'region' => 'Jawa Tengah / DIY',
                'definition' => 'Kondisi hilang kendali akibat mabuk, teler, atau bertingkah konyol dan banyak tingkah yang tak beraturan.',
                'example' => 'Bengi iki bocah-bocah podo mletre bar nongkrong nganti subuh ning angkringan.',
                'proposed_by_name' => 'Mas Joko',
                'proposed_by_avatar' => 'JO',
                'likes' => 642,
            ],
            [
                'slug' => 'cidro',
                'word' => 'Cidro',
                'emoji' => '🥺',
                'category' => 'Kata Kerja',
                'region' => 'Surakarta / Jogja',
                'definition' => 'Mengingkari janji suci, mengkhianati komitmen, atau menyakiti pasangan yang sudah tulus berkorban.',
                'example' => 'Dek, kowe biyen janji ora bakal cidro, saiki kok malah ninggal tatu?',
                'proposed_by_name' => 'Didi Kempot Fans',
                'proposed_by_avatar' => 'DK',
                'likes' => 910,
            ],
            [
                'slug' => 'ndlogok',
                'word' => 'Ndlogok',
                'emoji' => '🤪',
                'category' => 'Seruan',
                'region' => 'Yogyakarta',
                'definition' => 'Kata umpatan akrab khas Yogyakarta yang digunakan untuk mengekspresikan keheranan, rasa konyol, atau ledekan sayang antar kawan dekat.',
                'example' => 'Halah ndlogok kowe iki, jarene arep mangkat jam pitu malah nembe tangi turu!',
                'proposed_by_name' => 'Aditya Malioboro',
                'proposed_by_avatar' => 'AM',
                'likes' => 720,
            ],
            [
                'slug' => 'suwung',
                'word' => 'Suwung',
                'emoji' => '🕳️',
                'category' => 'Kata Sifat',
                'region' => 'Umum Jawa',
                'definition' => 'Kondisi hati atau pikiran yang hampa, sepi, kosong, dan tidak memiliki gairah untuk melakukan aktivitas apapun.',
                'example' => 'Malam minggu kok hawane suwung banget ya, ora ono sing nge-chat babar blas.',
                'proposed_by_name' => 'Rina Kartika',
                'proposed_by_avatar' => 'RK',
                'likes' => 540,
            ],
            [
                'slug' => 'bolo',
                'word' => 'Bolo',
                'emoji' => '🤝',
                'category' => 'Kata Benda',
                'region' => 'Jawa Timur & Tengah',
                'definition' => 'Teman akrab, kawan seperjuangan, konco kenthel, atau sekutu satu kubu. Ungkapan Bolo Dewe berarti kawan sendiri.',
                'example' => 'Tenang wae rek, Mas Budi iku bolo dewe, mesti diwenehi diskon khusus!',
                'proposed_by_name' => 'Cak Agus',
                'proposed_by_avatar' => 'CA',
                'likes' => 830,
            ],
            [
                'slug' => 'ndusel',
                'word' => 'Ndusel',
                'emoji' => '🥰',
                'category' => 'Kata Kerja',
                'region' => 'Umum Jawa',
                'definition' => 'Tindakan menempelkan kepala, pipi, atau tubuh secara manja ke orang tersayang, bantal, atau selimut hangat.',
                'example' => 'Yen hawa adem udan ngene iki pancen paling wenak ndusel karo guling ning kamar.',
                'proposed_by_name' => 'Dewi Lestari',
                'proposed_by_avatar' => 'DL',
                'likes' => 760,
            ],
            [
                'slug' => 'modar',
                'word' => 'Modar',
                'emoji' => '😵',
                'category' => 'Seruan',
                'region' => 'Jawa Kasar / Gaul',
                'definition' => 'Secara harfiah berarti mati, namun dalam slang sehari-hari digunakan untuk mengekspresikan kelelahan luar biasa atau situasi buntu.',
                'example' => 'Lembur telung dino berturut-turut, modar tenan awakku rasane ameh copot!',
                'proposed_by_name' => 'Kuncoro Tech',
                'proposed_by_avatar' => 'KT',
                'likes' => 670,
            ],
            [
                'slug' => 'cangkeman',
                'word' => 'Cangkeman',
                'emoji' => '🗣️',
                'category' => 'Kata Sifat',
                'region' => 'Jawa Timur & Tengah',
                'definition' => 'Sifat orang yang terlalu banyak omong kosong, suka membual, cerewet, atau ikut campur urusan orang lain.',
                'example' => 'Ojo kakehan cangkeman, yen wani langsung buktikno ning lapangan saiki!',
                'proposed_by_name' => 'Gatot Kaca',
                'proposed_by_avatar' => 'GK',
                'likes' => 512,
            ],
            [
                'slug' => 'pancen-oye',
                'word' => 'Pancen Oye',
                'emoji' => '👍',
                'category' => 'Ungkapan',
                'region' => 'Umum Jawa',
                'definition' => 'Ungkapan penegasan bahwa sesuatu hal itu memang benar-benar mantap, paten, hebat, dan tak diragukan lagi mutunya.',
                'example' => 'Rawon Nguling ning kene pancen oye rek, bumbune medok daginge empuk!',
                'proposed_by_name' => 'Kulineran Jowo',
                'proposed_by_avatar' => 'KJ',
                'likes' => 690,
            ],
            [
                'slug' => 'sak-karepmu',
                'word' => 'Sak Karepmu',
                'emoji' => '🤷‍♂️',
                'category' => 'Ungkapan',
                'region' => 'Umum Jawa',
                'definition' => 'Terserah maumu, ungkapan pasrah atau sedikit kesal ketika lawan bicara susah diatur atau keras kepala.',
                'example' => 'Wis dikandhani bola-bali panggah ngeyel, yo wis sak karepmu wae lah!',
                'proposed_by_name' => 'Mbak Yuni',
                'proposed_by_avatar' => 'MY',
                'likes' => 810,
            ],
            [
                'slug' => 'gatheli',
                'word' => 'Gatheli',
                'emoji' => '😏',
                'category' => 'Kata Sifat',
                'region' => 'Surabaya',
                'definition' => 'Slang khas Suroboyoan untuk menggambarkan tingkah yang menjengkelkan, tengil, nakal, atau menggelitik tawa antar kawan karib.',
                'example' => 'Raine gatheli pol bocah iku, wis ngerti aku luwe malah pamer sate kambing!',
                'proposed_by_name' => 'Arek Wonokromo',
                'proposed_by_avatar' => 'AW',
                'likes' => 930,
            ],
            [
                'slug' => 'guyon',
                'word' => 'Guyon',
                'emoji' => '😂',
                'category' => 'Kata Kerja',
                'region' => 'Umum Jawa',
                'definition' => 'Bercanda, melucu, atau bersenda gurau yang bertujuan untuk mencairkan suasana tanpa niat menyinggung hati.',
                'example' => 'Ojo dilebokne ati mas, mau iku mung guyon waton ben ora spaneng.',
                'proposed_by_name' => 'Pak RT Guyub',
                'proposed_by_avatar' => 'PR',
                'likes' => 855,
            ]
        ];

        foreach ($words as $w) {
            SlangWord::firstOrCreate(
                ['slug' => $w['slug']],
                $w
            );
        }
    }
}
