# Panduan Commit Bertahap (Materi 1–14)

> Perintah git dari awal (akun, repo, login) ada di **[PANDUAN_GITHUB.md](PANDUAN_GITHUB.md)**. Dokumen ini hanya urutan commit per materi.

Aturan tugas: **dilarang mengunggah seluruh source code dalam satu kali commit**. Kerjakan per materi, lalu commit
saat bagian itu benar-benar kamu pelajari/jalankan. Jangan diubah tanggalnya — riwayat commit yang jujur lebih aman
saat Live Challenge. Tiap langkah di bawah hanya menambahkan file milik materi tersebut.

## Setup awal (sekali saja)

```bash
git init
git branch -M main
git remote add origin https://github.com/<username>/pbo-laravel-03-lms.git
```

Karena folder ini sudah berisi semuanya, **tahan dulu semua file** dengan `.gitignore` sementara:
cara paling mudah — pindahkan folder `app/Domain`, `app/Interfaces`, `app/Traits`, `app/Exceptions`, `app/Services`,
`app/Http/Controllers`, `app/Http/Middleware`, `resources/views`, `tests`, `docs` ke folder sementara di luar project,
lalu kembalikan satu per satu sesuai langkah di bawah. (Atau `git add` per path seperti di bawah dan biarkan sisanya untracked.)

## Urutan commit

| Materi | Perintah | Pesan commit |
|---|---|---|
| 1 | `git add composer.json composer.lock artisan bootstrap config public storage database/seeders .env.example .gitignore .gitattributes .editorconfig phpunit.xml package.json vite.config.ts resources/css resources/js tests/TestCase.php routes/console.php app/Providers` lalu `git commit -m "feat: inisialisasi project Laravel dan konfigurasi database"` + `git push -u origin main` | Materi 1 |
| 2 | `git add app/Domain/Score.php app/Domain/GradeResult.php app/Domain/QuizQuestion.php` | `feat(materi-2): class dan object domain nilai & soal` |
| 3 | `git add app/Domain/QuizModule.php` *(sementara bisa tertunda sampai materi 6)* — lihat catatan | `feat(materi-3): property dan method perilaku bisnis` |
| 4 | `git add app/Services/ActivityLogger.php` | `feat(materi-4): constructor dan destructor` |
| 5 | `git add app/Domain/CourseContent.php` | `feat(materi-5): encapsulation pada CourseContent` |
| 6 | `git add app/Domain/VideoModule.php app/Domain/QuizModule.php` | `feat(materi-6): inheritance VideoModule dan QuizModule` |
| 7 | `git add app/Services/Grading` | `feat(materi-7): polymorphism penilaian` |
| 8 | commit perbaikan/penjelasan abstract class (mis. komentar, test `test_abstract_class_cannot_be_instantiated`) | `feat(materi-8): abstraction` |
| 9 | `git add app/Interfaces` (binding interface sudah ada di `AppServiceProvider` dari langkah 1) | `feat(materi-9): GradingInterface dan binding` |
| 10 | `git add app/Domain/GradeScale.php app/Traits` | `feat(materi-10): static, final, trait` |
| 11 | `git add app/Exceptions` | `feat(materi-11): custom exception` |
| 12 | `git add database/migrations app/Models app/Domain/CourseContentFactory.php database/seeders` | `feat(materi-12): migration, model dan relasi Eloquent` |
| 13a | `git add app/Services routes app/Http resources/views` | `feat(materi-13): MVC, service layer, view, role` |
| 14a | `git add tests` | `test(materi-14): unit dan feature test` |
| 14b | `git add README.md docs` | `docs(materi-14): README, pemetaan PBO, screenshot` |

> Catatan: file saling bergantung (mis. `CourseContent` dipakai `VideoModule`). Jika kamu ingin tiap commit selalu bisa
> dijalankan, urutkan: Score → GradeScale → CourseContent → VideoModule/QuizModule → Interface → Grader → Exception → ... .
> Yang penting: **tiap commit kecil, bermakna, dan dilakukan saat kamu mengerjakan bagian itu.**
