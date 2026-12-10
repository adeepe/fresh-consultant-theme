# Fresh Consultant Theme — Custom WordPress Theme

Custom WordPress theme murni (**PHP + Vanilla CSS + Vanilla JS**, tanpa plugin tambahan maupun build step) yang dirancang untuk **PT Fresh Galang Mandiri (Fresh Consultant)** berdasarkan 3 desain referensi (`assets/images/Design1.1.png`, `Design1.2.png`, `Design1.3.png`).

---

## Ringkasan Halaman & Fitur Utama

### 1. Halaman Program Pelatihan (`front-page.php`, `archive-pelatihan.php`, `taxonomy.php`)
*Referensi: `assets/images/Design1.1.png`*
- **Unified Sticky Liquid Glass Header** dengan logo berwarna (`logo_color.svg`), indikator tab aktif tunggal, modal pencarian cepat, dan mobile navigation drawer.
- **Hero Banner** dengan aksen garis vertikal biru dan gradien overlay agar teks kontras.
- **Live Search & 5 Filter Dropdown** (`Kategori`, `Metode`, `Sertifikasi`, `Lokasi`, `Urutkan`) berbasis **WordPress AJAX** (`fc_filter_pelatihan`) dengan sinkronisasi URL query parameter (`history.replaceState`) dan progressive fallback non-JS.
- **Dual Catalog Section**:
  - **Sertifikasi** (background putih, grid 3 kolom, 12 kartu/halaman)
  - **Non Sertifikasi** (background biru lembut `#EEF4FC` dengan watermark kurva dekoratif, grid 3 kolom, 12 kartu/halaman)
- **Pagination Independen** di masing-masing section (`< 1 2 ... >`) serta state kosong & tombol *Reset Filter*.

### 2. Halaman Detail Pelatihan (`single-pelatihan.php`)
*Referensi: `assets/images/Design1.2.png`*
- **Solid Light Header** dengan logo berwarna (`logo_color.svg`).
- **Hero Detail** dengan highlight badge sertifikasi dinamis, tombol CTA yang terhubung langsung ke form bertahap (dengan auto-prefill judul pelatihan), serta frame foto dengan dekorasi dot-grid & aksen biru.
- **Info Strip** (`Tanggal`, `Metode`, `Kota`) dan **Sticky Anchor Tabs** (`Overview`, `Kurikulum`, `Persyaratan`, `Fasilitas`, `Training Method`, `Jadwal`) lengkap dengan **IntersectionObserver scroll-spy**.
- **Accordion Kurikulum** (`Kelompok Dasar`, `Kelompok Inti`, `Kelompok Penunjang`), daftar checklist persyaratan/fasilitas/metode, serta tabel jadwal tersedia.
- **Sticky Sidebar Quick Registration Form** dengan validasi client & server serta pengiriman AJAX yang otomatis tersimpan ke WP Admin (`Pendaftaran`).
- **Related Pelatihan** (`Pelatihan yang Mungkin Anda Butuhkan`) berbasis `WP_Query` sesuai kategori.

### 3. Halaman Pendaftaran Pelatihan Multi-Step (`page-pendaftaran.php`)
*Referensi: `assets/images/Design1.3.png`*
- **Split-Card Layout** dengan panel visual navy di sisi kiri dan formulir bertahap 3 langkah di sisi kanan.
- **Progress Bar 3 Segmen** (indikator hijau aktif & selesai) + label langkah dinamis:
  1. **Langkah 1 — Kebutuhan Pelatihan**: `Judul Pelatihan` (dengan autocomplete `datalist` dari seluruh CPT `pelatihan` & pre-fill via `?pelatihan=`), `Jumlah Peserta`, `Nama Perusahaan *`.
  2. **Langkah 2 — Data Kontak & PIC**: `Nama Lengkap *`, `Jabatan / Divisi`, `Email *`, `No. HP / WhatsApp *`.
  3. **Langkah 3 — Detail Pelaksanaan & Konfirmasi**: `Metode Pelatihan *`, `Rencana Lokasi`, `Rencana Tanggal`, `Catatan Tambahan`, serta **Ringkasan Pendaftaran** live sebelum kirim.
