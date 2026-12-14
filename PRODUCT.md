# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Stack

Laravel (PHP 8.3) dengan server-rendered Blade + Vite/Tailwind CSS dan database MySQL localhost (`root` tanpa password, database `es_muskuloskeletal`). Skema tabel, migrasi, seeder, dan query Eloquent disusun DB-agnostik agar siap dimigrasikan ke mesin database lain (seperti PostgreSQL atau Oracle) di komputer berbeda.

## Users

1. **Pekerja WFH / Pengguna Umum**: Mengisi asesmen gejala dan faktor risiko ergonomi kerja jarak jauh untuk mendapatkan deteksi dini risiko Carpal Tunnel Syndrome (CTS) dan Low Back Pain (LBP) lengkap dengan tingkat keyakinan, rincian perhitungan transparan, dan saran penanganan awal.
2. **Admin / Pakar Kesehatan Kerja**: Mengelola basis pengetahuan sistem pakar (CRUD Gangguan/Hipotesis, Gejala & Faktor Ergonomi, Aturan Produksi IF-THEN beserta bobot MB/MD, serta Riwayat Konsultasi / Kasus Uji).

## Product Purpose

Menyediakan aplikasi web sistem pakar berbasis Laravel untuk deteksi dini gangguan muskuloskeletal (CTS dan LBP) pada pekerja WFH menggunakan metode Certainty Factor (CF), sekaligus menghadirkan antarmuka CRUD yang jelas, ramah pengguna, dan mudah dipahami untuk mengelola seluruh basis pengetahuan dan data konsultasi.

## Positioning

Menggabungkan kalkulasi Certainty Factor yang akurat dan transparan (terverifikasi terhadap perhitungan manual Excel kasus uji 1 & 2) dengan antarmuka klinis-ergonomis yang ramah pengguna awam maupun pengelola data pakar—bukan sekadar form kaku atau tabel admin generik.

## Operating Context

- Aplikasi terbuka langsung tanpa gerbang login wajib agar diagnosa mandiri, tinjauan riwayat, dan pengelolaan data master (CRUD) mudah diuji dan digunakan, dengan pemisahan navigasi yang tegas antara area **Diagnosa Mandiri**, **Riwayat Konsultasi**, dan **Kelola Basis Pengetahuan**.
- Berjalan di lingkungan pengembangan lokal (`php artisan serve` / Laragon / XAMPP) terhubung ke MySQL localhost.

## Capabilities and Constraints

- **Diagnosa Certainty Factor (CF)**:
  - Input profil pekerja WFH + penilaian 14+ gejala/faktor risiko dengan skala keyakinan 6 tingkat (`Tidak` = 0.0, `Tidak Tahu / Ragu` = 0.2, `Sedikit Yakin` = 0.4, `Cukup Yakin` = 0.6, `Yakin` = 0.8, `Sangat Yakin` = 1.0).
  - Perhitungan dinamis mengikuti seluruh rule aktif pada basis pengetahuan: `CF_pakar = MB - MD`, `CF_i = CF_pakar * CF_user`, kombinasi beruntun untuk kasus `+ & +`, `- & -`, dan beda tanda, serta klasifikasi 5 tingkat risiko (`Tidak Terindikasi`, `Risiko Rendah`, `Risiko Sedang`, `Risiko Tinggi`, `Risiko Sangat Tinggi`).
  - Menampilkan detail langkah iterasi CF per gangguan, gangguan dominan vs sekunder, persentase keyakinan, dan saran penanganan awal.
- **CRUD Lengkap & Mudah Dipahami**:
  - **Gangguan (Hipotesis)**: Tambah, lihat, ubah, hapus (kode, nama gangguan, deskripsi klinis, saran penanganan awal).
  - **Gejala & Faktor Risiko**: Tambah, lihat, ubah, hapus (kode, deskripsi gejala, kategori).
  - **Basis Aturan (Rule Base)**: Tambah, lihat, ubah, hapus relasi Gangguan–Gejala dengan nilai `MB` dan `MD` serta perhitungan otomatis `CF_pakar` dan preview kalimat `IF ... THEN ...`.
  - **Konsultasi / Kasus Uji**: Buat diagnosa baru, lihat detail hasil & iterasi CF, edit/perbarui jawaban konsultasi (re-kalkulasi CF otomatis), dan hapus riwayat konsultasi.
- **Portabilitas Basis Data (Batasan Internal)**:
  - Semua tabel menggunakan Laravel Migrations standar (tanpa sintaks atau fungsi SQL spesifik vendor seperti MySQL `ENUM` mentah atau raw `DATE_FORMAT`), relasi foreign key yang jelas, dan data dummy lengkap lewat Laravel Seeders.
  - **Penting**: Informasi mengenai migrasi antar-DBMS (PostgreSQL/Oracle) adalah kebutuhan teknis internal dan **tidak boleh disebutkan di dalam teks atau antarmuka aplikasi**.

## Evidence on Hand

- `Perhitungan_Expert_System_CF_Alim_Pradana.xlsx` (sumber kebenaran basis pengetahuan dan validasi angka):
  - 2 Gangguan: `P01` (Carpal Tunnel Syndrome), `P02` (Low Back Pain)
  - 6 Skala Keyakinan Pengguna (`0` s.d. `1.0`)
  - 5 Rentang Interpretasi Tingkat Risiko (`0%` s.d. `>= 85%`)
  - 14 Gejala & Faktor Ergonomi (`G01`–`G14`)
  - 16 Aturan (`R01`–`R16`) dengan nilai `MB` dan `MD`
  - 2 Kasus Uji terhitung (`Kasus 1` dominan CTS `98.08%` & LBP `68.58%`; `Kasus 2` dominan LBP `99.23%` & CTS `66.86%`), dilengkapi data dummy konsultasi tambahan di seeder.

## Product Principles

1. **Kejelasan untuk Orang Awam, Presisi untuk Pakar**: Bahasa antarmuka menggunakan istilah kesehatan kerja yang mudah dipahami, disertai tooltip/panduan singkat saat mengisi atau mengubah data pakar.
2. **Transparansi Perhitungan**: Setiap hasil diagnosa dapat ditelusuri iterasi CF-nya langkah demi langkah sehingga tidak terasa seperti kotak hitam.
3. **CRUD Aman & Terpadu**: Validasi input yang jelas, konfirmasi sebelum hapus, indikator ketergantungan relasi, serta umpan balik instan.
4. **Portabel secara Struktural**: Skema dan logika data bersih, standar Laravel, siap dijalankan ulang lewat migrasi dan seeder di lingkungan database lain.
