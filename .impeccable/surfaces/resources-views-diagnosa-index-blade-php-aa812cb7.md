---
version: 1
slug: "resources-views-diagnosa-index-blade-php-aa812cb7"
primary_target: "es-laravel/resources/views/diagnosa/index.blade.php"
related_targets: ["es-laravel/resources/views/layouts/app.blade.php"]
---

# Surface Brief: Diagnosa & Basis Pengetahuan Sistem Pakar WFH

- **Scope**: Seluruh aplikasi web Laravel (`es-laravel/resources/views/**`) — ruang kerja Diagnosa Mandiri CF, Riwayat & Detail Konsultasi, serta CRUD Master Gangguan, Gejala, dan Basis Aturan.
- **Visitor Mode**: Operate (pengguna melakukan tugas skrining gejala WFH atau mengelola basis pengetahuan pakar secara cepat, akurat, dan transparan).
- **Audience & Job**: Pekerja WFH yang ingin mengecek risiko CTS & LBP dan memahami penyebabnya; Admin/Pakar K3 yang melakukan CRUD gangguan, gejala, bobot MB/MD aturan, dan meninjau riwayat konsultasi.
- **Constraints**: Terbuka langsung tanpa login wajib; Bahasa Indonesia yang jelas bagi orang awam; koneksi localhost MySQL (`root`, tanpa password, DB `es_muskuloskeletal`); migrasi dan seeder standar DB-agnostik tanpa menyebut PostgreSQL/Oracle di dalam UI.

## Direction contract

THESIS: Ruang kerja diagnostik klinis-ergonomis yang menyatukan penilaian gejala WFH dengan skala kalibrasi Certainty Factor secara berdampingan, menolak tampilan kartu-admin generik yang menyembunyikan logika pakar di balik kotak hitam.

OWN-WORLD: Latar kertas tulang hangat (#FAF8F3) dengan permukaan kerja putih (#FFFFFF) berbatas garis rambut 1px (#E4E0D5), bilah navigasi samping teal bedah gelap (#0F3D3E), aksen utama teal klinis (#0F5C5E), serta semantik warna risiko terstandar (hijau #15803D, amber #B45309, terakota #C2410C, merah saraf #B91C1C). Tipografi Public Sans dengan angka tabular dan JetBrains Mono khusus untuk kode indeks (P01, G01–G14, R01–R16) serta nilai CF.

STORY: Pengunjung memahami posisi risiko CTS vs LBP mereka dalam satu pandangan melalui skala kalibrasi 0.00–1.00, memverifikasi kontribusi tiap gejala lewat jejak iterasi CF berurutan, lalu mengelola data gangguan, gejala, aturan MB/MD, atau riwayat konsultasi lewat alur CRUD terstruktur.

FIRST VIEWPORT: Shell tetap dengan sidebar kiri teal gelap (navigasi Diagnosa Mandiri, Riwayat Konsultasi, serta grup Basis Pengetahuan: Gangguan, Gejala, Basis Aturan) dan area konten utama di kanan. Di atas area kerja diagnosa tampil judul halaman + tombol aksi utama dan panel kalibrasi CF langsung untuk P01 (CTS) dan P02 (LBP) beserta penanda ambang 40%/70%/85%; di bawahnya terbagi daftar penilaian gejala 6-skala dan ringkasan kontribusi aturan CF.

FORM: Candidate 3 of 7 — Atlas Klinik Muskuloskeletal (raised with hairline CF calibration axis, strict P/G/R catalog badges, inline calculation proof, progressive CF step disclosure, and numbered consultation progression). seed:9efbfaa0e0c4ca15

FINISH: unreviewed and undocumented is unfinished; this build ends with the finish review, the verdict, DESIGN.md, and every shipping raster carrying its provenance
