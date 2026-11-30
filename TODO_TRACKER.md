# KinPro v2.0 — Task Tracking & Schedule (Master Checklist)

Target Timeline: 09 Oktober 2026 — 09 Desember 2026 (9 Minggu)  
Status Legend: `[ ]` Pending | `[/]` In Progress | `[x]` Completed | `[!]` Cancelled

---

## Fase 1: Foundation & Setup (Minggu 1: 09 Okt 2026 - 15 Okt 2026)

| ID | Task Item | Target Tanggal | Status | Keterangan / Deliverable |
|----|-----------|----------------|--------|--------------------------|
| F1.1 | Inisialisasi Project Laravel & Git Repo | 09 Okt 2026 | `[x]` | Setup core Laravel 13 & git remote |
| F1.2 | Konfigurasi Database MySQL & `.env` | 10 Okt 2026 | `[x]` | Koneksi database SQLite/MySQL |
| F1.3 | Setup Laravel Breeze Auth & Middleware 2 Role | 11 Okt 2026 | `[x]` | Breeze blade + `EnsureUserRole` middleware (admin/pegawai) |
| F1.4 | Layout Blade + Tailwind CSS | 12 Okt 2026 | `[x]` | Sidebar, Header, Tema Solid Navy/Blue |
| F1.5 | Migrasi Skema Database Master & `users`/`pegawai` | 13 Okt 2026 | `[x]` | Unified `users` & `pegawai` serta master tables (`unit_kerja`, `master_ppk`, `pengajuan_absen`, `reports`, `report_expenses`) |
| F1.6 | Script Migrasi Data Pegawai (3 Sumber) | 14 Okt 2026 | `[x]` | Seeder & Model mapping (`PegawaiSeeder`, `unit_kerja`, `master_ppk`) |
| F1.7 | Verifikasi Auth & Sesi Login | 15 Okt 2026 | `[x]` | Unit/Feature test login & multi-role (27 tests passed) |

---

## Fase 2: Modul Inti KinPro (Minggu 2: 16 Okt 2026 - 23 Okt 2026)

| ID | Task Item | Target Tanggal | Status | Keterangan / Deliverable |
|----|-----------|----------------|--------|--------------------------|
| F2.1 | Dashboard Admin | 16 Okt 2026 | `[x]` | Stat cards, charts predikat, filter periode/tahun/bulan |
| F2.2 | Dashboard Pegawai | 17 Okt 2026 | `[x]` | Ringkasan pribadi, riwayat pengajuan & status kinerja |
| F2.3 | Data Pegawai & Unit Kerja / Master PPK | 18-19 Okt 2026 | `[x]` | CRUD Pegawai, Unit Kerja, Master PPK, flip card FUT |
| F2.4 | Penilaian Kinerja | 20-21 Okt 2026 | `[x]` | 6 aspek, kalkulasi sum/avg, predikat A/B/C/D |
| F2.5 | Modul Izin/Cuti | 22 Okt 2026 | `[x]` | Form pengajuan, kuota 4x/bln, modal kalender, approval |
| F2.6 | Modul Pengaduan | 23 Okt 2026 | `[x]` | Kirim aduan + field `nip`, upload bukti, proses admin |
| F2.7 | Rating Pegawai & Profil | 23 Okt 2026 | `[x]` | Ranking, ulasan rekan kerja, edit profil & password |

---

## Fase 3: Modul Lupa Absen / Don't Forget (Minggu 3: 24 Okt 2026 - 27 Okt 2026)

| ID | Task Item | Target Tanggal | Status | Keterangan / Deliverable |
|----|-----------|----------------|--------|--------------------------|
| F3.1 | Migrasi Tabel & Seeder `pengajuan_absen` | 24 Okt 2026 | `[x]` | Struktur tabel lupa absen |
| F3.2 | Form Pengajuan & Auto-fill Atasan | 25 Okt 2026 | `[x]` | Integrasi Alpine.js & upload bukti |
| F3.3 | Live Preview Naskah Dinas A4 | 26 Okt 2026 | `[x]` | Preview surat realtime |
| F3.4 | Cetak Surat (`window.print`) | 26 Okt 2026 | `[x]` | CSS `@media print` standar A4 |
| F3.5 | Panel Verifikasi & Rekap Bulanan Lupa Absen | 27 Okt 2026 | `[x]` | Approve/reject, rekap bulanan & cetak ulang |

