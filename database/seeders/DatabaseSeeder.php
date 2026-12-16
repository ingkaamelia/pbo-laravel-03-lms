<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Assignment;
use App\Models\Category;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Enrollment;
use App\Models\ModuleCompletion;
use App\Models\Submission;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Data contoh LMS. Semua akun memakai password: "password".
 *
 * PENTING: VIDEO_URL di bawah hanyalah tempat (placeholder). Ganti URL video tiap materi dengan
 * video belajar yang sebenarnya lewat menu Kelas -> (pilih kelas) -> Edit materi, atau ubah di sini.
 */
class DatabaseSeeder extends Seeder
{
    private const VIDEO_URL = 'https://www.youtube.com/watch?v=GANTI_DENGAN_VIDEO_ANDA';
    private const VIDEO_PBO_CLASS = 'https://www.youtube.com/watch?v=VHAb_DMphVw';
    private const VIDEO_PBO_CONSTRUCTOR = 'https://www.youtube.com/watch?v=zi3LWaFokvY';
    private const VIDEO_PBO_INHERITANCE = 'https://www.youtube.com/watch?v=_P2t0lCzU-Q';
    private const VIDEO_PBO_INTERFACE = 'https://www.youtube.com/watch?v=IkD2y4ubFdw';
    private const VIDEO_LARAVEL_INSTALL = 'https://www.youtube.com/watch?v=_hGrYcv5hKY';
    private const VIDEO_LARAVEL_ROUTING = 'https://www.youtube.com/watch?v=ZBx7Dy2r1XY';
    private const VIDEO_DB_INTRO = 'https://www.youtube.com/watch?v=xYBclb-sYQ4';
    private const VIDEO_DB_SQL = 'https://www.youtube.com/watch?v=zjApL2gF-EI';
    private const VIDEO_NETWORK_OSI = 'https://www.youtube.com/watch?v=2y_AtXGNans';
    private const VIDEO_UI_PRINCIPLES = 'https://www.youtube.com/watch?v=vcFyKsUvnZM';
    private const VIDEO_UI_WIREFRAME = 'https://www.youtube.com/watch?v=wUm9NGolBXo';

