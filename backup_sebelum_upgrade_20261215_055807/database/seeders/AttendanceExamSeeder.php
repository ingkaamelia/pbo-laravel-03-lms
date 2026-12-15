<?php

namespace Database\Seeders;

use App\Models\AttendanceSession;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\ModuleCompletion;
use App\Models\Attendance;
use Illuminate\Database\Seeder;

/**
 * Data contoh presensi + UTS/UAS untuk kelas PBO101.
 * Aman dijalankan berulang dan TIDAK menghapus data lama:
 *   php artisan db:seed --class=AttendanceExamSeeder
 */
class AttendanceExamSeeder extends Seeder
{
    public function run(): void
    {
        $pbo = Course::where('code', 'PBO101')->first();
        if (! $pbo) {
            return;
        }

        $students = $pbo->students()->orderBy('name')->get();

        // ---------- Presensi: 3 pertemuan selesai + 1 pertemuan sedang dibuka ----------
        $topics = [
            [1, 'Pengenalan Class dan Object', -21],
            [2, 'Property, Method, dan Constructor', -14],
            [3, 'Inheritance dan Polymorphism', -7],
            [4, 'Interface, Trait, dan Exception', 0],
        ];
        foreach ($topics as [$no, $title, $offset]) {
            $session = AttendanceSession::firstOrCreate(
                ['course_id' => $pbo->id, 'meeting_number' => $no],
                ['title' => $title, 'meeting_date' => today()->addDays($offset), 'is_open' => $no === 4],
            );
            if ($no < 4 && $session->wasRecentlyCreated) {
                foreach ($students as $i => $student) {
                    $r = ($i * 3 + $no) % 8;
                    $status = match (true) { $r === 0 => 'alpa', $r === 1 => 'izin', $r === 2 => 'sakit', default => 'hadir' };
                    Attendance::firstOrCreate(
                        ['attendance_session_id' => $session->id, 'user_id' => $student->id],
                        ['status' => $status, 'note' => $status === 'sakit' ? 'Surat dokter' : null, 'recorded_at' => today()->addDays($offset)->setTime(8, 5)],
                    );
                }
            }
        }

        // ---------- UTS (sudah ditutup) & UAS (jadwal mendatang) ----------
        $position = (int) $pbo->modules()->max('position');

        $uts = $this->exam($pbo, 'UTS: Pemrograman Berorientasi Objek', 'uts', ++$position, now()->subDays(5), now()->subDays(4), [
            ['Konsep membungkus data dan method dalam satu unit disebut...', 'Encapsulation', 'Inheritance', 'Overloading', 'Recursion', 'a'],
            ['Class yang mewarisi class lain disebut...', 'Parent class', 'Child class', 'Abstract class', 'Static class', 'b'],
            ['Interface hanya berisi...', 'Implementasi method', 'Deklarasi method', 'Property private', 'Constructor', 'b'],
            ['Pemanggilan method yang sama dengan hasil berbeda tergantung objeknya adalah...', 'Polymorphism', 'Abstraction', 'Encapsulation', 'Namespace', 'a'],
        ]);
        $this->exam($pbo, 'UAS: Pemrograman Berorientasi Objek', 'uas', ++$position, now()->addDays(14), now()->addDays(14)->addHours(2), [
            ['Blok yang selalu dijalankan setelah try-catch adalah...', 'finally', 'else', 'default', 'end', 'a'],
            ['Trait digunakan untuk...', 'Menggunakan ulang method di banyak class', 'Menghapus class', 'Membuat database', 'Mengatur route', 'a'],
            ['Keyword untuk membuat objek baru adalah...', 'make', 'new', 'create', 'init', 'b'],
        ]);

        if ($uts->wasRecentlyCreated) {
            foreach ($students->take(4) as $i => $student) {
                $score = [100, 75, 50, 100][$i];
                ModuleCompletion::firstOrCreate(
                    ['user_id' => $student->id, 'course_module_id' => $uts->id],
                    ['score' => $score, 'attempts' => 1, 'completed' => $score >= 70, 'completed_at' => $score >= 70 ? now()->subDays(4) : null],
                );
            }
        }
    }

    /** @param array<int,array{0:string,1:string,2:string,3:string,4:string,5:string}> $questions */
    private function exam(Course $course, string $title, string $type, int $position, $opens, $closes, array $questions): CourseModule
    {
        $module = CourseModule::firstOrCreate(
            ['course_id' => $course->id, 'title' => $title],
            ['type' => 'quiz', 'exam_type' => $type, 'position' => $position, 'passing_score' => 70,
                'opens_at' => $opens, 'closes_at' => $closes, 'max_attempts' => 1,
                'description' => 'Ujian dikerjakan 1x pada jadwal yang ditentukan.'],
        );

        if ($module->wasRecentlyCreated) {
            foreach ($questions as $q) {
                $module->questions()->create([
                    'question' => $q[0], 'option_a' => $q[1], 'option_b' => $q[2], 'option_c' => $q[3], 'option_d' => $q[4],
                    'correct_option' => $q[5], 'points' => 1,
                ]);
            }
        }

        return $module;
    }
}
