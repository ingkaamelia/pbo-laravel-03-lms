# Pemetaan 14 Materi PBO → Kode (Tema 03 LMS)

Semua path relatif terhadap root project.

| No | Konsep | Class / Bagian | File | Penjelasan singkat (untuk video & Live Challenge) |
|---|---|---|---|---|
| 1 | Pengenalan PBO & Laravel | Struktur project, `.env`, migration | `.env.example`, `database/migrations/` | Laravel = MVC; konfigurasi DB lewat `.env` |
| 2 | Class & Object | `Score`, `GradeResult`, `QuizQuestion`, `VideoModule`, `QuizModule`, `ActivityLogger`, `EnrollmentService`, `ProgressService`, `AssignmentService`, `ReportService`, `DashboardService`, `ManualGrader`, `QuizAutoGrader` | `app/Domain/*`, `app/Services/*` | >5 class buatan sendiri; objek dibuat di Service/Controller (mis. `new Score(...)`) |
| 3 | Property & Method | `QuizModule::$questions`, `evaluate()`, `totalPoints()`; `Score::percentage()` | `app/Domain/QuizModule.php`, `app/Domain/Score.php` | Atribut = data, method = perilaku bisnis |
| 4 | Constructor & Destructor | `Score::__construct` (validasi), `CourseContent::__construct`, `ActivityLogger::__construct/__destruct` | `app/Domain/Score.php`, `app/Services/ActivityLogger.php` | Destructor menulis buffer log saat objek dihancurkan |
| 5 | Encapsulation | `CourseContent` : `private $title/$position` + `getTitle()/setTitle()` (validasi), `Score` (private value) | `app/Domain/CourseContent.php` | Data internal tidak bisa diubah sembarangan |
| 6 | Inheritance | `CourseContent` → `VideoModule` dan `QuizModule` (`extends`) | `app/Domain/VideoModule.php`, `QuizModule.php` | 1 parent, 2 child |
| 7 | Polymorphism | Override `type()`, `estimatedMinutes()`, `isCompleted()`; `ManualGrader::grade()` vs `QuizAutoGrader::grade()` | `app/Domain/*Module.php`, `app/Services/Grading/*` | View `modules/show.blade.php` memanggil method yang sama pada objek berbeda |
| 8 | Abstraction | `abstract class CourseContent` + 3 abstract method | `app/Domain/CourseContent.php` | Tidak bisa `new CourseContent()` (dites di `CourseContentTest`) |
| 9 | Interface | `GradingInterface` (di-`implements` oleh 2 grader; di-bind di `AppServiceProvider`) | `app/Interfaces/GradingInterface.php` | Kontrak: `label()` dan `grade()` |
| 10 | Static, Final, Trait | `GradeScale` (`final`, `static letter()`), `final class Score`, `final summary()`, `CourseContent::instanceCount()` (static), trait `FormatsDuration`, trait `LogsActivity` | `app/Domain/GradeScale.php`, `app/Traits/*` | Trait dipakai ulang di `CourseContent` dan semua Service |
| 11 | Exception Handling | `LmsException` ← `AlreadyEnrolledException`, `NotEnrolledException`, `InvalidScoreException`, `SubmissionLockedException`; `try-catch` di controller | `app/Exceptions/*`, `app/Http/Controllers/*` | Error bisnis diubah jadi pesan flash yang ramah |
| 12 | Relasi Objek & Database | `User`, `Course`, `CourseModule`, `Question`, `Enrollment`, `ModuleCompletion`, `Assignment`, `Submission`, `Category` (hasMany, belongsTo, belongsToMany); `CourseContentFactory::fromModel()` | `app/Models/*`, `app/Domain/CourseContentFactory.php` | Model Eloquent → objek domain polimorfik |
| 13 | MVC & Service Layer | Route → Controller (tipis) → Service (logika) → Model → Blade | `routes/web.php`, `app/Http/Controllers/*`, `app/Services/*`, `resources/views/*` | Controller tidak berisi perhitungan nilai |
| 14 | Testing & Publikasi | Unit test domain, Feature test alur belajar | `tests/Unit/*`, `tests/Feature/*` | `php artisan test` |

## Skema database (10 tabel aplikasi)

`users` · `categories` · `courses` · `enrollments` · `course_modules` · `questions` · `module_completions` · `assignments` · `submissions` · `announcements` (+ tabel bawaan Laravel: `sessions`, `cache`, `jobs`).

Relasi utama: Category 1—N Course · User(dosen) 1—N Course · Course N—N User lewat `enrollments` · Course 1—N CourseModule · CourseModule 1—N Question · Course 1—N Assignment · Course 1—N Announcement · Assignment 1—N Submission · User 1—N Submission · User 1—N ModuleCompletion.

## Contoh perubahan Live Challenge & di mana mengerjakannya

| Permintaan dosen | Kerjakan di |
|---|---|
| Tambah child class baru, mis. `ReadingModule` (materi bacaan) | Buat `app/Domain/ReadingModule.php` `extends CourseContent`, isi 3 method abstract, tambah `'reading'` di `CourseContentFactory` |
| Ubah logika penalti (mis. 5% per hari) | `app/Services/Grading/ManualGrader.php` |
| Exception baru (mis. batas percobaan kuis) | `app/Exceptions/`, lempar dari `ProgressService::submitQuiz()` |
| Pindahkan logika ke Service | Pindahkan dari Controller ke `app/Services/*` lalu inject lewat constructor |
| Ubah nilai kelulusan / skala huruf | `app/Domain/GradeScale.php` |
