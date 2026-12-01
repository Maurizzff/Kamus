/**
 * ==============================================================================
 * FILE: TopBar.jsx (Komponen Navigasi Bar Bagian Atas / Header)
 * ==============================================================================
 * 1. INI BUAT APA:
 *    Sebagai navigasi bagian atas (Navbar) aplikasi KSBJ yang selalu melayang
 *    (sticky) di layar desktop maupun mobile.
 * 
 * 2. FUNGSINYA APA:
 *    - Menampilkan Logo dan Brand KSBJ (Kamus Slang Jawa).
 *    - Menyediakan tombol navigasi menu:
 *      * Dashboard (dengan indikator gembok bila belum login)
 *      * Kontributor & Profil
 *      * Tombol Status Login / Avatar User
 *      * Tombol CTA "+ Usulkan Kata"
 *    - Memproteksi klik pada fitur sensitif: jika belum login, otomatis dicegat
 *      dengan pesan peringatan dan diarahkan ke rute `/login`.
 * 
 * 3. AMBILNYA DARI MANA:
 *    - React: Library 'react'
 *    - Link, useLocation, useNavigate: Paket 'react-router-dom'
 *    - useSlang: Custom hook dari '../context/SlangContext'
 * ==============================================================================
 */

// AMBIL DARI: Library React ('react')
// BUAT APA & FUNGSINYA: Library inti pembuatan UI komponen
import React from "react";

// AMBIL DARI: node_modules 'react-router-dom'
// BUAT APA & FUNGSINYA:
//   - Link: Navigasi antar rute tanpa reload halaman
//   - useLocation: Mengetahui path URL browser yang sedang aktif
//   - useNavigate: Berpindah rute secara terprogram lewat kode JavaScript
import { Link, useLocation, useNavigate } from "react-router-dom";

// AMBIL DARI: File '../context/SlangContext'
// BUAT APA & FUNGSINYA: Mengambil data pengguna login, modal usul kata, dan pemanggil notifikasi
import { useSlang } from "../context/SlangContext";

const TopBar = () => {
  // INI BUAT APA: Mengambil state dan fungsi global dari Context
  // FUNGSINYA APA: Mengetahui siapa user yang login, membuka modal, menampilkan pesan notifikasi, dan hitung inisial
  // AMBILNYA DARI MANA: useSlang() hook
  const { user, setIsSuggestModalOpen, showToast, getInitials } = useSlang();

  // INI BUAT APA: Mengambil objek lokasi URL saat ini
  // FUNGSINYA APA: Untuk menandai menu navigasi mana yang sedang aktif (active state highlight)
  // AMBILNYA DARI MANA: Hook useLocation() dari react-router-dom
  const location = useLocation();

  // INI BUAT APA: Fungsi redirect programatik
  // FUNGSINYA APA: Mengarahkan browser ke halaman tujuan (misal navigate('/login'))
  // AMBILNYA DARI MANA: Hook useNavigate() dari react-router-dom
  const navigate = useNavigate();

  // INI BUAT APA: Helper pengecekan rute aktif
  // FUNGSINYA APA: Mengembalikan true jika URL browser sama persis dengan target path
  // AMBILNYA DARI MANA: Membandingkan location.pathname
  const isActive = (path) => location.pathname === path;

  /**
   * INI BUAT APA: Pengecekan autentikasi saat tombol menu diklik
   * FUNGSINYA APA: Jika user belum login, batalkan navigasi, munculkan toast peringatan, dan arahkan ke /login
   * AMBILNYA DARI MANA: Parameter targetPath (rute tujuan) dan featureName (nama fitur yang dicegat)
   */
  const handleRequireAuth = (targetPath, featureName) => {
    if (!user) {
      showToast(`Sampeyan kudu login dhisik kanggo mbukak ${featureName}!`);
      navigate("/login");
    } else {
      navigate(targetPath);
    }
  };

  /**
   * INI BUAT APA: Handler klik tombol "+ Usulkan Kata"
   * FUNGSINYA APA: Memastikan user sudah login sebelum membuka modal formulir usulan kosakata
   * AMBILNYA DARI MANA: Memeriksa state user dari SlangContext
   */
  const handleSuggestClick = () => {
    if (!user) {
      showToast("Sampeyan kudu login dhisik kanggo ngusulake kata anyar!");
      navigate("/login");
    } else {
      setIsSuggestModalOpen(true);
    }
  };

  return (
    <header className="ksbj-topbar py-3 shadow-sm">
      <div className="container-xl d-flex align-items-center justify-content-between">
        {/* BRAND / LOGO KSBJ */}
        {/* FUNGSINYA: Mengarahkan ke /dashboard jika sudah login, atau ke /login jika belum */}
        <Link to={user ? "/dashboard" : "/login"} className="ksbj-brand">
          <span className="ksbj-brand-badge">KSBJ</span>
          <span className="fw-bold tracking-tight">Kamus Slang Jawa</span>
        </Link>

      </div>
    </header>
  );
};

export default TopBar;
