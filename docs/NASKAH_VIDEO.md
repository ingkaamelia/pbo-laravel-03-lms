# Naskah Narasi Video (15–20 menit)

Pakai sebagai kerangka. Ucapkan dengan kata-katamu sendiri; jangan dibaca kaku. Wajah harus terlihat (kamera aktif / Picture-in-Picture).
Siapkan: `php artisan migrate:fresh --seed`, `php artisan serve`, browser di `http://127.0.0.1:8000`, VS Code terbuka di folder proyek.

## 00:00–02:00 Perkenalan
"Assalamualaikum. Perkenalkan, saya Ingka Amelia, NPM [isi NPM], kelas [isi kelas]. Pada video ini saya mempresentasikan Tugas Besar Praktikum PBO dengan Laravel, tema nomor 03: **Learning Management System**, dengan judul aplikasi **Kelas Kita LMS**. Repository saya bernama `pbo-laravel-03-lms`."

(Tunjukkan baris tema nomor 03 di file Excel pembagian tema: kelas online, materi, tugas, kuis, pengumpulan, dan penilaian.)

## 02:00–04:00 Latar belakang
- Pembelajaran daring butuh tempat terpusat untuk materi, tugas, dan penilaian.
- Dosen perlu memantau progres dan nilai; mahasiswa perlu tahu sudah sampai mana.
- Ada dua role: **dosen (admin)** dan **mahasiswa (user)**.
- Aturan bisnis yang tidak sekadar CRUD: kuis dinilai otomatis, tugas terlambat terkena penalti, progres dihitung dari materi selesai.

## 04:00–07:00 Demo fitur (live)
1. Login dosen → dashboard → kategori → buat kelas → tambah materi video → tambah materi kuis + soal → buat tugas → posting pengumuman.
2. Logout, login mahasiswa → daftar kelas → tandai video selesai → kerjakan kuis (sengaja salah dulu, lalu lulus) → kumpulkan tugas.
3. Login dosen → nilai tugas (tunjukkan penalti kalau terlambat) → buka Laporan, unduh CSV.
4. Login mahasiswa Ingka → presensi (tombol Hadir) dan halaman UTS/UAS.
5. Tunjukkan hak akses: mahasiswa membuka `/categories` → 403.

## 07:00–12:00 Penerapan 14 materi PBO
Buka `docs/PEMETAAN_PBO.md` dan jelaskan sambil membuka file:
- **1** Struktur Laravel, `.env`, migration.
- **2** Class & Object: `Score`, `GradeResult`, `QuizQuestion`, service classes.
- **3** Property & Method: `QuizModule::evaluate()`.
- **4** Constructor & Destructor: `Score::__construct`, `ActivityLogger::__destruct`.
- **5** Encapsulation: `CourseContent` (property `private`, getter/setter bervalidasi).
- **6** Inheritance: `CourseContent` → `VideoModule`, `QuizModule`.
- **7** Polymorphism: `isCompleted()` berbeda di tiap modul; `ManualGrader` vs `QuizAutoGrader`.
- **8** Abstraction: `abstract class CourseContent`, tidak bisa `new`.
- **9** Interface: `GradingInterface`.
- **10** Static, Final, Trait: `GradeScale`, `final class Score`, `FormatsDuration`, `LogsActivity`.
- **11** Exception: `LmsException` dan 4 turunannya.
- **12** Relasi: model Eloquent dan `CourseContentFactory`.
- **13** MVC & Service layer: route → controller → service → model → view.
- **14** Testing: `php artisan test`.

## 12:00–16:00 Bedah source code
Ikuti satu alur: **mahasiswa mengerjakan kuis**.
`routes/web.php` → `ModuleController@submitQuiz` → `ProgressService::submitQuiz` → `CourseContentFactory::fromModel` → `QuizModule::evaluate` → `QuizAutoGrader::grade` → `Score` & `GradeScale` → simpan ke `ModuleCompletion`.
Lalu tunjukkan `AppServiceProvider` (binding interface) dan `modules/show.blade.php` (view memanggil `$content->type()`).

## 16:00–18:00 GitHub
Tunjukkan nama repository, riwayat commit bertahap per materi, dan `README.md` (identitas, teknologi, fitur, pemetaan materi, instalasi, screenshot, link video).

## 18:00–20:00 Kesimpulan
Ringkas: semua 14 materi diterapkan pada studi kasus LMS, bukan sekadar CRUD. Jalankan `php artisan test` di terminal sebagai penutup, ucapkan terima kasih dan salam.