---

## Fase 4: Modul Perjalanan Dinas / Pajokka (Minggu 3-4: 28 Okt 2026 - 04 Nov 2026)

| ID | Task Item | Target Tanggal | Status | Keterangan / Deliverable |
|----|-----------|----------------|--------|--------------------------|
| F4.1 | Migrasi Tabel Pajokka | 28 Okt 2026 | `[x]` | `reports`, `report_schedules`, `report_expenses`, `report_attachments`, `report_revisions` |
| F4.2 | CRUD Master Data Perjalanan Dinas | 29 Okt 2026 | `[x]` | PPK, unit kerja, kop surat |
| F4.3 | Wizard Step Info & OCR Scan | 30 Okt 2026 | `[x]` | EasyOCR, OpenCV CLAHE, client-side compression |
| F4.4 | Wizard Step Pelaksana & Tujuan | 31 Okt 2026 | `[x]` | Multi-select pelaksana & tujuan |
| F4.5 | Wizard Step Jadwal & Biaya | 01 Nov 2026 | `[x]` | Metode bayar KKP/Cash per item |
| F4.6 | Wizard Step Lampiran, Dokumentasi & Submit | 02 Nov 2026 | `[x]` | Upload SPT, tiket, taksi, maks 8 foto |
| F4.7 | Admin Review & Approval Workflow | 03 Nov 2026 | `[x]` | Approve, revision, reject, delete |
| F4.8 | Ekspor Dokumen PDF | 04 Nov 2026 | `[x]` | DomPDF, font Arial, TTD PPK |
| F4.9 | Ekspor Dokumen DOCX | 04 Nov 2026 | `[x]` | PHPWord, kop surat, grid foto |

---

## Fase 5: Polish Awal, Rekap & Security (Minggu 5: 05 Nov 2026 - 09 Nov 2026)

| ID | Task Item | Target Tanggal | Status | Keterangan / Deliverable |
|----|-----------|----------------|--------|--------------------------|
| F5.1 | Rekap & Statistik Gabungan | 05 Nov 2026 | `[x]` | Rekap lintas modul, export CSV, summary cards |
| F5.2 | Activity Logging & Audit Trail | 06 Nov 2026 | `[x]` | `ActivityLog` model, migration, login/logout & export audit |
| F5.3 | Security Hardening | 07 Nov 2026 | `[x]` | `SecurityHeaders` middleware, CSRF, rate limit, mime validation |
| F5.4 | Unit & Feature Testing Awal | 07-08 Nov 2026 | `[x]` | 46 tests passing (135 assertions) |
| F5.5 | Responsive UI Audit & Fix Awal | 08 Nov 2026 | `[x]` | FUT shield cards, responsive grid, mobile sidebar |
| F5.6 | UAT Awal & Penyelarasan Visual | 09 Nov 2026 | `[x]` | Verifikasi alur pengguna & tampilan awal |

---

## Fase 6: Penyempurnaan Lanjutan, Panel Admin Terpadu & UI/UX (Minggu 6-8: 10 Nov 2026 - 29 Nov 2026)