- **Success Confirmation State** menampilkan kode referensi registrasi unik (`FC-YYYY-XXXX`).

### 4. Nilai Tambah — Animasi, Transisi, Validasi Real-Time & Notifikasi (`assets/css/animations.css`)
- **Floating Toast Notification System** (`window.fcToast`): notifikasi melayang dengan ikon status **Sukses** (hijau), **Gagal/Validasi** (merah), dan **Info** (biru), lengkap dengan progress bar auto-dismiss dan tombol tutup manual.
- **Validasi Formulir Real-Time & Micro-Feedback**: validasi otomatis saat `blur`/`input` (format email, nomor HP 9–15 digit, field wajib), highlight border hijau `.is-valid` saat valid, efek horizontal **shake** `.is-shaking` pada kolom error, serta auto-focus ke field error pertama.
- **Animasi Masuk & Scroll-Reveal**: hero entrance animation, *IntersectionObserver* scroll-reveal, stagger animasi kartu pelatihan, sweep loading bar saat AJAX filter bekerja, serta dukungan penuh `@media (prefers-reduced-motion: reduce)`.
- **Transisi UI Halus**: transisi buka/tutup accordion kurikulum berbasis `CSS Grid` (`grid-template-rows: 0fr → 1fr`), transisi geser kanan/kiri antar-langkah wizard, animasi *stroke-draw* ikon centang sukses, **Reading Progress Bar** di halaman detail, dan tombol melayang **Back to Top**.
- **Sentuhan Liquid Glass Modern (`assets/css/glass.css`)**: lapisan frosted translucency (`backdrop-filter: blur() saturate()`), highlight specular tipis pada sisi atas, serta border kaca halus pada sticky header, dropdown, sticky tabs, kartu di section berlatar tint, badge `Online/Offline`, modal, toast notifikasi, dan tombol Back-to-Top tanpa mengubah fungsi maupun struktur desain.

### 5. Halaman Navigasi Lengkap (Zero Dead Links)
- **Tentang Kami (`/tentang-kami/`, `page-tentang-kami.php`)**: Profil perusahaan PT Fresh Galang Mandiri, statistik dampak, Visi & Misi, 4 keunggulan layanan, legalitas & akreditasi (ALPK3, ISO 9001:2015, ISO 45001:2018), serta CTA ke program pelatihan.
- **Artikel (`/artikel/`, `page-artikel.php`)**: 6 artikel wawasan K3/regulasi/ISO lengkap dengan filter kategori interaktif dan **Article Reader Modal** sehingga setiap artikel dapat dibaca utuh.
- **Aktivitas (`/aktivitas/`, `page-aktivitas.php`)**: 6 dokumentasi pelatihan praktik lapangan, in-house training, dan seminar ISO lengkap dengan filter jenis aktivitas dan **Lightbox Modal**.
- Seluruh halaman dibuat otomatis oleh auto-seeder (`inc/seeder.php`) dan terhubung penuh di navbar maupun footer.

---

## Arsitektur Native WordPress (Zero Plugin Dependency)

| Komponen | Implementasi | Lokasi |
| --- | --- | --- |
| **Custom Post Types** | `pelatihan` (katalog publik) & `pendaftaran` (inbox admin form) | `inc/custom-post-types.php` |
| **Taxonomies** | `kategori_pelatihan`, `metode_pelatihan`, `jenis_sertifikasi`, `lokasi_pelatihan` | `inc/custom-post-types.php` |
| **Custom Meta Boxes** | Input jadwal, tanggal sorting, highlight sertifikat, kurikulum accordion (`## Kelompok` / `- Item`), persyaratan, fasilitas, metode, tabel jadwal + tabel detail & kolom admin `pendaftaran` | `inc/meta-boxes.php` |
| **AJAX Handlers** | `fc_filter_pelatihan` & `fc_submit_registration` dengan verifikasi WordPress Nonce & sanitasi penuh | `inc/ajax-handlers.php` |
| **Auto-Seeder** | Otomatis membuat 4 taksonomi, 31 contoh program (16 Sertifikasi & 15 Non Sertifikasi), serta halaman `Pendaftaran Pelatihan` saat aktivasi tema | `inc/seeder.php` |

