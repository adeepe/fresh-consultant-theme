# Fresh Consultant Theme — Custom WordPress Theme

Custom WordPress theme murni (**PHP + Vanilla CSS + Vanilla JS**, tanpa plugin tambahan maupun build step) yang dirancang untuk **PT Fresh Galang Mandiri (Fresh Consultant)** berdasarkan 3 desain referensi (`assets/images/Design1.1.png`, `Design1.2.png`, `Design1.3.png`).

---

## Ringkasan Halaman & Fitur Utama

### 1. Halaman Program Pelatihan (`front-page.php`, `archive-pelatihan.php`, `taxonomy.php`)
*Referensi: `assets/images/Design1.1.png`*
- **Transparent Overlay Header** yang bertransisi menjadi solid frosted navy saat di-scroll + modal pencarian cepat & mobile navigation drawer.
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
    │   ├── archive.css
    │   ├── single.css
    │   └── registration.css
    ├── js/
    │   ├── main.js
    │   ├── archive-filter.js
    │   ├── single-pelatihan.js
    │   └── registration-wizard.js
    └── images/
```

---

## Cara Instalasi & Pengujian di WordPress

1. Clone repository ini ke dalam direktori `wp-content/themes/fresh-consultant-theme/`:
   ```bash
   git clone https://github.com/adeepe/fresh-consultant-theme.git
   ```
2. Masuk ke **WP Admin → Appearance → Themes**, lalu klik **Activate** pada **Fresh Consultant Theme**.
3. Tema akan otomatis menjalankan seeder untuk membuat taksonomi, 31 program pelatihan contoh, dan halaman `/pendaftaran-pelatihan/`.
4. *(Opsional)* Buka **WP Admin → Settings → Permalinks** lalu klik **Save Changes** (atau buka **Pelatihan → Data Demo → Sinkronkan Data Demo & Flush Permalinks**) agar seluruh slug `/pelatihan/...` dan `/pendaftaran-pelatihan/` aktif.
5. Cek hasil pengiriman form di **WP Admin → Pendaftaran**.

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
  - Memperbaiki header deklarasi XML pada `assets/images/logo_color.svg` (`UTF-16` → `UTF-8`) agar logo ter-render konsisten di Safari dan Firefox.
  - Menyesuaikan offset sticky header & anchor tabs untuk `.admin-bar` pada breakpoint desktop, tablet, dan mobile (`<= 920px`, `<= 782px`, `<= 600px`).
  - Memperbaiki inisialisasi state pagination dari query URL (`page_sert`/`page_non`), menambahkan listener clear search, serta menampilkan badge jumlah program per section.
  - Menambahkan kompatibilitas CSS untuk WordPress Custom Menu (`.menu-item-has-children` / `.sub-menu`), skip-to-content link aksesibilitas, validasi server-side `metode` pada wizard Langkah 3, serta auto `flush_rewrite_rules()` saat first-boot seeder.
  - Menghubungkan tombol CTA halaman Detail Pelatihan langsung ke halaman Pendaftaran dengan parameter `?pelatihan=` untuk pre-fill otomatis dan menyimpan seluruh pendaftaran ke CPT `pendaftaran` di WP Admin.
