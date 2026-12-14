# Kelas Kita LMS — Learning Management System (Laravel)

> Tugas Besar Praktikum Pemrograman Berorientasi Objek (PBO) × Laravel
> **Tema No. 03 — Learning Management System (LMS)** · Repository: `pbo-laravel-03-lms`

## 1. Nama & Deskripsi Aplikasi

**Kelas Kita LMS** adalah aplikasi pembelajaran daring. Dosen (role *admin*) membuat kelas, materi (video & kuis), dan tugas.
Mahasiswa (role *user*) mendaftar kelas, mengikuti materi, mengerjakan kuis yang dinilai otomatis, mengumpulkan tugas,
dan memantau progres belajar. Aplikasi ini **bukan sekadar CRUD**: logika bisnis (penilaian, penalti keterlambatan,
progres belajar) berada di *custom class* PBO pada `app/Domain`, `app/Services`, `app/Interfaces`, `app/Traits`, dan `app/Exceptions`.

## 2. Identitas Mahasiswa

| | |
|---|---|
| Nama | **Ingka Amelia** |
| NPM | _ **2025606601003** _ |
| Kelas | _ **A**_ |
| Semester | _**3** _ |
| Mata kuliah | _ **Pemograman Berorientasi Objek** _ |
| Dosen Pengampu | _ **Baskoro, S.Kom., M.T.I.** _ |
| Tahun Akademik | _ **2025-sekarang** _ |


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
| 5 | Database | 10 tabel aplikasi, belasan relasi Eloquent |
| 6 | Validasi & keamanan | Validasi form, CSRF, middleware role, pengecekan kepemilikan modul-kelas, kunci pengumpulan setelah dinilai |
| 7 | Pencarian & filter | Cari/filter kelas (judul, kode, kategori) dan tugas (judul, kelas) |
| 8 | Laporan | Rekap progres & nilai per kelas, cetak, ekspor CSV |
| 9 | Antarmuka | Responsif (Bootstrap 5) |
| 10 | **Fitur pembeda** | **Progres belajar + kuis auto-grading + penalti keterlambatan tugas + sertifikat penyelesaian** |
| 11 | Fitur tambahan | Pengumuman kelas dari dosen untuk peserta |

### Akun demo (setelah `php artisan migrate --seed`)

Semua akun memakai password `password`.

| Role | Email | Keterangan |
|---|---|---|
| Dosen (admin) | `dosen@lms.test` | Pengampu PBO101 dan BD201 |
| Dosen (admin) | `dosen2@lms.test` | Pengampu WEB201, JK301, UI101 |
| Mahasiswa | `ingka@lms.test` | Progres PBO101 sudah 100% (sertifikat bisa dicoba) |
| Mahasiswa | `budi@lms.test`, `siti@lms.test`, `rizky@lms.test`, `dewi@lms.test`, `andi@lms.test`, `maya@lms.test`, `fajar@lms.test` | Progres dan nilai bervariasi |

Data contoh: 4 kategori, 6 kelas (1 draft), 14 materi video/kuis, 7 tugas, 8 mahasiswa, pengumpulan tugas (tepat waktu, terlambat, belum dinilai), dan pengumuman.

> URL video pada data contoh adalah **tempat pengganti**. Ganti dengan video belajar sungguhan lewat menu *Kelas → pilih kelas → Edit materi*.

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
git clone https://github.com/<ingka amelia >/pbo-laravel-03-lms.git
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

| | |
|---|---|
| ![Login](docs/screenshots/01-login.png) **Login** | ![Dashboard dosen](docs/screenshots/02-dashboard-dosen.png) **Dashboard dosen** |
| ![Katalog kelas](docs/screenshots/03-katalog-kelas.png) **Katalog kelas + pencarian** | ![Detail kelas](docs/screenshots/04-detail-kelas.png) **Detail kelas + pengumuman** |
| ![Form materi](docs/screenshots/05-form-materi-kuis.png) **Form materi dan soal kuis** | ![Dashboard mahasiswa](docs/screenshots/06-dashboard-mahasiswa.png) **Dashboard mahasiswa** |
| ![Kuis](docs/screenshots/07-kerjakan-kuis.png) **Mengerjakan kuis** | ![Tugas](docs/screenshots/08-pengumpulan-tugas.png) **Pengumpulan tugas** |
| ![Penilaian](docs/screenshots/09-penilaian-tugas.png) **Penilaian tugas (penalti terlambat)** | ![Laporan](docs/screenshots/10-laporan-nilai.png) **Laporan nilai** |
| ![Sertifikat](docs/screenshots/11-sertifikat.png) **Sertifikat penyelesaian** | ![Test](docs/screenshots/12-hasil-test.png) **Hasil `php artisan test`** |

## 8. Video Demonstrasi

📺 _( Video Youtobe Menyusul )_
