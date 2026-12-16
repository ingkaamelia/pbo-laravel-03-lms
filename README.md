# Kelas Kita LMS — Learning Management System (Laravel)

> Tugas Besar Praktikum Pemrograman Berorientasi Objek (PBO) × Laravel
> **Tema No. 03 — Learning Management System (LMS)** · Repository: `pbo-laravel-03-lms`

## 1. Nama & Deskripsi Aplikasi

**Kelas Kita LMS** adalah aplikasi pembelajaran daring. Dosen (role *admin*) membuat kelas, materi (video & kuis), dan tugas.
Mahasiswa (role *user*) mendaftar kelas, mengikuti materi, mengerjakan kuis yang dinilai otomatis, mengumpulkan tugas melalui teks, tautan, atau lampiran file, mengisi absensi pada setiap mata kuliah dengan durasi yang diatur dosen,
dan memantau progres belajar. Aplikasi ini **bukan sekadar CRUD**: logika bisnis (penilaian, penalti keterlambatan,
progres belajar) berada di *custom class* PBO pada `app/Domain`, `app/Services`, `app/Interfaces`, `app/Traits`, dan `app/Exceptions`.

## 2. Identitas Mahasiswa

| | |
|---|---|
| Nama | **Ingka Amelia** |
| NPM | 2025606601003 |
| Kelas | A |
| Semester | 3 |
| Mata kuliah | Pemrograman Berorientasi Objek |
| Dosen Pengampu | Baskoro, S.Kom., M.T.I. |
| Tahun Akademik | 2025-sekarang |

## 3. Teknologi yang Digunakan

- PHP 8.3+
- Laravel 13
- MySQL 8 / MariaDB 10.4+ (pengujian otomatis memakai SQLite in-memory)
- Blade + Bootstrap 5 (CDN)

## 4. Daftar Fitur

| # | Fitur | Keterangan |
|---|---|---|
| 1 | Autentikasi | Login, logout, registrasi mahasiswa |
| 2 | Hak akses | Role `admin` (dosen) dan `user` (mahasiswa) lewat middleware `EnsureRole` |
| 3 | Dashboard | Ringkasan berbeda untuk dosen dan mahasiswa |
| 4 | CRUD (4 entitas) | Kategori, Kelas, Materi (+ soal kuis), Tugas |
| 5 | Database | 12 tabel aplikasi, belasan relasi Eloquent |
| 6 | Validasi & keamanan | Validasi form, CSRF, middleware role, pengecekan kepemilikan modul-kelas, kunci pengumpulan setelah dinilai |
| 7 | Pencarian & filter | Cari/filter kelas (judul, kode, kategori) dan tugas (judul, kelas) |
| 8 | Laporan | Rekap progres & nilai per kelas, cetak, ekspor CSV |
| 9 | Antarmuka | Responsif (Bootstrap 5) |
| 10 | **Fitur pembeda** | **Progres belajar + kuis auto-grading + penalti keterlambatan tugas + presensi per mata kuliah/pertemuan dengan durasi pilihan dosen + ujian UTS/UAS terjadwal** |
| 11 | Pengumpulan tugas | Teks, tautan, dan lampiran PDF, Word, PowerPoint, Excel, TXT, ZIP, JPG, atau PNG (maks. 10 MB) |
| 12 | Fitur tambahan | Pengumuman kelas dari dosen untuk peserta |

### Akun demo (setelah `php artisan migrate --seed`)

Semua akun memakai password `password`.

| Role | Email | Keterangan |
|---|---|---|
| Dosen (admin) | `dosen@lms.test` | Pengampu PBO101 dan BD201 |
| Dosen (admin) | `dosen2@lms.test` | Pengampu WEB201, JK301, UI101 |
| Mahasiswa | `ingka@lms.test` | Presensi, UTS (sudah ditutup) dan UAS (terjadwal) PBO101 bisa dicoba |
| Mahasiswa | `budi@lms.test`, `siti@lms.test`, `rizky@lms.test`, `dewi@lms.test`, `andi@lms.test`, `maya@lms.test`, `fajar@lms.test` | Progres dan nilai bervariasi |

Data contoh: 4 kategori, 6 kelas (1 draft), 16 materi video/kuis, 7 tugas, 8 mahasiswa, pengumpulan tugas (tepat waktu, terlambat, belum dinilai), dan pengumuman.

> Tautan YouTube berbeda sudah diisi untuk materi video pada semua mata kuliah contoh. Dosen tetap dapat mengganti tautan lewat menu *Kelas → pilih kelas → Edit materi*.

## 5. Pemetaan Implementasi 14 Materi PBO

Lihat tabel lengkap dengan nama class & letak file di **[docs/PEMETAAN_PBO.md](docs/PEMETAAN_PBO.md)**. Ringkasnya:

| Materi | Konsep | Contoh implementasi |
|---|---|---|
| 1 | Pengenalan PBO & Laravel | Struktur project Laravel, `.env`, migration |
| 2 | Class & Object | `Score`, `GradeResult`, `QuizQuestion`, `ActivityLogger`, service classes (`app/Domain`, `app/Services`) |
| 3 | Property & Method | `QuizModule::evaluate()`, `Score::percentage()` |
| 4 | Constructor & Destructor | `Score::__construct`, `ActivityLogger::__destruct` |
| 5 | Encapsulation | `CourseContent` (`private $title` + getter/setter bervalidasi) |
| 6 | Inheritance | `CourseContent` → `VideoModule`, `QuizModule` |
| 7 | Polymorphism | `type()`, `estimatedMinutes()`, `isCompleted()` berbeda per modul; `ManualGrader` vs `QuizAutoGrader` |
| 8 | Abstraction | `abstract class CourseContent` |
| 9 | Interface | `app/Interfaces/GradingInterface` |
| 10 | Static, Final, Trait | `GradeScale` (final + static), `final class Score`, `final summary()`, trait `FormatsDuration` & `LogsActivity` |
| 11 | Exception Handling | `LmsException` + 4 custom exception, `try-catch` di controller |
| 12 | Relasi Objek & Database | relasi Eloquent (hasMany, belongsTo, belongsToMany), `CourseContentFactory` (baris DB → objek domain) |
| 13 | MVC & Service Layer | Route → Controller → Service → Model → Blade |
| 14 | Testing & Publikasi | `tests/Unit`, `tests/Feature`, commit bertahap, README, video |

## 6. Panduan Instalasi & Konfigurasi Database (dari awal)

Prasyarat: PHP ≥ 8.3 (ekstensi `pdo_mysql`, `mbstring`, `xml`, `curl`, `zip`), Composer, MySQL/MariaDB (mis. XAMPP/Laragon), Git.

```bash
# 1. Clone
git clone https://github.com/ingkaamelia/pbo-laravel-03-lms.git
cd pbo-laravel-03-lms

# 2. Install dependency
composer install

# 3. Salin konfigurasi & buat key
cp .env.example .env          # Windows CMD: copy .env.example .env
php artisan key:generate

# 4. Buat database di MySQL
#    CREATE DATABASE pbo_laravel_03_lms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
#    lalu sesuaikan DB_USERNAME / DB_PASSWORD di file .env

# 5. Migrasi tabel + data contoh
php artisan migrate --seed

# 6. Jalankan
php artisan serve             # buka http://127.0.0.1:8000
```

Menjalankan pengujian: `php artisan test`

## 7. Screenshot Aplikasi

Screenshot berikut disusun sesuai alur penggunaan aplikasi:

<table>
<tr>
<td align="center"><img src="docs/screenshots/01-login.png" width="480" alt="Login"><br>01 · Login</td>
<td align="center"><img src="docs/screenshots/02-dashboard-dosen.png" width="480" alt="Dashboard dosen"><br>02 · Dashboard dosen</td>
</tr>
<tr>
<td align="center"><img src="docs/screenshots/03-katalog-kelas.png" width="480" alt="Katalog kelas"><br>03 · Katalog kelas</td>
<td align="center"><img src="docs/screenshots/04-detail-kelas.png" width="480" alt="Detail kelas"><br>04 · Detail kelas dan pengumuman</td>
</tr>
<tr>
<td align="center"><img src="docs/screenshots/05-materi-dan-tugas-kelas.png" width="480" alt="Materi dan tugas di kelas"><br>05 · Materi dan tugas di kelas</td>
<td align="center"><img src="docs/screenshots/06-kuis-laravel.png" width="480" alt="Halaman kuis"><br>06 · Halaman kuis</td>
</tr>
<tr>
<td align="center"><img src="docs/screenshots/07-pengumpulan-tugas.png" width="480" alt="Form pengumpulan tugas"><br>07 · Form pengumpulan tugas</td>
<td align="center"><img src="docs/screenshots/08-daftar-tugas.png" width="480" alt="Daftar tugas"><br>08 · Daftar tugas</td>
</tr>
<tr>
<td align="center"><img src="docs/screenshots/09-laporan-nilai.png" width="480" alt="Laporan nilai"><br>09 · Laporan progres dan nilai</td>
<td align="center"><img src="docs/screenshots/10-presensi.png" width="480" alt="Halaman presensi"><br>10 · Presensi dengan durasi sesi</td>
</tr>
</table>

Screenshot yang belum tersedia: dashboard mahasiswa, form tambah/edit materi dan kuis, penilaian tugas, serta hasil perintah `php artisan test`. Screenshot VS Code yang hanya menunjukkan server berjalan tidak dimasukkan sebagai bukti hasil pengujian.

Panduan mengambil gambar: [docs/PANDUAN_SCREENSHOT.md](docs/PANDUAN_SCREENSHOT.md).
## 8. Arsip Backup

`backup_sebelum_upgrade_20261215.zip` berisi salinan 164 folder backup (5.070 file) sebelum pembaruan. Arsip ini hanya untuk referensi/pemulihan dan tidak diperlukan untuk menjalankan aplikasi. Folder backup terpisah sudah dikeluarkan dari struktur repo agar daftar file tetap rapi.

## 9. Video Demonstrasi

📺 Video demonstrasi aplikasi belum ditambahkan. Tautan video pembelajaran pada setiap materi sudah diisi di data seeder dan dapat diperbarui oleh dosen melalui **Kelas → pilih kelas → Edit materi**.