| ID | Task Item | Target Tanggal | Status | Keterangan / Deliverable |
|----|-----------|----------------|--------|--------------------------|
| F6.1 | Dual Theme Light/Dark Mode & Resizable Sidebar | 10-13 Nov 2026 | `[x]` | Sinkronisasi Navy `#0A1931` dark mode, Light Beige/White, drag-resize & mini sidebar (`Ctrl+B`), preloader |
| F6.2 | Notifikasi Real-time Header & Pembatasan Akses Rekap | 14-16 Nov 2026 | `[x]` | `AppServiceProvider` View Composer notifikasi Admin & Pegawai, pembatasan akses rekap khusus Admin |
| F6.3 | Modul Rekap SKP Poster A4 & Seeder Penilaian TW3 | 17-19 Nov 2026 | `[x]` | Halaman `/penilaian/rekap` fit 1 halaman A4 siap cetak + `PenilaianTw3Seeder` |
| F6.4 | Standardisasi Kop Surat Makassar & Resolusi OCR Python | 20-25 Nov 2026 | `[x]` | Migrasi alamat Kop Surat Bapekom PU Wil. VIII Makassar, `PdfAttachmentRenderer::resolvePythonBinary()`, route `/panduan` |
| F6.5 | Panel Admin Terpadu Pajokka (4 Tab) & Lupa Absen (3 Tab) | 26 Nov 2026 | `[x]` | `PajokkaAdminController` (`/admin/pajokka`) & `AbsenAdminController` (`/admin/absen` + export CSV) |
| F6.6 | Refactor Wizard Pajokka 7-Step & Ekspor Lampiran PDF | 27 Nov 2026 | `[x]` | Decouple OCR Step 1 (SPT) & Step 2 (SPPD), dropdown biaya, render PDF lampiran ke PNG via PyMuPDF (`pdf_to_images.py`), NIP hanya di TTD |
| F6.7 | Intro Video Splash, Update Logo & Penyempurnaan Banner Dashboard | 28-29 Nov 2026 | `[x]` | Komponen `<x-intro-splash />` (`animasi-kinpro.mp4`), logo varian light/dark, banner welcome adaptif |

---

## Fase 7: Finalisasi Data Real, Pengujian Akhir & Deployment Produksi (Minggu 8-9: 30 Nov 2026 - 09 Des 2026)

| ID | Task Item | Target Tanggal | Status | Keterangan / Deliverable |
|----|-----------|----------------|--------|--------------------------|
| F7.1 | Eliminasi Data Dummy/Fallback & Sinkronisasi Kalkulasi DB Aktual | 30 Nov 2026 | `[/]` | Dashboard (`buildSkpDistribution`), Penilaian, Rating (`positivePct`, `penilaiCount`), & Rekap 100% dari data DB aktual |
| F7.2 | Autentikasi Fleksibel (Email, Username, NIP & Prefix Email) + Datepicker Flatpickr | 30 Nov - 01 Des 2026 | `[/]` | `LoginRequest::findCandidateUsers` + test autentikasi NIP/username & integrasi `flatpickr` |
| F7.3 | Sinkronisasi Dokumentasi PRD & Panduan Pengguna | 02 Des 2026 | `[x]` | Pembaruan `PRD.md`, `TODO_TRACKER.md`, dan konten halaman `/panduan` |
| F7.4 | Pengujian Regresi Lengkap (Feature Test, OCR, Ekspor PDF/DOCX) | 03-04 Des 2026 | `[ ]` | Jalankan seluruh PHPUnit test suite, uji OCR PDF/JPG/DOCX & verifikasi cetak PDF/DOCX/A4 |
| F7.5 | Uji Keamanan, Validasi Migrasi Data Real & Optimasi Performa | 05-06 Des 2026 | `[ ]` | Audit query (eager loading), cek file permission `storage/`, verifikasi migrasi DB produksi `kemenpu2` |
| F7.6 | User Acceptance Testing (UAT) Final Bersama Admin & Pegawai | 07-08 Des 2026 | `[ ]` | Uji skenario end-to-end seluruh modul (KinPro, Don't Forget, Pajokka) & perbaikan temuan minor |
| F7.7 | Deployment Produksi, Konfigurasi `OCR_PYTHON_PATH` & Serah Terima | 09 Des 2026 | `[ ]` | Build assets (`npm run build`), migrasi DB produksi, setup Python OCR venv & serah terima resmi |
