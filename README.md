# KSBJ - Kamus Slang Bahasa Jawa

Aplikasi kamus slang bahasa Jawa (Ionic React + Laravel 12 API), lengkap dengan API publik statis di GitHub Pages.

## Struktur

| Folder | Isi |
| :--- | :--- |
| `myApp/` | Frontend Ionic React + Vite + Bootstrap 5 |
| `backend-ksbj/` | Backend Laravel 12 + MySQL + Sanctum (login, usul kata, like, API kamus) |
| `ksbj-api/` | Hasil export JSON statis, dipublikasikan lewat GitHub Pages |

Dokumentasi lengkap: [DOKUMENTASI_LENGKAP_PROJECT.md](DOKUMENTASI_LENGKAP_PROJECT.md)

## API publik (GitHub Pages, read-only)

Base URL: `https://maurizzff.github.io/ksbj-api/api`

| Endpoint | Isi |
| :--- | :--- |
| `/dialek.json` | Daftar dialek |
| `/kategori.json` | Daftar kategori |
| `/dialek/{kode}.json` | Kata per dialek |
| `/kategori/{kode}.json` | Kata per kategori |
| `/kata/{slug}.json` | Detail satu kata |

Contoh:

```js
const res = await fetch("https://maurizzff.github.io/ksbj-api/api/kata/ambyar.json");
const { data } = await res.json();
```

Memperbarui API statis setelah data berubah:

```bash
cd backend-ksbj
php artisan kamus:export     # tulis ulang ../ksbj-api
```

Lalu push isi `ksbj-api/` ke repo `Maurizzff/ksbj-api`.

## Menjalankan lokal

Frontend (daftar kata dibaca dari API Pages, jadi cukup ini untuk melihat data):

```bash
cd myApp
npm install
npm run dev        # http://localhost:5173
```

Backend Laravel (opsional, untuk login/register/usul kata/like; tanpa ini otomatis fallback offline):

```bash
cd backend-ksbj
composer install
cp .env.example .env
php artisan key:generate
# isi koneksi MySQL di .env (DB: db_kamus_slang), lalu:
php artisan migrate --seed
php artisan serve  # http://127.0.0.1:8000
```

Akun demo: `joko_boso` / `password123`, `siti_arekan` / `password123`.
