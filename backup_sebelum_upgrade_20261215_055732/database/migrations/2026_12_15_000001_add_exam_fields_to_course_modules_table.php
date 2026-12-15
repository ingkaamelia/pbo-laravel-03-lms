<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('course_modules', function (Blueprint $table) {
            $table->string('exam_type', 10)->default('kuis')->after('type'); // kuis | uts | uas
            $table->dateTime('opens_at')->nullable()->after('passing_score');  // jadwal buka ujian
            $table->dateTime('closes_at')->nullable()->after('opens_at');      // jadwal tutup ujian
            $table->unsignedTinyInteger('max_attempts')->nullable()->after('closes_at'); // null = tanpa batas
        });
    }

    public function down(): void
    {
        Schema::table('course_modules', function (Blueprint $table) {
            $table->dropColumn(['exam_type', 'opens_at', 'closes_at', 'max_attempts']);
        });
    }
};
