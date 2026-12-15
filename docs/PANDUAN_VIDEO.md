# Panduan Video Demonstrasi (15–20 menit)

Format: rekam layar (aplikasi + source code) dengan wajah terlihat (kamera / Picture-in-Picture). Unggah ke YouTube
lalu tempel tautannya di `README.md` bagian 8 dan di kolom "Link Video YouTube" pada daftar 42 website.

| Menit | Isi | Yang ditunjukkan |
|---|---|---|
| 00:00–02:00 | Perkenalan | Nama, NPM, judul: **Kelas Kita LMS (Tema 03)** |
| 02:00–04:00 | Latar belakang | Kursus daring butuh progres, penilaian, dan tugas terpusat; 2 role (dosen & mahasiswa) |
| 04:00–07:00 | Live demo | Login dosen → buat kategori, kelas, materi video, kuis + soal, tugas → logout → login mahasiswa → daftar kelas, tandai video selesai, kerjakan kuis (coba gagal lalu lulus), kumpulkan tugas terlambat → login dosen, nilai tugas (lihat penalti) → laporan & CSV → presensi & UTS/UAS |
| 07:00–12:00 | 14 materi PBO | Buka `docs/PEMETAAN_PBO.md`, jelaskan satu per satu sambil membuka filenya |
| 12:00–16:00 | Bedah source code | `CourseContent` (abstract) → `VideoModule`/`QuizModule` (inheritance, polymorphism) → `GradingInterface` + dua grader → `LmsException` → `ProgressService` → `modules/show.blade.php` memanggil `$content->type()` |
| 16:00–18:00 | GitHub | Nama repo `pbo-laravel-03-lms`, riwayat commit bertahap, README |
| 18:00–20:00 | Kesimpulan | Ringkas fitur pembeda & pembelajaran; jalankan `php artisan test` di terminal |

Tips: jalankan `php artisan migrate:fresh --seed` sebelum merekam supaya data demo bersih.
