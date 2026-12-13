# Anime & Waifu Vault

Aplikasi web pribadi berbasis **PWA (Progressive Web App)** untuk mencatat, mengelola, dan memantau daftar tontonan **Anime** serta koleksi **Waifu / Karakter Favorit** dalam satu tempat yang responsif di desktop maupun HP.

## Kegunaan & Fitur Utama

- **Dashboard Ringkas & Statistik Koleksi**
  - Menampilkan total anime, anime selesai (`Completed`), sedang ditonton (`Watching`), total episode ditonton, jumlah waifu, serta **Top Genre** dengan grafik interaktif.
  - Menampilkan daftar **Waifu Favorit**, **Anime Favorit** (mendukung pengurutan otomatis maupun drag-and-drop manual), dan **Anime Terbaru**.
- **Katalog Anime**
  - Pencarian judul otomatis lewat integrasi **Jikan API (MyAnimeList)** & fallback **AniList GraphQL** (judul, total episode, genre, poster, dan daftar karakter).
  - Filter berdasarkan **Urutan**, **Status** (`Watching`, `Completed`, `Plan to Watch`, `On Hold`, `Dropped`), dan multi-pilih **Genre**, serta tombol hapus cepat (`✕`) di kolom pencarian.
  - Tampilan detail anime lengkap dengan progress bar episode dan strip daftar karakter yang terhubung langsung ke daftar Waifu.
- **Galeri Waifu**
  - Tampilan mode **Grid** dan **List** dengan pencarian karakter, filter asal anime (mengelompokkan seri/season yang sama), serta galeri gambar tambahan (`waifu_gallery`).
  - Sinkronisasi otomatis potret dan asal seri karakter dengan tetap menjaga foto/fanart custom yang diunggah sendiri.
- **Sinkronisasi Lintas Perangkat & Backup**
  - Fitur **Sinkron Beberapa** & **Full Sinkron** dengan estimasi waktu selesai, auto-retry aman, dan penyimpanan riwayat sinkron di database agar progres di Laptop dan HP saling terhubung.
  - **Export** ke format **MyAnimeList / AniList (`.xml`)** dan backup **`.json`**, serta **Import** dari `.xml`, `.json`, dan `.csv`.
- **Tampilan & Keamanan**
  - 3 pilihan tema (**Default**, **Light**, **Dark**), mode performa (**Full Build** & **Lightweight**), serta kustomisasi gambar halaman login.
  - Sistem autentikasi akun dengan dukungan login biometrik (**WebAuthn / Passkey**).

## Teknologi yang Digunakan

- **Frontend:** HTML5, Tailwind CSS, Vanilla JavaScript, Cropper.js, SortableJS, Service Worker (PWA)
- **Backend:** PHP 8+ (PDO)
- **Database:** MySQL / MariaDB
- **API Eksternal:** Jikan API v4 & AniList GraphQL

## Catatan Keamanan

File sensitif seperti dump database (`*.sql`), file environment (`.env`), serta folder unggahan pengguna (`htdocs/uploads/`) dikecualikan melalui `.gitignore` agar tidak ikut terunggah ke repositori publik.