    public function run(): void
    {
        // ---------- Pengguna ----------
        $dosen = User::create(['name' => 'Dosen Pengampu', 'email' => 'dosen@lms.test', 'password' => 'password', 'role' => User::ROLE_ADMIN]);
        $dosen2 = User::create(['name' => 'Dr. Rina Kusuma', 'email' => 'dosen2@lms.test', 'password' => 'password', 'role' => User::ROLE_ADMIN]);

        $students = collect([
            ['Ingka Amelia', '2400001', 'ingka@lms.test'],
            ['Budi Santoso', '2400002', 'budi@lms.test'],
            ['Siti Aminah', '2400003', 'siti@lms.test'],
            ['Rizky Pratama', '2400004', 'rizky@lms.test'],
            ['Dewi Lestari', '2400005', 'dewi@lms.test'],
            ['Andi Wijaya', '2400006', 'andi@lms.test'],
            ['Maya Putri', '2400007', 'maya@lms.test'],
            ['Fajar Nugroho', '2400008', 'fajar@lms.test'],
        ])->map(fn ($s) => User::create(['name' => $s[0], 'npm' => $s[1], 'email' => $s[2], 'password' => 'password', 'role' => User::ROLE_USER]));
        [$ingka, $budi, $siti, $rizky, $dewi, $andi, $maya, $fajar] = $students->all();

        // ---------- Kategori ----------
        $prog = Category::create(['name' => 'Pemrograman', 'description' => 'Kelas seputar rekayasa perangkat lunak.']);
        $db = Category::create(['name' => 'Basis Data', 'description' => 'Perancangan dan pengelolaan data.']);
        $net = Category::create(['name' => 'Jaringan', 'description' => 'Jaringan komputer dan keamanan.']);
        $design = Category::create(['name' => 'Desain', 'description' => 'Desain antarmuka dan pengalaman pengguna.']);

        // ---------- Kelas ----------
        $pbo = Course::create(['category_id' => $prog->id, 'instructor_id' => $dosen->id, 'code' => 'PBO101', 'title' => 'Pemrograman Berorientasi Objek',
            'description' => 'Class, object, inheritance, polymorphism, interface, dan exception handling dengan PHP.']);
        $web = Course::create(['category_id' => $prog->id, 'instructor_id' => $dosen2->id, 'code' => 'WEB201', 'title' => 'Pemrograman Web dengan Laravel',
            'description' => 'Membangun aplikasi web dengan Laravel: routing, controller, Eloquent, dan Blade.']);
        $bd = Course::create(['category_id' => $db->id, 'instructor_id' => $dosen->id, 'code' => 'BD201', 'title' => 'Dasar Basis Data MySQL',
            'description' => 'Merancang tabel, relasi, dan query SQL dasar.']);
        $jk = Course::create(['category_id' => $net->id, 'instructor_id' => $dosen2->id, 'code' => 'JK301', 'title' => 'Jaringan Komputer Dasar',
            'description' => 'Model OSI, TCP/IP, pengalamatan IP, dan protokol aplikasi.']);
        $ui = Course::create(['category_id' => $design->id, 'instructor_id' => $dosen2->id, 'code' => 'UI101', 'title' => 'Desain UI/UX untuk Pemula',
            'description' => 'Prinsip desain antarmuka, wireframe, dan prototipe.']);
        Course::create(['category_id' => $prog->id, 'instructor_id' => $dosen->id, 'code' => 'AI401', 'title' => 'Pengantar Kecerdasan Buatan (Draft)',
            'description' => 'Kelas ini belum dipublikasikan.', 'is_published' => false]);

        // ---------- Materi ----------
        $pboV1 = $this->video($pbo, 'Pengenalan Class dan Object', 1, 12, self::VIDEO_PBO_CLASS);
        $pboV2 = $this->video($pbo, 'Property, Method, dan Constructor', 2, 15, self::VIDEO_PBO_CONSTRUCTOR);
        $pboV3 = $this->video($pbo, 'Inheritance dan Polymorphism', 3, 18, self::VIDEO_PBO_INHERITANCE);
        $pboQ1 = $this->quiz($pbo, 'Kuis 1: Dasar PBO', 4, 70, [
            ['Keyword PHP untuk mewarisi class adalah...', 'implements', 'extends', 'inherits', 'uses', 'b'],
            ['Abstract class dapat diinstansiasi langsung dengan "new".', 'Benar', 'Salah', 'Hanya di PHP 8', 'Tergantung constructor', 'b'],
            ['Method yang dipanggil otomatis saat objek dibuat adalah...', '__destruct', '__call', '__construct', '__invoke', 'c'],
            ['Modifier agar property hanya dapat diakses dari dalam class itu sendiri adalah...', 'public', 'private', 'static', 'final', 'b'],
            ['Method bernama sama dengan perilaku berbeda pada child class disebut...', 'Encapsulation', 'Polymorphism', 'Abstraction', 'Composition', 'b'],
        ]);
        $this->video($pbo, 'Interface, Trait, dan Exception', 5, 20, self::VIDEO_PBO_INTERFACE);
        $pboQ2 = $this->quiz($pbo, 'Kuis 2: Interface dan Exception', 6, 70, [
            ['Keyword untuk menerapkan interface pada class adalah...', 'extends', 'implements', 'include', 'import', 'b'],
            ['Trait dipakai di dalam class dengan keyword...', 'use', 'trait', 'with', 'mixin', 'a'],
            ['Blok untuk menangkap kesalahan di PHP adalah...', 'if-else', 'switch', 'try-catch', 'for', 'c'],
        ]);

        $webV1 = $this->video($web, 'Instalasi dan Struktur Laravel', 1, 14, self::VIDEO_LARAVEL_INSTALL);
        $this->video($web, 'Routing, Controller, dan View', 2, 20, self::VIDEO_LARAVEL_ROUTING);
        $webQ = $this->quiz($web, 'Kuis Dasar Laravel', 3, 70, [
            ['Laravel menerapkan pola arsitektur...', 'MVC', 'MVVM', 'Monolith saja', 'Microkernel', 'a'],
            ['Perintah untuk menjalankan server pengembangan Laravel adalah...', 'php serve', 'php artisan serve', 'npm start', 'composer run', 'b'],
            ['File tempat mendefinisikan route web berada di...', 'app/web.php', 'config/routes.php', 'routes/web.php', 'public/routes.php', 'c'],
        ]);

        $bdV1 = $this->video($bd, 'Pengenalan Basis Data Relasional', 1, 16, self::VIDEO_DB_INTRO);
        $this->video($bd, 'Perintah SQL Dasar', 2, 22, self::VIDEO_DB_SQL);
        $bdQ = $this->quiz($bd, 'Kuis SQL', 3, 60, [
            ['Kolom yang mengidentifikasi unik tiap baris disebut...', 'Foreign key', 'Primary key', 'Index', 'Trigger', 'b'],
            ['Perintah SQL untuk menampilkan data adalah...', 'INSERT', 'UPDATE', 'SELECT', 'DROP', 'c'],
            ['Satu kategori memiliki banyak kelas adalah contoh relasi...', 'One to many', 'One to one', 'Many to many', 'Tidak berelasi', 'a'],
        ]);

        $jkV1 = $this->video($jk, 'Model OSI dan TCP/IP', 1, 17, self::VIDEO_NETWORK_OSI);
        $jkQ = $this->quiz($jk, 'Kuis Jaringan', 2, 70, [
            ['Jumlah layer pada model OSI adalah...', '4', '5', '6', '7', 'd'],
            ['Alamat IPv4 memiliki panjang...', '16 bit', '32 bit', '64 bit', '128 bit', 'b'],
        ]);

        $this->video($ui, 'Prinsip Dasar Desain Antarmuka', 1, 13, self::VIDEO_UI_PRINCIPLES);
        $this->video($ui, 'Membuat Wireframe', 2, 15, self::VIDEO_UI_WIREFRAME);

        // ---------- Tugas ----------
        $tPbo0 = $this->assignment($pbo, 'Tugas 0: Perkenalan', 'Perkenalkan diri Anda dan jelaskan harapan Anda di kelas ini.', now()->subDays(10));
        $tPbo1 = $this->assignment($pbo, 'Tugas 1: Membuat Class Domain', 'Buat minimal 3 class beserta property dan method yang relevan.', now()->addDays(5));
        $this->assignment($pbo, 'Tugas 2: Inheritance dan Interface', 'Buat 1 parent class, 2 child class, dan 1 interface untuk studi kasus pilihan Anda.', now()->addDays(12));
        $tWeb1 = $this->assignment($web, 'Tugas 1: CRUD Sederhana Laravel', 'Buat CRUD untuk 1 entitas dengan validasi form.', now()->addDays(8));
        $this->assignment($web, 'Tugas 2: Autentikasi dan Role', 'Tambahkan login dan 2 role berbeda pada aplikasi Anda.', now()->addDays(15));
        $tBd1 = $this->assignment($bd, 'Tugas 1: Rancang ERD', 'Rancang ERD untuk sistem perpustakaan sederhana.', now()->subDays(3));
        $this->assignment($jk, 'Tugas 1: Hitung Subnetting', 'Selesaikan 5 soal subnetting yang diberikan.', now()->addDays(6));

        // ---------- Pendaftaran peserta ----------
        $enroll = [
            $pbo->id => [$ingka, $budi, $siti, $rizky, $dewi, $andi],
            $web->id => [$ingka, $budi, $maya, $fajar],
            $bd->id => [$ingka, $siti, $dewi, $andi],
            $jk->id => [$budi, $rizky, $maya],
            $ui->id => [$siti, $maya, $fajar],
        ];
        foreach ($enroll as $courseId => $users) {
            foreach ($users as $u) {
                Enrollment::create(['course_id' => $courseId, 'user_id' => $u->id, 'enrolled_at' => now()->subDays(rand(8, 14))]);
            }
        }

        // ---------- Progres belajar ----------
        // Ingka: seluruh materi & kuis PBO sudah selesai, Web 1 dari 3.
        foreach ([$pboV1, $pboV2, $pboV3, $pbo->modules()->where('position', 5)->first()] as $m) {
            $this->done($ingka, $m);
        }
        $this->done($ingka, $pboQ1, 100, 1);
        $this->done($ingka, $pboQ2, 100, 2);
        $this->done($ingka, $webV1);
        $this->done($ingka, $bdV1);

        $this->done($budi, $pboV1);
        $this->done($budi, $pboV2);
        $this->done($budi, $pboQ1, 80, 1);
        $this->done($budi, $webV1);
        $this->done($budi, $jkV1);
        $this->done($budi, $jkQ, 50, 2, false); // belum lulus

        $this->done($siti, $pboV1);
        $this->done($siti, $pboQ1, 60, 3, false);
        $this->done($siti, $bdV1);
        $this->done($siti, $bdQ, 100, 1);

        $this->done($rizky, $pboV1);
        $this->done($dewi, $pboV1);
        $this->done($dewi, $pboQ1, 100, 1);
        $this->done($andi, $pboV1);
        $this->done($maya, $webV1);
        $this->done($maya, $webQ, 67, 1, false);

        // ---------- Pengumpulan tugas ----------
        // Tugas 0 (sudah lewat batas): ada yang tepat waktu, ada yang terlambat. Penalti 10%.
        $this->submission($tPbo0, $ingka, 'Halo, saya Ingka. Saya ingin menguasai PBO.', now()->subDays(9), false, 95);
        $this->submission($tPbo0, $budi, 'Saya Budi, semangat belajar!', now()->subDays(8), false, 88);
        $this->submission($tPbo0, $siti, 'Perkenalan dari Siti.', now()->subDays(6), true, 90);
        $this->submission($tPbo0, $rizky, 'Saya Rizky.', now()->subDays(5), true, 70);
        $this->submission($tPbo0, $dewi, 'Dewi hadir.', now()->subDays(9), false, null);   // belum dinilai
        // Tugas 1 (belum lewat batas)
        $this->submission($tPbo1, $ingka, 'Class Course, Student, dan Teacher. Kode: https://github.com/contoh/repo', now()->subDay(), false, null);
        $this->submission($tPbo1, $dewi, 'Class Product, Order, Customer.', now()->subHours(5), false, null);
        // Tugas lain
        $this->submission($tBd1, $siti, 'ERD terlampir di tautan.', now()->subDays(4), false, 92);
        $this->submission($tBd1, $dewi, 'ERD perpustakaan versi saya.', now()->subDays(2), true, 80);
        $this->submission($tWeb1, $ingka, 'CRUD produk dengan Laravel.', now()->subHours(8), false, null);

        // ---------- Pengumuman ----------
        Announcement::create(['course_id' => $pbo->id, 'user_id' => $dosen->id, 'title' => 'Selamat datang di PBO101',
            'body' => "Silakan pelajari materi sesuai urutan.\nTugas dikumpulkan sebelum batas waktu; keterlambatan dikenai penalti 10%."]);
        Announcement::create(['course_id' => $pbo->id, 'user_id' => $dosen->id, 'title' => 'Jadwal kuis',
            'body' => 'Kuis 1 dan Kuis 2 dapat dikerjakan berulang kali; nilai terbaik yang dipakai.']);
        Announcement::create(['course_id' => $web->id, 'user_id' => $dosen2->id, 'title' => 'Siapkan laptop',
            'body' => 'Pastikan PHP 8.3, Composer, dan MySQL sudah terpasang sebelum pertemuan praktikum.']);

        // ---------- Presensi + UTS/UAS contoh ----------
        $this->call(AttendanceExamSeeder::class);
    }