---

## Struktur Direktori

```text
fresh-consultant-theme/
├── style.css
├── screenshot.png
├── functions.php
├── header.php
├── footer.php
├── front-page.php
├── archive-pelatihan.php
├── taxonomy.php
├── single-pelatihan.php
├── page-pendaftaran.php
├── page-tentang-kami.php
├── page-artikel.php
├── page-aktivitas.php
├── page.php
├── index.php
├── 404.php
├── inc/
│   ├── helpers.php
│   ├── custom-post-types.php
│   ├── meta-boxes.php
│   ├── ajax-handlers.php
│   └── seeder.php
├── template-parts/
│   ├── card-pelatihan.php
│   ├── archive-section.php
│   └── site-search-modal.php
└── assets/
    ├── css/
    │   ├── tokens.css
    │   ├── layout.css
    │   ├── animations.css
    │   ├── glass.css
    │   ├── archive.css
    │   ├── single.css
    │   ├── registration.css
    │   └── pages.css
    ├── js/
    │   ├── main.js
    │   ├── archive-filter.js
    │   ├── single-pelatihan.js
    │   ├── registration-wizard.js
    │   └── pages.js
    └── images/
```

---

## Cara Instalasi & Panduan Pengujian (Untuk Tim Reviewer)

### Prasyarat Lingkungan
- **WordPress**: versi `6.0+` (LocalWP, Laragon, XAMPP, MAMP, atau Docker)
- **PHP**: versi `8.0+`
- **Plugin tambahan**: **Tidak diperlukan** (100% native WordPress)
- **Build step (`npm`/`composer`)**: **Tidak diperlukan** (langsung siap aktif)

### Langkah Instalasi Step-by-Step

1. **Masuk ke direktori tema WordPress** di instalasi lokal Anda:
   ```bash
   cd /path/to/wordpress/wp-content/themes/
   ```
2. **Clone repository ini**:
   ```bash
   git clone https://github.com/adeepe/fresh-consultant-theme.git
   ```
3. **Aktifkan tema di WP Admin**:
   - Buka `WP Admin → Appearance → Themes` (Tampilan → Tema).
   - Pilih **Fresh Consultant Theme**, lalu klik **Activate**.
   - Saat diaktifkan, auto-seeder otomatis membuat **4 taksonomi**, **31 program pelatihan contoh** (16 Sertifikasi & 15 Non Sertifikasi), dan halaman **Pendaftaran Pelatihan** (`/pendaftaran-pelatihan/`).
4. **Pastikan struktur Permalink menggunakan Post Name**:
   - Buka `WP Admin → Settings → Permalinks`.
   - Pilih **Post name** (`/%postname%/`), lalu klik **Save Changes** agar URL `/pelatihan/...` dan `/pendaftaran-pelatihan/` aktif tanpa error 404.
5. *(Opsional)* Jika data demo perlu disinkronkan ulang kapan saja, buka `WP Admin → Pelatihan → Data Demo` lalu klik **Sinkronkan Data Demo & Flush Permalinks**.

### Checklist Skenario Pengujian untuk Reviewer

1. **Halaman Program Pelatihan — `/` atau `/pelatihan/` (Design 1.1)**
   - Coba cari kata kunci (misal `K3` atau `ISO`) lalu klik **Cari Pelatihan**, dan coba tombol clear (`x`) pada kolom pencarian.
   - Uji seluruh 5 dropdown filter (`Kategori`, `Metode`, `Sertifikasi`, `Lokasi`, `Urutkan`) — grid & jumlah program (`X Program`) akan diperbarui secara AJAX beserta URL query parameter.
   - Uji pagination independen (`< 1 2 >`) di section **Sertifikasi** maupun **Non Sertifikasi**, lalu klik **Reset Filter**.
   - Klik ikon kaca pembesar di navbar untuk menguji modal pencarian cepat, dan uji tampilan responsif di viewport mobile (`375px` / `768px`).
