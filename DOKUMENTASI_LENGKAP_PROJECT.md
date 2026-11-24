# 📚 DOKUMENTASI LENGKAP PROYEK & RIWAYAT PENGEMBANGAN
## KSBJ — Kamus Slang Bahasa Jawa (Ionic React + Bootstrap + Laravel 12 API + MySQL XAMPP)

---

## 📌 DAFTAR ISI
1. [Deskripsi Proyek & Tujuan](#1-deskripsi-proyek--tujuan)
2. [Teknologi yang Digunakan](#2-teknologi-yang-digunakan)
3. [Rangkuman Diskusi & Tahapan Pengerjaan](#3-rangkuman-diskusi--tahapan-pengerjaan)
   - [Tahap 1: Pembuatan Halaman Utama & Komponen](#tahap-1-pembuatan-halaman-utama--komponen)
   - [Tahap 2: Penyempurnaan Halaman Dashboard](#tahap-2-penyempurnaan-halaman-dashboard)
   - [Tahap 3: Sistem Autentikasi & Proteksi Rute (Wajib Login)](#tahap-3-sistem-autentikasi--proteksi-rute-wajib-login)
   - [Tahap 4: Konsultasi & Rekomendasi Backend API](#tahap-4-konsultasi--rekomendasi-backend-api)
   - [Tahap 5: Implementasi Backend Laravel API & Integrasi MySQL](#tahap-5-implementasi-backend-laravel-api--integrasi-mysql)
4. [Struktur Folder & File Proyek](#4-struktur-folder--file-proyek)
5. [Spesifikasi Endpoint API Laravel](#5-spesifikasi-endpoint-api-laravel)
6. [Panduan Menjalankan Proyek (Running Guide)](#6-panduan-menjalankan-proyek-running-guide)
7. [Akun Uji Coba (Demo Credentials)](#7-akun-uji-coba-demo-credentials)

---

## 1. DESKRIPSI PROYEK & TUJUAN
Proyek ini adalah aplikasi web/mobile hybrid bertema **Kamus Slang Bahasa Jawa (KSBJ)** yang terinspirasi dari tampilan referensi kamus online populer (seperti KBBJ). Aplikasi ini bertujuan untuk mendokumentasikan, mencari, dan mengusulkan kosakata gaul/slang bahasa Jawa terkini dari berbagai dialek (Arekan Jawa Timur, Mataraman Solo-Yogya, hingga Banyumasan/Ngapak).

Aplikasi dibangun dengan arsitektur modern:
- **Frontend**: Menggunakan **Ionic Framework React** dengan antarmuka berbasis **Bootstrap 5** dan **Bootstrap Icons** yang responsif untuk perangkat mobile maupun desktop.
- **Backend**: Menggunakan **Laravel 12 RESTful API** dengan database **MySQL (XAMPP)** dan autentikasi token **Laravel Sanctum**.

---

## 2. TEKNOLOGI YANG DIGUNAKAN
| Komponen | Teknologi | Keterangan |
| :--- | :--- | :--- |
| **Frontend Framework** | Ionic React (`@ionic/react` v9) | Struktur aplikasi mobile hybrid |
| **Bundler & Tooling** | Vite + React 19 | Build tool berkecepatan tinggi |
| **UI Styling** | Bootstrap 5.3 + Bootstrap Icons | Grid responsif, form, kartu, dan ikon modern |
| **Typography & Favicon** | Plus Jakarta Sans & SVG Favicon | Desain modern berkarakter budaya Jawa |
| **Backend Framework** | Laravel 12 (PHP 8.2) | Arsitektur RESTful API |
| **Autentikasi API** | Laravel Sanctum | Bearer token authentication |
| **Database Server** | MySQL (via XAMPP) | Penyimpanan data relasional (`db_kamus_slang`) |

---

## 3. RANGKUMAN DISKUSI & TAHAPAN PENGERJAAN

### Tahap 1: Pembuatan Halaman Utama & Komponen
- **Permintaan Pengguna**: Membuat tugas dengan 3 halaman utama (Login, Dashboard, Profile), Top Bar dan Bottom Bar lengkap dengan ikon, bertema Kamus Slang Bahasa Jawa, menggunakan Bootstrap, Favicon, dan desain responsif.
- **Penyelesaian**:
  1. Membuat favicon kustom bertema gunungan Jawa di `public/favicon.svg`.
  2. Memasang paket `bootstrap` dan `bootstrap-icons`.
  3. Membangun komponen navigasi:
     - `TopBar.jsx`: Header dengan logo KSBJ, navigasi halaman, tombol status login, dan tombol *+ Usulkan Kata*.
     - `BottomBar.jsx`: Tab navigasi bawah responsif khas aplikasi mobile.
  4. Membangun halaman `Dashboard.jsx`: Meniru tampilan antarmuka referensi dengan kotak pencarian, filter kategori pil, daftar badge kata slang interaktif, pagination dinamis, dan kartu penjelasan detail kata (*WordCardDetail.jsx*).
  5. Membangun modal `UsulkanKataModal.jsx` untuk pengajuan kosakata baru.
  6. Membangun halaman `Login.jsx` dan `Profile.jsx`.

### Tahap 2: Penyempurnaan Halaman Dashboard
- **Permintaan Pengguna**: Mengonfirmasi keberadaan dan wujud dari Dashboard.
- **Penyelesaian**:
  1. Menambahkan label dan ikon eksplisit **Dashboard** (`bi-speedometer2`) pada Top Bar dan Bottom Bar.
  2. Menambahkan **Kartu Metrik & Statistik Ringkasan**: Total kosakata terdaftar, total likes/apresiasi, kontributor aktif, dan kata yang sedang trending.
  3. Menyediakan tombol **View Switcher (Pengalih Tampilan)**:
     - *Mode Tampilan Kamus*: Tampilan publik sesuai tangkapan layar referensi.
     - *Mode Panel Statistik*: Peringkat 5 kata terpopuler, persentase sebaran dialek pulau Jawa, dan tabel manajemen kosakata.

### Tahap 3: Sistem Autentikasi & Proteksi Rute (Wajib Login)
- **Permintaan Pengguna**: Membuat alur di mana aplikasi mewajibkan pengguna login terlebih dahulu saat pertama kali dibuka, dan tidak bisa melihat/preview dashboard sebelum login.
- **Penyelesaian**:
  1. Mengubah inisialisasi user di `SlangContext.jsx` menjadi `null` secara default.
  2. Membuat komponen Route Guard `ProtectedRoute.jsx` yang membungkus rute `/`, `/dashboard`, dan `/profile`.
  3. Menerapkan pengalihan otomatis (*auto-redirect*) ke `/login` jika mencoba membuka dashboard tanpa sesi login.
  4. Mengunci tombol Dashboard dan Profil di Top Bar & Bottom Bar dengan ikon gembok (`bi-lock-fill`) jika belum login.
  5. Menambahkan banner informasi wajib login pada halaman `Login.jsx`.
  6. Mengarahkan pengguna langsung ke Dashboard begitu login berhasil.

### Tahap 4: Konsultasi & Rekomendasi Backend API
- **Permintaan Pengguna**: Meminta saran backend API terbaik (apakah Python, Laravel, atau opsi lain).
- **Hasil Analisis & Rekomendasi**:
  1. **Laravel (PHP)** direkomendasikan sebagai pilihan nomor satu untuk konteks tugas kuliah Semester 5 karena menjadi standar kurikulum di kampus Indonesia, memiliki Laravel Sanctum bawaan, dan integrasi mudah dengan XAMPP MySQL.
  2. **Node.js (Express)** direkomendasikan jika ingin keseragaman bahasa (Fullstack JavaScript/TypeScript).
  3. **Python (FastAPI)** direkomendasikan jika membutuhkan dokumentasi otomatis Swagger UI atau fitur AI/NLP.
- Pengguna memutuskan untuk memilih **Laravel API**.

### Tahap 5: Implementasi Backend Laravel API & Integrasi MySQL
- **Permintaan Pengguna**: Mengimplementasikan API Laravel ke dalam proyek melalui 4 langkah terstruktur.
- **Penyelesaian**:
  - **Langkah 1 (CORS)**: Mengonfigurasi `backend-ksbj/config/cors.php` dengan `allowed_origins => ['*']` dan path `api/*`.
  - **Langkah 2 (Rute API & Database)**:
    - Menghubungkan `.env` ke database MySQL XAMPP `db_kamus_slang`.
    - Menjalankan migrasi tabel `users`, `slang_words`, dan `personal_access_tokens`.
    - Membuat Controller `AuthController` dan `SlangWordController`.
    - Mendaftarkan rute API di `backend-ksbj/routes/api.php`.
    - Mengisi database melalui seeder otomatis dengan akun demo (*Mas Joko* & *Mbak Siti*) serta kosakata awal.
  - **Langkah 3 (API Helper Ionic)**: Membuat `src/services/api.js` untuk mengelola HTTP Request Fetch, token Bearer Sanctum, dan pemanggilan endpoint.
  - **Langkah 4 (Integrasi SlangContext)**: Mengganti mock data di `SlangContext.jsx` dan `Login.jsx` sehingga autentikasi, penarikan data kata, dan pengusulan kata baru langsung tersinkronisasi dua arah ke database MySQL XAMPP.

---

## 4. STRUKTUR FOLDER & FILE PROYEK

```text
📁 SMT 5 / Mauriz / MF /
│
├── 📁 backend-ksbj/                      <-- BACKEND LARAVEL 12 API
│   ├── 📁 app/
│   │   ├── 📁 Http/Controllers/Api/
│   │   │   ├── AuthController.php        <-- Login, Register, Profile, Logout
│   │   │   ├── SlangWordController.php   <-- CRUD & Like Kosakata
│   │   │   └── KamusController.php       <-- API publik read-only (.json)
│   │   ├── 📁 Console/Commands/
│   │   │   └── ExportJson.php            <-- php artisan kamus:export
│   │   └── 📁 Models/
│   │       ├── User.php                  <-- Model User + HasApiTokens
│   │       └── SlangWord.php             <-- Model Kosakata Slang
│   ├── 📁 config/
│   │   └── cors.php                      <-- Konfigurasi CORS (Origin Frontend)
│   ├── 📁 database/
│   │   ├── 📁 migrations/               <-- Skema tabel users, slang_words, tokens
│   │   └── 📁 seeders/
│   │       └── DatabaseSeeder.php        <-- Data awal pengguna & kosakata
│   ├── 📁 routes/
│   │   └── api.php                       <-- Endpoint REST API
│   └── .env                              <-- Konfigurasi DB MySQL XAMPP
│
├── 📁 ksbj-api/                          <-- API STATIS (GitHub Pages)
│   └── 📁 api/                           <-- dialek.json, kategori.json, kata/, dst.
│
└── 📁 myApp/                             <-- FRONTEND IONIC REACT
    ├── 📁 public/
    │   └── favicon.svg                   <-- Favicon KSBJ bertema budaya Jawa
    ├── 📁 src/
    │   ├── 📁 components/
    │   │   ├── TopBar.jsx                <-- Navbar Atas (Desktop & Mobile)
    │   │   ├── BottomBar.jsx             <-- Navigasi Bawah Berikon
    │   │   ├── WordCardDetail.jsx        <-- Kartu Detail Kosakata & Aksi
    │   │   ├── UsulkanKataModal.jsx      <-- Dialog Modal Pengusulan Kata
    │   │   ├── ProtectedRoute.jsx        <-- Route Guard (Wajib Login)
    │   │   └── ToastAlert.jsx            <-- Floating Notification
    │   ├── 📁 context/
    │   │   └── SlangContext.jsx          <-- State Management & Sinkronisasi API
    │   ├── 📁 data/
    │   │   └── slangData.js              <-- Dataset Kosakata & Cadangan Offline
    │   ├── 📁 pages/
    │   │   ├── Dashboard.jsx             <-- Halaman Utama (Kamus & Analisis)
    │   │   ├── Login.jsx                 <-- Halaman Masuk & Daftar Akun
    │   │   ├── Profile.jsx               <-- Profil Kontributor & Favorit
    │   │   └── NotFound.jsx              <-- Halaman 404
    │   ├── 📁 services/
    │   │   └── api.js                    <-- Helper Komunikasi ke Laravel API
    │   ├── 📁 theme/
    │   │   ├── custom.css                <-- Kustomisasi Tampilan & Responsivitas
    │   │   └── variables.css             <-- Variabel Warna Tema
    │   ├── App.jsx                       <-- Pengaturan Rute & Provider
    │   └── main.tsx                      <-- Entry Point Aplikasi
    ├── index.html                        <-- HTML Template + Font
    └── package.json                      <-- Dependensi (Ionic, Bootstrap, React)
```

---

## 5. SPESIFIKASI ENDPOINT API LARAVEL
Base URL: `http://127.0.0.1:8000/api`

| Method | Endpoint | Akses | Deskripsi |
| :--- | :--- | :--- | :--- |
| `POST` | `/login` | Publik | Validasi username/password, mengembalikan token Sanctum & profil user |
| `POST` | `/register` | Publik | Mendaftarkan kontributor baru ke database MySQL |
| `GET` | `/words` | Publik | Menampilkan daftar kata (mendukung query `?search=...&category=...`) |
| `GET` | `/words/{id}` | Publik | Menampilkan rincian detail 1 kata berdasarkan slug/ID |
| `POST` | `/words/{id}/like` | Publik | Menambahkan 1 like apresiasi pada kata terkait |
| `POST` | `/words` | **Terproteksi** | Mengusulkan kata slang baru ke database |
| `GET` | `/user` | **Terproteksi** | Mengambil profil user yang sedang login |
| `POST` | `/logout` | **Terproteksi** | Menghapus token sesi aktif di server |

*Catatan: Endpoint terproteksi membutuhkan HTTP Header `Authorization: Bearer <token>`.*

---

### API Publik Statis (GitHub Pages)
Base URL: `https://maurizzff.github.io/ksbj-api/api` (read-only, tanpa login).
Endpoint: `/dialek.json`, `/kategori.json`, `/dialek/{kode}.json`, `/kategori/{kode}.json`, `/kata/{slug}.json`.
Daftar kata di frontend dibaca dari API ini (`services/api.js`); login, register, usul kata, dan like tetap ke Laravel dan fallback offline bila server mati.

---

## 6. PANDUAN MENJALANKAN PROYEK (RUNNING GUIDE)

### Persiapan Awal
Pastikan modul **Apache** dan **MySQL** pada aplikasi **XAMPP Control Panel** sudah dalam status **Running (Hijau)**.

### Langkah 1: Jalankan Backend Laravel (Terminal 1)
Buka terminal baru di folder backend:
```bash
cd "d:\SMT 5\Mauriz\MF\Kamus\backend-ksbj"
php artisan serve
```
Output terminal akan menampilkan:
`Server running on [http://127.0.0.1:8000]`

### Langkah 2: Jalankan Frontend Ionic (Terminal 2)
Buka terminal kedua di folder frontend:
```bash
cd "d:\SMT 5\Mauriz\MF\Kamus\myApp"
npm run dev
```
Output terminal akan menampilkan alamat browser (biasanya `http://localhost:5173`).

---

## 7. AKUN UJI COBA (DEMO CREDENTIALS)

Untuk mempermudah presentasi atau evaluasi tugas, aplikasi telah dilengkapi tombol **1-Klik Akses Cepat (Demo)** pada halaman login:

| Peran | Username | Password | Wilayah & Keterangan |
| :--- | :--- | :--- | :--- |
| **Kontributor Senior** | `joko_boso` | `password123` | Mas Joko (Surakarta & Surabaya, Sultan Slang) |
| **Kontributor Arekan** | `siti_arekan` | `password123` | Mbak Siti (Surabaya, Penggiat Slang Arekan) |

---
*Dokumentasi ini dibuat otomatis sebagai rangkuman pengerjaan proyek Kamus Slang Bahasa Jawa (KSBJ).*