    // ================= Helper =================

    private function video(Course $course, string $title, int $position, int $minutes, ?string $videoUrl = null): CourseModule
    {
        return $course->modules()->create([
            'title' => $title, 'type' => 'video', 'position' => $position,
            'video_url' => $videoUrl ?? self::VIDEO_URL, 'duration_minutes' => $minutes,
            'description' => 'Ganti URL video ini dengan video materi Anda (menu Edit materi).',
        ]);
    }

    /** @param array<int,array{0:string,1:string,2:string,3:string,4:string,5:string}> $questions */
    private function quiz(Course $course, string $title, int $position, int $passing, array $questions): CourseModule
    {
        $module = $course->modules()->create(['title' => $title, 'type' => 'quiz', 'position' => $position, 'passing_score' => $passing]);
        foreach ($questions as $q) {
            $module->questions()->create([
                'question' => $q[0], 'option_a' => $q[1], 'option_b' => $q[2], 'option_c' => $q[3], 'option_d' => $q[4],
                'correct_option' => $q[5], 'points' => 1,
            ]);
        }

        return $module;
    }

    private function assignment(Course $course, string $title, string $description, $dueAt): Assignment
    {
        return Assignment::create([
            'course_id' => $course->id, 'title' => $title, 'description' => $description,
            'due_at' => $dueAt, 'max_score' => 100, 'late_penalty_percent' => 10,
        ]);
    }

    private function done(User $user, CourseModule $module, ?float $score = null, int $attempts = 0, bool $completed = true): void
    {
        ModuleCompletion::create([
            'user_id' => $user->id, 'course_module_id' => $module->id,
            'score' => $score, 'attempts' => $attempts, 'completed' => $completed,
            'completed_at' => $completed ? now()->subDays(rand(1, 6)) : null,
        ]);
    }

    /** $rawScore null = belum dinilai. Jika terlambat, nilai akhir = nilai awal dipotong penalti tugas. */
    private function submission(Assignment $a, User $user, string $content, $submittedAt, bool $late, ?float $rawScore): void
    {
        $final = $rawScore === null ? null : ($late ? round($rawScore * (100 - $a->late_penalty_percent) / 100, 2) : $rawScore);

        Submission::create([
            'assignment_id' => $a->id, 'user_id' => $user->id, 'content' => $content,
            'submitted_at' => $submittedAt, 'is_late' => $late,
            'raw_score' => $rawScore, 'score' => $final,
            'feedback' => $rawScore === null ? null : ($late ? 'Bagus, tetapi terlambat dikumpulkan.' : 'Kerja bagus!'),
            'graded_at' => $rawScore === null ? null : now(),
        ]);
    }
}