2. **Halaman Detail Pelatihan — klik kartu pertama `TKBT Tingkat 2` (Design 1.2)**
   - Uji klik tab navigasi sticky (`Overview`, `Kurikulum`, `Persyaratan`, `Fasilitas`, `Training Method`, `Jadwal`) dan perhatikan scroll-spy otomatis saat halaman di-scroll.
   - Uji buka/tutup accordion pada bagian **Modul yang Dipelajari**.
   - Uji validasi form sidebar kanan (submit kosong → muncul error per kolom), lalu isi data valid dan kirim → muncul pesan sukses dengan kode referensi `FC-YYYY-XXXX`.
3. **Halaman Pendaftaran Multi-Step — `/pendaftaran-pelatihan/` (Design 1.3)**
   - Klik tombol **Daftar Pelatihan Sekarang** dari halaman detail (atau **Hubungi Kami** di header) — jika berasal dari halaman detail, kolom **Judul Pelatihan** otomatis terisi.
   - Uji validasi & navigasi **Langkah 1 → Langkah 2 → Langkah 3**, cek **Ringkasan Pendaftaran** di Langkah 3, lalu kirim hingga muncul layar konfirmasi sukses.
4. **Verifikasi Pengelolaan CMS di WP Admin**
   - **Data Program Pelatihan**: Buka `WP Admin → Pelatihan` dan klik *Edit* pada salah satu item untuk memeriksa **Meta Box Detail Program Pelatihan** (tanggal, highlight sertifikat, format kurikulum accordion, persyaratan, fasilitas, metode, jadwal) dan 4 taksonomi.
   - **Inbox Data Pendaftaran**: Buka `WP Admin → Pendaftaran` untuk melihat seluruh data pendaftaran yang masuk dari form sidebar maupun form bertahap 3 langkah beserta kolom ringkasan & detail lengkapnya.

### Troubleshooting Singkat
- **Halaman `/pelatihan/...` atau `/pendaftaran-pelatihan/` menampilkan 404**: Buka `WP Admin → Settings → Permalinks` → pastikan terpilih **Post name** → klik **Save Changes**.
- **Daftar pelatihan masih kosong**: Buka `WP Admin → Pelatihan → Data Demo` → klik **Sinkronkan Data Demo & Flush Permalinks**.

---

## Transparansi Penggunaan AI & Perbaikan Mandiri

Sesuai ketentuan pengerjaan, berikut rincian penggunaan bantuan AI dan penyesuaian/verifikasi mandiri dalam pengembangan tema ini:

### Bagian yang Dibantu AI
- **Scaffolding struktur tema WordPress modular**: pemisahan file `inc/`, `template-parts/`, CSS berbasis design tokens, dan Vanilla JS tanpa dependency eksternal.
- **Boilerplate registrasi WordPress**: pembuatan CPT (`pelatihan`, `pendaftaran`), 4 taksonomi, meta box dengan parser format kurikulum/jadwal, serta endpoint AJAX beserta proteksi nonce & escaping.
- **Styling & interaksi frontend**: implementasi layout responsif dari 3 desain referensi, scroll-spy tab menggunakan `IntersectionObserver`, accordion kurikulum, serta state machine multi-step wizard.
- **Pembuatan aset pendukung**: generasi foto ilustrasi K3/ISO lokal (`pelatihan-k3-1..3.jpg`) dan SVG badge footer (`badge-alpk3.svg`, `badge-iso-9001.svg`, `badge-iso-45001.svg`).

### Bagian yang Diarahkan, Diperbaiki, dan Diverifikasi Mandiri
- **Keputusan arsitektur & zero-dependency**: menentukan arsitektur native WordPress tanpa ketergantungan plugin pihak ketiga (ACF/Elementor) dan tanpa build tool agar reviewer dapat langsung mengaktifkan tema di instalasi WordPress standar.
- **Perbaikan detail UX & copy dari mockup desain**:
  - Memperbaiki typo pada desain referensi (`"Lengkapi date secara bertahap"` → `"Lengkapi data secara bertahap"`, `"Masukan nama peruhaaan"` → `"Masukkan nama perusahaan"`).
  - Merapikan duplikasi label accordion pada mockup (`"Kelompok Dasar"` yang muncul dua kali → dipisahkan menjadi `"Kelompok Dasar"`, `"Kelompok Inti"`, `"Kelompok Penunjang"`).
  - Merancang alur lengkap **Langkah 2 (Data Kontak & PIC)** dan **Langkah 3 (Preferensi Jadwal & Ringkasan Konfirmasi)** pada wizard pendaftaran karena referensi hanya menampilkan Langkah 1.
  - Mengonversi logo CorelDRAW (`UTF-16`) menjadi versi putih `UTF-8` (`logo_white.svg`) agar tampil tajam di hero gelap & footer.
- **Integrasi alur antar-halaman & pengujian lokal**:
  - **Menyeragamkan header & logo di seluruh halaman**: mengubah seluruh halaman agar konsisten memakai sticky liquid glass header dengan `logo_color.svg` (tidak lagi berganti-ganti putih/berwarna saat pindah tab) serta merapikan indikator tab aktif tunggal dengan garis bawah animasi tanpa layout shift.
  - **Menyeragamkan visual hero di seluruh tab navigasi**: menyelaraskan hero `Tentang Kami`, `Artikel`, dan `Aktivitas` agar identik dengan Beranda (foto latar K3, scrim navy gelap, garis aksen vertikal biru, dan tinggi terkunci seragam `410px`).
  - **Transisi perpindahan tab yang lebih mulus**: menambahkan CSS Cross-Document View Transitions (`@view-transition`), menjaga header tetap stabil saat konten utama cross-fade, dilengkapi top route progress bar dan hover-prefetch.
  - **Penyempurnaan tipografi, tombol, kartu sertifikasi, CTA, & Liquid Glass**: mengganti font utama ke `Inter` agar huruf heading lebih bersih/proporsional, menyederhanakan tombol `Hubungi Kami` & `Cari Pelatihan` menjadi flat-modern yang sejajar presisi (`38px`/`48px`), merapikan badge `Online/Offline`, memindahkan kartu statistik `Tentang Kami` ke strip biru lembut (`fc-stats-strip`) tanpa garis potong, menampilkan logo sertifikasi ALPK3/ISO secara bersih tanpa kotak border berat, serta merancang banner CTA matte deep navy (`#06142E`) dengan garis aksen biru & ring geometris halus.
  - Memperbaiki header deklarasi XML pada `assets/images/logo_color.svg` (`UTF-16` → `UTF-8`) agar logo ter-render konsisten di Safari dan Firefox.
  - Menyesuaikan offset sticky header & anchor tabs untuk `.admin-bar` pada breakpoint desktop, tablet, dan mobile (`<= 920px`, `<= 782px`, `<= 600px`).
  - Memperbaiki inisialisasi state pagination dari query URL (`page_sert`/`page_non`), menambahkan listener clear search, serta menampilkan badge jumlah program per section.
  - Menambahkan kompatibilitas CSS untuk WordPress Custom Menu (`.menu-item-has-children` / `.sub-menu`), skip-to-content link aksesibilitas, validasi server-side `metode` pada wizard Langkah 3, serta auto `flush_rewrite_rules()` saat first-boot seeder.
  - Menghubungkan tombol CTA halaman Detail Pelatihan langsung ke halaman Pendaftaran dengan parameter `?pelatihan=` untuk pre-fill otomatis dan menyimpan seluruh pendaftaran ke CPT `pendaftaran` di WP Admin.
